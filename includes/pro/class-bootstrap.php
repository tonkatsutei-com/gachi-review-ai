<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro;
use Tonkatsutei\Gachi_Review_AI\Admin\Api_Affiliate;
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
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Extension_Points as Image_Extension_Points;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Extension_Points as Llm_Extension_Points;
use Tonkatsutei\Gachi_Review_AI\Pro\Auto_Post\Auto_Post_Scheduler;
use Tonkatsutei\Gachi_Review_AI\Article\Retention_Cleaner;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\License\Store as License_Store;
use Tonkatsutei\Gachi_Review_AI\Multisite;
use Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks\Network_Notice;
use Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks\Network_Setup;
use Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks\Site_Activator;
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
		add_filter( 'gachireai_publish_handlers', array( __CLASS__, 'publish_handlers' ) );
		add_filter( 'gachireai_generate_time_limit', array( __CLASS__, 'generate_time_limit' ) );
		foreach ( Api_Affiliate_Extra::ajax_actions() as $extra_key => $ajax_action ) {
			add_action(
				'wp_ajax_' . $ajax_action,
				static function () use ( $extra_key ): void {
					( new Api_Affiliate() )->ajax_save_extra( $extra_key );
				}
			);
		}
		Image_Extension_Points::register();
		Llm_Extension_Points::register();
		if ( is_multisite() ) {
			add_action( 'wp_initialize_site', array( Site_Activator::class, 'activate_new_site' ) );
			add_action( 'admin_init', array( Network_Setup::class, 'maybe_network_activate_recorded_plugins' ) );
		}
		if ( Network_Notice::should_show() ) {
			add_action( 'network_admin_notices', array( Network_Notice::class, 'render' ) );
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
		add_action( 'admin_init', array( \Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Providers::class, 'migrate_scraping_overrides' ) );
		Auto_Post_Scheduler::register_hooks();
		add_action( 'admin_init', array( Auto_Post_Scheduler::class, 'sync' ) );
		Retention_Cleaner::register_hooks();
		add_action( 'admin_init', array( Retention_Cleaner::class, 'sync' ) );
		Sister_Sites::register();
		Sitemap::register();
		Update_Checker::register();
	}
	public static function publish_handlers( array $handlers ): array {
		$handlers[] = array( Auto_Post_Scheduler::class, 'publish' );
		return $handlers;
	}
	public static function generate_time_limit(): int {
		return 600;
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
