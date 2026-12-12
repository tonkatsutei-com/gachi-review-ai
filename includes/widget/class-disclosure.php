<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Widget;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
final class Disclosure {
	public const WIDGET_ID_BASE = 'gachireai_disclosure';
	private const MODE_OPTION = 'gachireai_disclosure_mode';
	public const MODE_SIDEBAR = 'sidebar';
	public const MODE_CONTENT = 'content';
	public const AREA_ID = 'gachireai_disclosure_content';
	private const AREA_MIGRATED_OPTION = 'gachireai_disclosure_area_migrated';
	private static bool $content_prepended = false;
	public static function register(): void {
		add_action( 'widgets_init', array( Disclosure_Widget::class, 'register' ) );
		add_action( 'widgets_init', array( self::class, 'register_area' ) );
		if ( self::is_cocoon_theme() ) {
			add_action( 'singular_entry_content_before', array( self::class, 'render_content_area_action' ) );
		} else {
			add_filter( 'the_content', array( self::class, 'prepend_to_content' ) );
		}
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_front' ) );
		add_action( 'admin_init', array( self::class, 'maybe_auto_install' ) );
	}
	public static function enqueue_front(): void {
		$path = GACHIREAI_PLUGIN_DIR . 'assets/css/disclosure.css';
		if ( ! is_readable( $path ) ) {
			return;
		}
		wp_enqueue_style(
			'gachireai-disclosure',
			GACHIREAI_PLUGIN_URL . 'assets/css/disclosure.css',
			array(),
			(string) filemtime( $path )
		);
	}
	private static function is_cocoon_theme(): bool {
		if ( ! function_exists( 'wp_get_theme' ) ) {
			return false;
		}
		$theme    = wp_get_theme();
		$template = strtolower( (string) $theme->get( 'Template' ) );
		$name     = strtolower( (string) $theme->get( 'Name' ) );
		return str_contains( $template, 'cocoon' ) || str_contains( $name, 'cocoon' );
	}
	public static function prepend_to_content( $content ) {
		if ( is_admin() || self::$content_prepended ) {
			return $content;
		}
		if ( self::MODE_CONTENT !== (string) get_option( self::MODE_OPTION, '' ) ) {
			return $content;
		}
		if ( ! is_string( $content ) || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		self::$content_prepended = true;
		return self::render_content_area() . $content;
	}
	private static function render_content_area(): string {
		if ( ! function_exists( 'is_active_sidebar' ) || ! function_exists( 'dynamic_sidebar' ) ) {
			return '';
		}
		if ( ! is_active_sidebar( self::AREA_ID ) ) {
			return '';
		}
		ob_start();
		dynamic_sidebar( self::AREA_ID );
		return (string) ob_get_clean();
	}
	public static function render_content_area_action(): void {
		if ( self::$content_prepended ) {
			return;
		}
		if ( self::MODE_CONTENT !== (string) get_option( self::MODE_OPTION, '' ) ) {
			return;
		}
		self::$content_prepended = true;
		echo self::render_content_area(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	public static function register_area(): void {
		if ( ! function_exists( 'register_sidebar' ) ) {
			return;
		}
		register_sidebar(
			array(
				'name'          => __( '[ガ]表示位置', GACHIREAI_TEXT_DOMAIN ),
				'id'            => self::AREA_ID,
				'description'   => __( 'サイドバーが無いテーマで、開示を記事タイトルの下へ表示します。', GACHIREAI_TEXT_DOMAIN ),
				'before_widget' => '',
				'after_widget'  => '',
				'before_title'  => '',
				'after_title'   => '',
			)
		);
	}
	public static function render( string $title = '' ): string {
		$settings = new Settings();
		$items    = array();
		foreach ( $settings->disclosure() as $item ) {
			if ( '1' !== (string) ( $item['enabled'] ?? '' ) ) {
				continue;
			}
			$text = trim( (string) ( $item['text'] ?? '' ) );
			if ( '' === $text ) {
				continue;
			}
			$items[] = array( 'text' => esc_html( $text ) );
		}
		if ( array() === $items ) {
			return '';
		}
		$title = trim( $title );
		try {
			return ( new Php_Renderer() )->render(
				'front/disclosure-widget',
				array(
					'title'            => esc_html( $title ),
					'has_title'        => '' !== $title,
					'disclosure_items' => $items,
				)
			);
		} catch ( \Throwable $e ) {
			return '';
		}
	}
	public static function ensure_installed(): void {
		if ( ! did_action( 'widgets_init' ) ) {
			return;
		}
		self::migrate_titles();
		self::migrate_content_area();
		if ( self::is_installed() ) {
			return;
		}
		$index = self::ensure_instance();
		if ( self::place_in_sidebar( $index ) ) {
			update_option( self::MODE_OPTION, self::MODE_SIDEBAR );
			return;
		}
		self::place_widget( self::AREA_ID, $index );
		update_option( self::MODE_OPTION, self::MODE_CONTENT );
	}
	public static function sync_titles( string $heading ): void {
		$heading = trim( $heading );
		if ( '' === $heading ) {
			return;
		}
		$option    = 'widget_' . self::WIDGET_ID_BASE;
		$instances = get_option( $option, array() );
		if ( ! is_array( $instances ) || array() === $instances ) {
			return;
		}
		$changed = false;
		foreach ( $instances as $key => $instance ) {
			if ( ! is_numeric( $key ) || ! is_array( $instance ) ) {
				continue;
			}
			if ( (string) ( $instance['title'] ?? '' ) !== $heading ) {
				$instances[ $key ]['title'] = $heading;
				$changed                    = true;
			}
		}
		if ( $changed ) {
			update_option( $option, $instances );
		}
	}
	public static function purge_caches(): void {
		if ( function_exists( 'wp_cache_flush' ) ) {
			wp_cache_flush();
		}
		if ( function_exists( 'delete_all_theme_caches' ) ) {
			delete_all_theme_caches();
		}
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- LiteSpeed Cache の公開フック。
		do_action( 'litespeed_purge_all' );
		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
		}
		if ( function_exists( 'w3tc_flush_all' ) ) {
			w3tc_flush_all();
		}
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
		}
	}
	public static function maybe_auto_install(): void {
		if ( ! function_exists( 'current_user_can' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		self::ensure_installed();
	}
	private static function is_installed(): bool {
		$mode = (string) get_option( self::MODE_OPTION, '' );
		if ( self::MODE_SIDEBAR === $mode || self::MODE_CONTENT === $mode ) {
			return true;
		}
		return self::has_widget_instance();
	}
	private static function has_widget_instance(): bool {
		$sidebars = wp_get_sidebars_widgets(); // phpcs:ignore Generic.PHP.ForbiddenFunctions.Found -- ウィジェット配置の確認に必要
		if ( ! is_array( $sidebars ) ) {
			return false;
		}
		foreach ( $sidebars as $id => $widgets ) {
			if ( 'array_version' === $id || ! is_array( $widgets ) ) {
				continue;
			}
			foreach ( $widgets as $widget ) {
				if ( is_string( $widget ) && str_starts_with( $widget, self::WIDGET_ID_BASE . '-' ) ) {
					return true;
				}
			}
		}
		return false;
	}
	private static function migrate_content_area(): void {
		if ( get_option( self::AREA_MIGRATED_OPTION ) ) {
			return;
		}
		if ( self::MODE_CONTENT === (string) get_option( self::MODE_OPTION, '' ) ) {
			self::place_widget( self::AREA_ID, self::ensure_instance() );
		}
		update_option( self::AREA_MIGRATED_OPTION, '1' );
	}
	private static function migrate_titles(): void {
		if ( get_option( 'gachireai_disclosure_title_migrated' ) ) {
			return;
		}
		$option    = 'widget_' . self::WIDGET_ID_BASE;
		$instances = get_option( $option, array() );
		if ( is_array( $instances ) ) {
			$changed = false;
			foreach ( $instances as $key => $instance ) {
				if ( is_numeric( $key ) && is_array( $instance ) && '' === trim( (string) ( $instance['title'] ?? '' ) ) ) {
					$instances[ $key ]['title'] = ( new Settings() )->disclosure_heading();
					$changed                    = true;
				}
			}
			if ( $changed ) {
				update_option( $option, $instances );
			}
		}
		update_option( 'gachireai_disclosure_title_migrated', '1' );
	}
	private static function ensure_instance(): int {
		$option    = 'widget_' . self::WIDGET_ID_BASE;
		$instances = get_option( $option, array() );
		if ( ! is_array( $instances ) ) {
			$instances = array();
		}
		foreach ( $instances as $key => $instance ) {
			if ( is_numeric( $key ) && is_array( $instance ) ) {
				return (int) $key;
			}
		}
		$index                     = self::free_instance_index( $instances );
		$instances[ $index ]       = array( 'title' => ( new Settings() )->disclosure_heading() );
		$instances['_multiwidget'] = 1;
		update_option( $option, $instances );
		return $index;
	}
	private static function place_widget( string $sidebar_id, int $index ): void {
		$sidebars = wp_get_sidebars_widgets(); // phpcs:ignore Generic.PHP.ForbiddenFunctions.Found -- ウィジェット配置の確認に必要
		if ( ! is_array( $sidebars ) ) {
			$sidebars = array();
		}
		$widgets   = ( isset( $sidebars[ $sidebar_id ] ) && is_array( $sidebars[ $sidebar_id ] ) ) ? $sidebars[ $sidebar_id ] : array();
		$widget_id = self::WIDGET_ID_BASE . '-' . $index;
		if ( ! in_array( $widget_id, $widgets, true ) ) {
			$widgets[] = $widget_id;
		}
		$sidebars[ $sidebar_id ] = $widgets;
		wp_set_sidebars_widgets( $sidebars );
	}
	private static function place_in_sidebar( int $index ): bool {
		global $wp_registered_sidebars;
		$registered = is_array( $wp_registered_sidebars ) ? $wp_registered_sidebars : array();
		$target     = self::pick_sidebar( array_keys( $registered ) );
		if ( null === $target ) {
			return false;
		}
		self::place_widget( $target, $index );
		return true;
	}
	private static function pick_sidebar( array $ids ): ?string {
		$area = self::AREA_ID;
		$ids  = array_values(
			array_filter(
				$ids,
				static function ( $id ) use ( $area ): bool {
					return is_string( $id ) && '' !== $id && 'wp_inactive_widgets' !== $id && $area !== $id;
				}
			)
		);
		if ( array() === $ids ) {
			return null;
		}
		$preferred = array( 'sidebar-1', 'sidebar', 'sidebar-primary', 'primary', 'main', 'widget-area-1' );
		foreach ( $preferred as $want ) {
			if ( in_array( $want, $ids, true ) ) {
				return $want;
			}
		}
		return (string) $ids[0];
	}
	private static function free_instance_index( array $instances ): int {
		$index = 2;
		while ( isset( $instances[ $index ] ) ) {
			++$index;
		}
		return $index;
	}
}
