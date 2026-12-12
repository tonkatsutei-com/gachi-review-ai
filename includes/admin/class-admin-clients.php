<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;
use Tonkatsutei\Gachi_Review_AI\Settings;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Admin_Clients {
	public const ROLE_LICENSE = 'license_settings';
	public const ROLE_SCRAPING_SETTINGS = 'scraping_settings';
	public const ROLE_SCRAPING_LEGEND = 'scraping_legend';
	public const ROLE_SITE_CONSTRUCTION = 'site_construction';
	public const ROLE_ARTICLE_EXTRA = 'article_extra';
	public const ROLE_AI_PROGRESS = 'ai_progress';
	public const ROLE_COMMON_REVIEW = 'common_review';
	public const ROLE_COMMON_SETTINGS = 'common_settings';
	public const ROLE_SITE_CREATE = 'site_create';
	public const LICENSE_COMMON_FIELD = 'gachireai_license_common';
	private static array $classes = array();
	private static array $instances = array();
	public static function register( string $role, string $class ): void {
		self::$classes[ $role ] = $class;
	}
	public static function has( string $role ): bool {
		return isset( self::$classes[ $role ] );
	}
	public static function class_for( string $role ): ?string {
		return self::$classes[ $role ] ?? null;
	}
	public static function is_available( string $role ): bool {
		return self::has( $role );
	}
	private static function call( string $role, string $method, array $args, $default ) {
		$class = self::class_for( $role );
		if ( null !== $class && method_exists( $class, $method ) ) {
			return $class::$method( ...$args );
		}
		return $default;
	}
	private static function instance( string $role ): ?object {
		$class = self::class_for( $role );
		if ( null === $class ) {
			return null;
		}
		if ( ! isset( self::$instances[ $role ] ) ) {
			self::$instances[ $role ] = new $class();
		}
		return self::$instances[ $role ];
	}
	public static function license_form_model(): array {
		return (array) self::call( self::ROLE_LICENSE, 'form_model', array(), array() );
	}
	public static function license_only_model(): array {
		return (array) self::call( self::ROLE_LICENSE, 'license_only_model', array(), array() );
	}
	public static function license_matrix_model(): array {
		return (array) self::call( self::ROLE_LICENSE, 'matrix_model', array(), array() );
	}
	public static function scraping_legend_model(): array {
		return (array) self::call( self::ROLE_SCRAPING_LEGEND, 'model', array(), array() );
	}
	public static function scraping_legend_tags( string $service_id ): array {
		return (array) self::call( self::ROLE_SCRAPING_LEGEND, 'tags', array( $service_id ), array() );
	}
	public static function scraping_settings(): ?object {
		return self::instance( self::ROLE_SCRAPING_SETTINGS );
	}
	public static function scraping_tab_label(): string {
		$label = self::call( self::ROLE_SCRAPING_SETTINGS, 'tab_label', array(), '' );
		return is_string( $label ) ? $label : '';
	}
	public static function common_scraping_sections(): array {
		return (array) self::call( self::ROLE_SCRAPING_SETTINGS, 'common_sections', array(), array() );
	}
	public static function common_scraping_save( string $section ): ?array {
		$result = self::call( self::ROLE_SCRAPING_SETTINGS, 'common_save', array( $section ), null );
		return is_array( $result ) ? $result : null;
	}
	public static function common_scraping_status( string $section ): string {
		$status = self::call( self::ROLE_SCRAPING_SETTINGS, 'common_status', array( $section ), '' );
		return is_string( $status ) ? $status : '';
	}
	public static function common_review_sections(): array {
		return (array) self::call( self::ROLE_COMMON_REVIEW, 'sections', array(), array() );
	}
	public static function common_review_save( string $section ): ?array {
		$result = self::call( self::ROLE_COMMON_REVIEW, 'save', array( $section ), null );
		return is_array( $result ) ? $result : null;
	}
	public static function progress_scraping_sections(): array {
		return (array) self::call( self::ROLE_SCRAPING_SETTINGS, 'progress_sections', array(), array() );
	}
	public static function site_construction(): ?object {
		return self::instance( self::ROLE_SITE_CONSTRUCTION );
	}
	public static function site_construction_model(): array {
		$instance = self::site_construction();
		if ( null !== $instance && method_exists( $instance, 'model' ) ) {
			return (array) $instance->model();
		}
		return array();
	}
	public static function common_settings(): ?object {
		return self::instance( self::ROLE_COMMON_SETTINGS );
	}
	public static function site_create(): ?object {
		return self::instance( self::ROLE_SITE_CREATE );
	}
	public static function progress_article_sections(): array {
		return (array) self::call( self::ROLE_ARTICLE_EXTRA, 'progress_sections', array(), array() );
	}
	public static function progress_ai_rows( Settings $settings ): array {
		return (array) self::call( self::ROLE_AI_PROGRESS, 'progress_rows', array( $settings ), array() );
	}
}
