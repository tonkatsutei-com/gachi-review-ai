<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro;
use Tonkatsutei\Gachi_Review_AI\Admin\Api_Affiliate;
use Tonkatsutei\Gachi_Review_AI\Article\Publish_Clients;
use Tonkatsutei\Gachi_Review_AI\Activator;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Clients;
use Tonkatsutei\Gachi_Review_AI\Llm\Llm_Clients;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Api_Affiliate_Extra;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Auto_Post_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Dialogue_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Extension_Points;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\License_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Plan_Notice;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Scraping_Legend;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Scraping_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Site_Construction;
use Tonkatsutei\Gachi_Review_AI\Pro\Affiliate\Extension_Points as Affiliate_Extension_Points;
use Tonkatsutei\Gachi_Review_AI\Pro\Article\Article_Types;
use Tonkatsutei\Gachi_Review_AI\Pro\Article\Dialogue_Feature;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Catalog as Image_Catalog_Pro;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Manager as Image_Manager;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Renderer as Image_Renderer;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Gateway_Client as Llm_Gateway_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Gateway_Provider as Llm_Gateway_Provider;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\judge_client;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Jev_Judger;
use Tonkatsutei\Gachi_Review_AI\Pro\Auto_Post\Auto_Post_Scheduler;
use Tonkatsutei\Gachi_Review_AI\Article\Retention_Cleaner;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\License\Store as License_Store;
use Tonkatsutei\Gachi_Review_AI\Multisite;
use Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks\Network_Setup;
use Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks\Sitemap;
use Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks\Sister_Sites;
use Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks\Update_Checker;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Bootstrap {
	public static function init(): void {
		self::define_gateway_constants();
		add_action( 'init', array( __CLASS__, 'load_textdomain' ) );
		Plan_Notice::register();
		add_action( 'wp_ajax_' . Plan_Notice::AJAX_ACTION, array( Plan_Notice::class, 'ajax_dismiss' ) );
		Extension_Points::register();
		Affiliate_Extension_Points::register();
		Article_Types::register();
		Dialogue_Feature::register();
		Dialogue_Settings::register();
		add_action( 'gachireai_dashboard_top', array( License_Settings::class, 'render_form' ) );
		add_action( 'gachireai_dashboard_bottom', array( License_Settings::class, 'render_matrix' ) );
		add_action( 'gachireai_common_dashboard_top', array( License_Settings::class, 'render_form' ) );
		add_action( 'gachireai_common_settings_top', array( Scraping_Legend::class, 'render_common' ) );
		self::register_sibling_integrations();
		Publish_Clients::register( 'publisher', Auto_Post_Scheduler::class );
		foreach ( Api_Affiliate_Extra::ajax_actions() as $extra_key => $ajax_action ) {
			add_action(
				'wp_ajax_' . $ajax_action,
				static function () use ( $extra_key ): void {
					( new Api_Affiliate() )->ajax_save_extra( $extra_key );
				}
			);
		}
		Image_Clients::register( Image_Clients::ROLE_CATALOG, Image_Catalog_Pro::class );
		Image_Clients::register( Image_Clients::ROLE_RENDERER, Image_Renderer::class );
		Image_Clients::register( Image_Clients::ROLE_MANAGER, Image_Manager::class );
		Llm_Clients::register( Llm_Clients::ROLE_GATEWAY_CLIENT, Llm_Gateway_Client::class );
		Llm_Clients::register( Llm_Clients::ROLE_GATEWAY_PROVIDER, Llm_Gateway_Provider::class );
		Llm_Clients::register( Llm_Clients::ROLE_JUDGE_CLIENT, judge_client::class );
		Llm_Clients::register( Llm_Clients::ROLE_JUDGE_RUNNER, Jev_Judger::class );
		if ( is_multisite() ) {
			add_action( 'wp_initialize_site', array( Activator::class, 'activate_new_site' ) );
			add_action( 'admin_init', array( Network_Setup::class, 'maybe_network_activate_recorded_plugins' ) );
		}
		if ( Multisite::should_show_network_notice() ) {
			add_action( 'network_admin_notices', array( Multisite::class, 'render_network_notice' ) );
		}
		add_action( 'admin_init', array( Status::class, 'maybe_refresh' ) );
		if ( is_admin() ) {
			add_action( 'admin_init', array( License_Settings::class, 'maybe_save' ) );
		}
		if ( ! Multisite::is_enabled_on_current_blog() ) {
			return;
		}
		if ( is_admin() ) {
			$site_construction = new Site_Construction();
			add_action( 'admin_post_' . Site_Construction::ACTION_NETWORK, array( $site_construction, 'handle_network_setup' ) );
			add_action( 'admin_post_' . Site_Construction::ACTION_INSTALL_PLUGIN, array( $site_construction, 'handle_install_plugin' ) );
			add_action( 'admin_post_' . Site_Construction::ACTION_WP_SETTINGS, array( $site_construction, 'handle_wp_settings' ) );
			add_action( 'admin_post_' . Site_Construction::ACTION_INSTALL_THEME, array( $site_construction, 'handle_install_theme' ) );
			add_action( 'admin_post_' . Site_Construction::ACTION_THEME_SETTINGS, array( $site_construction, 'handle_theme_settings' ) );
			add_action( 'admin_post_' . Scraping_Settings::ACTION_SAVE, array( new Scraping_Settings(), 'handle_save' ) );
			Auto_Post_Settings::register_hooks();
		}
		Auto_Post_Scheduler::apply_cron_runtime();
		add_action( 'admin_init', array( Activator::class, 'migrate_scraping_overrides' ) );
		Auto_Post_Scheduler::register_hooks();
		add_action( 'admin_init', array( Auto_Post_Scheduler::class, 'sync' ) );
		Retention_Cleaner::register_hooks();
		add_action( 'admin_init', array( Retention_Cleaner::class, 'sync' ) );
		Sister_Sites::register();
		Sitemap::register();
		Update_Checker::register();
	}
	private static function define_gateway_constants(): void {
		$base = 'https://tonkatsutei.com/tools_api/gachi-review-ai/';
		foreach ( array( 'GACHIREAI_LLM_GATEWAY', 'GACHIREAI_IMAGE_GATEWAY', 'GACHIREAI_AMAZON_CATEGORY_GATEWAY' ) as $name ) {
			if ( ! defined( $name ) ) {
				define( $name, $base );
			}
		}
	}
	public static function load_textdomain(): void {
		load_plugin_textdomain(
			GACHIREAI_TEXT_DOMAIN,
			false,
			dirname( plugin_basename( GACHIREAI_PLUGIN_FILE ) ) . '/languages'
		);
	}
	public static function init_provider(): void {
		\Tonkatsutei\Gachi_Review_AI\Pro\Policy\Bridge::register();
	}
	private static function register_sibling_integrations(): void {
		$site    = (array) get_option( 'active_plugins', array() );
		$network = is_multisite() ? array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) : array();
		$active  = static function ( string $plugin ) use ( $site, $network ): bool {
			return in_array( $plugin, $site, true ) || in_array( $plugin, $network, true );
		};
		if ( ! $active( 'free-amzn-creators-api/free-amzn-creators-api.php' ) ) {
			require_once GACHIREAI_PLUGIN_DIR . 'includes/pro/scraping/class-free-amzn-creators-api-client.php';
			require_once GACHIREAI_PLUGIN_DIR . 'includes/pro/scraping/class-free-amzn-creators-api.php';
		}
		if ( ! $active( 'get-ec-reviews-api/get-ec-reviews-api.php' ) ) {
			require_once GACHIREAI_PLUGIN_DIR . 'includes/pro/scraping/class-get-ec-reviews-api-client.php';
			require_once GACHIREAI_PLUGIN_DIR . 'includes/pro/scraping/class-get-ec-reviews-api.php';
		}
		if ( ! $active( 'get-sns-reviews-api/get-sns-reviews-api.php' ) ) {
			require_once GACHIREAI_PLUGIN_DIR . 'includes/pro/scraping/class-get-sns-reviews-api-client.php';
			require_once GACHIREAI_PLUGIN_DIR . 'includes/pro/scraping/class-get-sns-reviews-api.php';
		}
	}
	public static function backup_extra(): array {
		return array(
			'key'   => License_Store::key(),
			'cache' => License_Store::cache(),
		);
	}
	public static function restore_extra( $payload ): void {
		if ( ! is_array( $payload ) ) {
			return;
		}
		$license = isset( $payload['license'] ) && is_array( $payload['license'] ) ? $payload['license'] : array();
		if ( isset( $license['key'] ) && is_scalar( $license['key'] ) ) {
			License_Store::save_key( (string) $license['key'] );
		}
		if ( isset( $license['cache'] ) && is_array( $license['cache'] ) ) {
			License_Store::save_cache( $license['cache'] );
		}
	}
	public static function reset_extra(): void {
		delete_option( 'gachireai_auto_post_last' );
		delete_option( 'gachireai_auto_pipeline' );
		if ( function_exists( 'wp_unschedule_hook' ) ) {
			wp_unschedule_hook( 'gachireai_auto_post' );
		}
	}
}
