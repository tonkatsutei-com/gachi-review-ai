<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro;
use Tonkatsutei\Gachi_Review_AI\Admin\Admin_Clients;
use Tonkatsutei\Gachi_Review_AI\Article\Dialogue_Character;
use Tonkatsutei\Gachi_Review_AI\Article\Dialogue_Clients;
use Tonkatsutei\Gachi_Review_AI\Article\Dialogue_Shortcode;
use Tonkatsutei\Gachi_Review_AI\Admin\Api_Extra_Clients;
use Tonkatsutei\Gachi_Review_AI\Admin\Common_Extra_Clients;
use Tonkatsutei\Gachi_Review_AI\Admin\Common_Settings;
use Tonkatsutei\Gachi_Review_AI\Admin\Site_Create;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Ec_Clients;
use Tonkatsutei\Gachi_Review_AI\Article\Publish_Clients;
use Tonkatsutei\Gachi_Review_AI\Activator;
use Tonkatsutei\Gachi_Review_AI\Ec\Amazon_Category_Clients;
use Tonkatsutei\Gachi_Review_AI\Ec\Ec_Review_Clients;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Clients;
use Tonkatsutei\Gachi_Review_AI\Llm\Llm_Clients;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Api_Affiliate_Extra;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Ai_Settings_Progress;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Auto_Post_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Common_Image_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Common_Judge_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Common_Mastodon_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\License_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Plan_Notice;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Scraping_Legend;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Scraping_Settings;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Site_Construction;
use Tonkatsutei\Gachi_Review_AI\Pro\Ec\Amazon_Category_Gateway;
use Tonkatsutei\Gachi_Review_AI\Pro\Ec\Ec_Review_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Catalog as Image_Catalog_Pro;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Manager as Image_Manager;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Renderer as Image_Renderer;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Gateway_Client as Llm_Gateway_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Gateway_Provider as Llm_Gateway_Provider;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\judge_client;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Jev_Judger;
use Tonkatsutei\Gachi_Review_AI\Pro\Affiliate\Amazon_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Affiliate\Yahoo_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Auto_Post\Auto_Post_Scheduler;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Connection_Tester;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Providers;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Service_Catalog;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Store;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Fivech\Fivech_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Fivech\Fivech_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Hacker_News\Hacker_News_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Mastodon\Mastodon_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Mastodon\Mastodon_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Reddit\Reddit_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Sns\Sns_Review_Collector;
use Tonkatsutei\Gachi_Review_AI\Source_Clients;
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
		self::init_provider();
		add_action( 'init', array( __CLASS__, 'load_textdomain' ) );
		Plan_Notice::register();
		add_action( 'wp_ajax_' . Plan_Notice::AJAX_ACTION, array( Plan_Notice::class, 'ajax_dismiss' ) );
		Dialogue_Shortcode::register();
		Dialogue_Clients::register( 'character', Dialogue_Character::class );
		add_action( 'gachireai_admin_enqueue_pro_assets', array( License_Settings::class, 'enqueue_assets' ) );
		add_action( 'gachireai_dashboard_top', array( License_Settings::class, 'render_form' ) );
		add_action( 'gachireai_dashboard_bottom', array( License_Settings::class, 'render_matrix' ) );
		add_action( 'gachireai_common_dashboard_top', array( License_Settings::class, 'render_form' ) );
		add_action( 'gachireai_common_settings_top', array( Scraping_Legend::class, 'render_common' ) );
		add_action( 'gachireai_article_settings_extra', array( Auto_Post_Settings::class, 'render_section' ) );
		add_action( 'gachireai_maintenance_extra', array( Site_Construction::class, 'render_section' ) );
		add_filter(
			'gachireai_backup_license',
			static function () {
				return array(
					'key'   => License_Store::key(),
					'cache' => License_Store::cache(),
				);
			}
		);
		add_action(
			'gachireai_restore_license',
			static function ( $payload ): void {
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
		);
		self::register_sibling_integrations();
		Ec_Clients::register( 'yahoo', Yahoo_Client::class );
		Ec_Clients::register( 'amazon', Amazon_Client::class );
		Ec_Review_Clients::register( Ec_Review_Collector::class );
		Amazon_Category_Clients::register( Amazon_Category_Gateway::class );
		Source_Clients::register( 'service_catalog', Service_Catalog::class );
		Source_Clients::register( 'store', Store::class );
		Source_Clients::register( 'connection_tester', Connection_Tester::class );
		Source_Clients::register( 'fivech_client', Fivech_Client::class );
		Source_Clients::register( 'fivech_collector', Fivech_Collector::class );
		Source_Clients::register( 'hackernews_collector', Hacker_News_Collector::class );
		Source_Clients::register( 'mastodon_client', Mastodon_Client::class );
		Source_Clients::register( 'mastodon_collector', Mastodon_Collector::class );
		Source_Clients::register( 'reddit_collector', Reddit_Collector::class );
		Source_Clients::register( 'sns_collector', Sns_Review_Collector::class );
		Source_Clients::register( Source_Clients::ROLE_PROVIDERS, Providers::class );
		Publish_Clients::register( 'publisher', Auto_Post_Scheduler::class );
		Admin_Clients::register( Admin_Clients::ROLE_ARTICLE_EXTRA, Auto_Post_Settings::class );
		Admin_Clients::register( Admin_Clients::ROLE_LICENSE, License_Settings::class );
		Admin_Clients::register( Admin_Clients::ROLE_SCRAPING_SETTINGS, Scraping_Settings::class );
		Admin_Clients::register( Admin_Clients::ROLE_SCRAPING_LEGEND, Scraping_Legend::class );
		Admin_Clients::register( Admin_Clients::ROLE_SITE_CONSTRUCTION, Site_Construction::class );
		Api_Extra_Clients::register( Api_Affiliate_Extra::class );
		Common_Extra_Clients::register( Common_Judge_Settings::class );
		Common_Extra_Clients::register( Common_Image_Settings::class );
		Admin_Clients::register( Admin_Clients::ROLE_AI_PROGRESS, Ai_Settings_Progress::class );
		Admin_Clients::register( Admin_Clients::ROLE_COMMON_REVIEW, Common_Mastodon_Settings::class );
		Admin_Clients::register( Admin_Clients::ROLE_COMMON_SETTINGS, Common_Settings::class );
		Admin_Clients::register( Admin_Clients::ROLE_SITE_CREATE, Site_Create::class );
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
			add_action(
				'gachireai_reset_extra',
				static function (): void {
					delete_option( 'gachireai_auto_post_last' );
					delete_option( 'gachireai_auto_pipeline' );
					if ( function_exists( 'wp_unschedule_hook' ) ) {
						wp_unschedule_hook( 'gachireai_auto_post' );
					}
				}
			);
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
		\Tonkatsutei\Gachi_Review_AI\Policy\Features::set_provider( Status::capabilities() );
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
}
