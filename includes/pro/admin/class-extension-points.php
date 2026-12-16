<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;
use Tonkatsutei\Gachi_Review_AI\Admin\Api_Affiliate;
use Tonkatsutei\Gachi_Review_AI\Admin\Common_Settings;
use Tonkatsutei\Gachi_Review_AI\Admin\Common_Tabs;
use Tonkatsutei\Gachi_Review_AI\Admin\Site_Create;
use Tonkatsutei\Gachi_Review_AI\Admin\Tabs;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Connection_Status;
use Tonkatsutei\Gachi_Review_AI\Article\Source_Settings;
use Tonkatsutei\Gachi_Review_AI\Ec\Ec_Review_Use;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Pro\Bootstrap;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\Setup_Progress;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Extension_Points {
	public static function register(): void {
		add_filter( 'gachireai_admin_tabs', array( self::class, 'add_scraping_tab' ) );
		add_filter( 'gachireai_admin_tab_labels', array( self::class, 'add_scraping_tab_label' ) );
		add_filter( 'gachireai_common_admin_tabs', array( self::class, 'add_scraping_tab' ) );
		add_filter( 'gachireai_common_admin_tab_labels', array( self::class, 'add_scraping_tab_label' ) );
		add_action( 'gachireai_admin_extra_tab', array( self::class, 'render_extra_tab' ) );
		add_filter( 'gachireai_setup_progress_front_tabs', array( self::class, 'setup_progress_front_tabs' ), 10, 2 );
		add_action( 'gachireai_admin_enqueue_assets', array( License_Settings::class, 'enqueue_assets' ) );
		add_action( 'gachireai_render_restricted_site', array( License_Settings::class, 'render_restricted_site' ) );
		add_filter( 'gachireai_dashboard_extra_model', array( License_Settings::class, 'dashboard_model' ) );
		add_action( 'gachireai_common_settings_save', array( self::class, 'common_settings_save' ) );
		add_action( 'gachireai_render_common_settings', array( self::class, 'render_common_settings' ) );
		add_action( 'gachireai_site_create_submit', array( self::class, 'site_create_submit' ) );
		add_action( 'gachireai_site_create_ajax', array( self::class, 'site_create_ajax' ) );
		add_filter( 'gachireai_article_settings_sections', array( self::class, 'article_settings_sections' ), 10, 2 );
		add_filter( 'gachireai_progress_article_sections', array( self::class, 'progress_article_sections' ) );
		$site_construction = new Site_Construction();
		add_filter( 'gachireai_site_construction_model', array( $site_construction, 'model' ) );
		add_filter( 'gachireai_maintenance_sections', array( self::class, 'maintenance_extra_sections' ), 10, 2 );
		add_filter( 'gachireai_backup_extra', array( Bootstrap::class, 'backup_extra' ) );
		add_action( 'gachireai_restore_extra', array( Bootstrap::class, 'restore_extra' ) );
		add_action( 'gachireai_settings_reset', array( Bootstrap::class, 'reset_extra' ) );
		add_filter( 'gachireai_progress_ai_rows', array( self::class, 'progress_ai_rows' ), 10, 2 );
		add_filter( 'gachireai_progress_review_sections', array( self::class, 'progress_review_sections' ), 10, 2 );
		if ( is_multisite() ) {
			add_action( 'network_admin_menu', array( self::class, 'register_common_menus' ) );
			add_action( 'admin_post_gachireai_common_settings', array( self::class, 'common_settings_save' ) );
			add_action( 'admin_post_gachireai_site_create', array( self::class, 'site_create_submit' ) );
			add_action( 'wp_ajax_gachireai_site_create', array( self::class, 'site_create_ajax' ) );
		}
		add_filter( 'gachireai_common_scraping_sections', array( self::class, 'common_scraping_sections' ) );
		add_filter( 'gachireai_scraping_legend_model', array( self::class, 'scraping_legend_model' ) );
		add_filter( 'gachireai_common_section_status', array( self::class, 'common_section_status' ), 10, 2 );
		add_filter( 'gachireai_common_extra_sections', array( self::class, 'common_extra_sections' ) );
		add_filter( 'gachireai_common_extra_save', array( self::class, 'common_extra_save' ), 10, 2 );
		add_filter( 'gachireai_common_review_sections', array( self::class, 'common_review_sections' ) );
		add_filter( 'gachireai_common_scraping_save', array( self::class, 'common_scraping_save' ), 10, 2 );
		add_filter( 'gachireai_common_review_save', array( self::class, 'common_review_save' ), 10, 2 );
		add_filter( 'gachireai_api_extra_actions', array( self::class, 'api_extra_actions' ) );
		add_filter( 'gachireai_api_extra_ajax_actions', array( self::class, 'api_extra_ajax_actions' ) );
		add_filter( 'gachireai_api_extra_form_keys', array( self::class, 'api_extra_form_keys' ), 10, 2 );
		add_filter( 'gachireai_api_extra_tab_of', array( self::class, 'api_extra_tab_of' ), 10, 2 );
		add_filter( 'gachireai_api_extra_is_implemented', array( self::class, 'api_extra_is_implemented' ), 10, 2 );
		add_filter( 'gachireai_api_extra_definitions', array( self::class, 'api_extra_definitions' ), 10, 2 );
		add_filter( 'gachireai_api_extra_field_keys', array( self::class, 'api_extra_field_keys' ), 10, 2 );
		add_filter( 'gachireai_api_extra_stored_values', array( self::class, 'api_extra_stored_values' ), 10, 3 );
		add_filter( 'gachireai_api_extra_save', array( self::class, 'api_extra_save' ), 10, 4 );
		add_filter( 'gachireai_api_extra_test', array( self::class, 'api_extra_test' ), 10, 4 );
		add_filter( 'gachireai_api_extra_title', array( self::class, 'api_extra_title' ), 10, 2 );
		add_filter( 'gachireai_api_extra_description', array( self::class, 'api_extra_description' ), 10, 2 );
		add_filter( 'gachireai_api_extra_is_disabled', array( self::class, 'api_extra_is_disabled' ), 10, 2 );
		add_filter( 'gachireai_api_extra_section_note', array( self::class, 'api_extra_section_note' ), 10, 2 );
		add_filter( 'gachireai_api_extra_block_definitions', array( self::class, 'api_extra_block_definitions' ), 10, 2 );
		add_filter( 'gachireai_api_extra_display_values', array( self::class, 'api_extra_display_values' ), 10, 2 );
	}
	public static function add_scraping_tab( array $slugs ): array {
		if ( in_array( Tabs::TAB_SCRAPING, $slugs, true ) ) {
			return $slugs;
		}
		$index = array_search( Tabs::TAB_LLM, $slugs, true );
		if ( false === $index ) {
			$slugs[] = Tabs::TAB_SCRAPING;
		} else {
			array_splice( $slugs, (int) $index + 1, 0, array( Tabs::TAB_SCRAPING ) );
		}
		return array_values( $slugs );
	}
	public static function add_scraping_tab_label( array $labels ): array {
		$labels[ Tabs::TAB_SCRAPING ] = Scraping_Settings::tab_label();
		return $labels;
	}
	public static function render_extra_tab( string $tab ): void {
		if ( Tabs::TAB_SCRAPING === $tab ) {
			( new Scraping_Settings() )->render();
		}
	}
	public static function setup_progress_front_tabs( array $tabs, Setup_Progress $progress ): array {
		$tabs[] = $progress->tab( Tabs::TAB_SCRAPING, Scraping_Settings::progress_sections() );
		return $tabs;
	}
	public static function common_settings_save(): void {
		( new Common_Settings() )->handle_save();
	}
	public static function render_common_settings(): void {
		( new Common_Settings() )->render();
	}
	public static function site_create_submit(): void {
		( new Site_Create() )->handle_submit();
	}
	public static function site_create_ajax(): void {
		( new Site_Create() )->ajax_generate();
	}
	public static function article_settings_sections( $html, array $model = array() ): string {
		return '' !== (string) $html ? (string) $html : Auto_Post_Settings::section_html( $model );
	}
	public static function progress_review_sections( array $sections, Setup_Progress $progress ): array {
		unset( $sections );
		$settings = new Settings();
		$note     = Status::capabilities()->review_group_note();
		foreach ( array( 'youtube', 'mastodon' ) as $group ) {
			if ( Connection_Status::is_revoked( $group, $settings ) ) {
				$note .= ' ' . Connection_Status::revocation_message();
			}
		}
		return array(
			$progress->section(
				__( '掲載数とAIによるレビュー生成', GACHIREAI_TEXT_DOMAIN ),
				Setup_Progress::MARK_SINGLE,
				true,
				'',
				1,
				'ai_review'
			),
			$progress->section( __( '表示と保持', GACHIREAI_TEXT_DOMAIN ), '', true, '', 1, Source_Settings::GROUP ),
			$progress->section(
				__( 'レビュー取得元', GACHIREAI_TEXT_DOMAIN ),
				Setup_Progress::MARK_ANY,
				Source_Settings::is_partner_enabled( Source_Settings::PARTNER_EC_KEY )
					|| array() !== Source_Settings::partner_sns_ids()
					|| array() !== Source_Settings::gachi_sources()
					|| Status::capabilities()->is_free(),
				$note,
				1,
				Source_Settings::PARTNER_GROUP
			),
			$progress->section(
				__( 'リライト', GACHIREAI_TEXT_DOMAIN ),
				'',
				true,
				'',
				1,
				Ec_Review_Use::GROUP
			),
		);
	}
	public static function register_common_menus(): void {
		add_menu_page(
			__( 'ガチレビュー.AI', GACHIREAI_TEXT_DOMAIN ),
			__( 'ガチレビュー.AI', GACHIREAI_TEXT_DOMAIN ),
			'manage_network',
			Common_Tabs::PAGE_SLUG,
			array( self::class, 'render_common_page' ),
			'dashicons-megaphone',
			59
		);
	}
	public static function render_common_page(): void {
		if ( ! is_network_admin() || ! current_user_can( 'manage_network' ) ) {
			return;
		}
		self::render_common_settings();
	}
	public static function progress_article_sections( array $sections ): array {
		return array_merge( $sections, Auto_Post_Settings::progress_sections() );
	}
	public static function maintenance_extra_sections( $html, array $model = array() ): string {
		return '' !== (string) $html ? (string) $html : Site_Construction::section_html( $model );
	}
	public static function progress_ai_rows( array $rows, Settings $settings ): array {
		return array_merge( $rows, Ai_Settings_Progress::progress_rows( $settings ) );
	}
	public static function common_scraping_sections( array $sections ): array {
		return array_merge( $sections, Scraping_Settings::common_sections() );
	}
	public static function scraping_legend_model( array $model ): array {
		return array() !== $model ? $model : Scraping_Legend::model();
	}
	public static function common_section_status( string $status, string $section ): string {
		return '' !== $status ? $status : Scraping_Settings::common_status( $section );
	}
	public static function common_extra_sections( array $sections ): array {
		return array_merge(
			$sections,
			Common_Judge_Settings::sections(),
			Common_Image_Settings::sections()
		);
	}
	public static function common_extra_save( $result, string $section ): ?array {
		if ( null !== $result ) {
			return (array) $result;
		}
		$result = Common_Judge_Settings::save( $section );
		if ( null !== $result ) {
			return $result;
		}
		return Common_Image_Settings::save( $section );
	}
	public static function common_review_sections( array $sections ): array {
		return array_merge( $sections, Common_Mastodon_Settings::sections() );
	}
	public static function common_scraping_save( $result, string $section ): ?array {
		if ( null !== $result ) {
			return (array) $result;
		}
		return Scraping_Settings::common_save( $section );
	}
	public static function common_review_save( $result, string $section ): ?array {
		if ( null !== $result ) {
			return (array) $result;
		}
		return Common_Mastodon_Settings::save( $section );
	}
	public static function api_extra_actions( array $actions ): array {
		return array_merge( $actions, Api_Affiliate_Extra::actions() );
	}
	public static function api_extra_ajax_actions( array $actions ): array {
		return array_merge( $actions, Api_Affiliate_Extra::ajax_actions() );
	}
	public static function api_extra_form_keys( array $keys, string $tab ): array {
		return array_merge( $keys, Api_Affiliate_Extra::form_keys( $tab ) );
	}
	public static function api_extra_tab_of( string $tab, string $key ): string {
		return '' !== $tab ? $tab : Api_Affiliate_Extra::tab_of( $key );
	}
	public static function api_extra_is_implemented( bool $implemented, string $key ): bool {
		return $implemented || Api_Affiliate_Extra::is_implemented( $key );
	}
	public static function api_extra_definitions( array $definitions, string $key ): array {
		return array() !== $definitions ? $definitions : Api_Affiliate_Extra::definitions( $key );
	}
	public static function api_extra_field_keys( array $keys, string $key ): array {
		return array() !== $keys ? $keys : Api_Affiliate_Extra::field_keys( $key );
	}
	public static function api_extra_stored_values( $values, string $key, Settings $store ): ?array {
		if ( null !== $values ) {
			return (array) $values;
		}
		return Api_Affiliate_Extra::stored_values( $key, $store );
	}
	public static function api_extra_save( $result, string $key, Api_Affiliate $host, array $context = array() ): ?array {
		if ( null !== $result ) {
			return (array) $result;
		}
		return Api_Affiliate_Extra::save( $key, $host, $context );
	}
	public static function api_extra_test( $result, string $key, array $values, array $posted = array() ): ?array {
		if ( null !== $result ) {
			return (array) $result;
		}
		return Api_Affiliate_Extra::test( $key, $values, $posted );
	}
	public static function api_extra_title( string $title, string $key ): string {
		return '' !== $title ? $title : Api_Affiliate_Extra::title( $key );
	}
	public static function api_extra_description( string $description, string $key ): string {
		return '' !== $description ? $description : Api_Affiliate_Extra::description( $key );
	}
	public static function api_extra_is_disabled( bool $disabled, string $key ): bool {
		return $disabled || Api_Affiliate_Extra::is_disabled( $key );
	}
	public static function api_extra_section_note( string $note, string $key ): string {
		return '' !== $note ? $note : Api_Affiliate_Extra::section_note( $key );
	}
	public static function api_extra_block_definitions( array $blocks, string $key ): array {
		return array() !== $blocks ? $blocks : Api_Affiliate_Extra::block_definitions( $key );
	}
	public static function api_extra_display_values( array $values, string $key ): array {
		return Api_Affiliate_Extra::display_values( $key, $values );
	}
}
