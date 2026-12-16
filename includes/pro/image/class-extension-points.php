<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Image;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Catalog as Core_Catalog;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Style_Ajax;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Profile;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Extension_Points {
	public static function register(): void {
		add_filter( 'gachireai_image_styles', array( Catalog::class, 'styles' ) );
		add_filter( 'gachireai_image_default_provider', array( Catalog::class, 'default_provider' ) );
		add_filter( 'gachireai_image_providers', array( Catalog::class, 'providers' ) );
		add_filter( 'gachireai_image_has_provider', array( self::class, 'has_provider' ), 10, 2 );
		add_filter( 'gachireai_image_provider_label', array( self::class, 'provider_label' ), 10, 2 );
		add_filter( 'gachireai_image_models', array( self::class, 'models' ), 10, 2 );
		add_filter( 'gachireai_image_default_model', array( self::class, 'default_model' ), 10, 2 );
		add_filter( 'gachireai_image_families', array( Catalog::class, 'families' ) );
		add_filter( 'gachireai_image_styles_in_family', array( self::class, 'styles_in_family' ), 10, 2 );
		add_filter( 'gachireai_image_family_of', array( self::class, 'family_of' ), 10, 2 );
		add_filter( 'gachireai_image_default_style', array( self::class, 'default_style' ), 10, 2 );
		add_filter( 'gachireai_image_normalize_style', array( self::class, 'normalize_style' ), 10, 2 );
		add_filter( 'gachireai_image_allowed_families', array( self::class, 'allowed_families' ) );
		add_filter( 'gachireai_image_default_family', array( self::class, 'default_family' ) );
		add_filter( 'gachireai_image_restricted_choice_label', array( self::class, 'restricted_choice_label' ) );
		add_filter( 'gachireai_image_effective_style', array( self::class, 'effective_style' ), 10, 2 );
		add_filter( 'gachireai_image_manager_available', array( self::class, 'manager_available' ), 10, 3 );
		add_filter( 'gachireai_image_available', array( self::class, 'image_available' ), 10, 3 );
		add_filter( 'gachireai_image_render_eyecatch', array( self::class, 'render_eyecatch' ), 10, 9 );
		add_filter( 'gachireai_image_render_favicon', array( self::class, 'render_favicon' ), 10, 5 );
		add_filter( 'gachireai_image_render_profile', array( self::class, 'render_profile' ), 10, 5 );
		add_filter( 'gachireai_image_render_top_eyecatch', array( self::class, 'render_top_eyecatch' ), 10, 8 );
		add_filter( 'gachireai_eyecatch_definitions', array( Style_Custom::class, 'eyecatch_definitions' ), 10, 2 );
		add_filter( 'gachireai_image_style_family_options', array( Style_Custom::class, 'style_family_options' ) );
		add_filter( 'gachireai_image_style_family_disabled', array( Style_Custom::class, 'style_family_disabled' ) );
		add_filter( 'gachireai_image_style_description', array( Style_Custom::class, 'style_description' ) );
		add_filter( 'gachireai_image_style_picker_family_options', array( Style_Custom::class, 'picker_family_options' ), 10, 2 );
		add_filter( 'gachireai_image_style_picker_description', array( Style_Custom::class, 'picker_description' ) );
		add_filter( 'gachireai_site_image_definitions', array( Style_Custom::class, 'site_image_definitions' ) );
		add_filter( 'gachireai_site_image_style_models', array( Style_Custom::class, 'style_models' ), 10, 3 );
		add_filter( 'gachireai_image_style_resolver', array( Style_Custom::class, 'style_resolver' ), 10, 3 );
		add_action( 'wp_ajax_' . Style_Ajax::ACTION, array( new Style_Ajax(), 'ajax_propose_style' ) );
	}
	public static function manager_available( $default, array $image = array(), ?Settings $settings = null ): bool {
		unset( $default );
		if ( ! $settings instanceof Settings ) {
			return false;
		}
		return Manager::is_available( $image, $settings );
	}
	public static function image_available( $available, array $image = array(), ?Settings $settings = null ): bool {
		if ( self::is_simple( (string) ( $image['style'] ?? '' ) ) ) {
			return (bool) $available;
		}
		if ( ! $settings instanceof Settings ) {
			return false;
		}
		return Manager::is_available( $image, $settings ) && Status::capabilities()->can_generate_image();
	}
	public static function render_eyecatch( $fallback, int $post_id = 0, string $title = '', array $product = array(), ?Site_Profile $profile = null, bool $force = false, ?Settings $settings = null, int $width = 1200, int $height = 630 ): callable {
		if ( ! is_callable( $fallback ) ) {
			$fallback = static fn(): array => array();
		}
		if ( ! $settings instanceof Settings || ! $profile instanceof Site_Profile ) {
			return $fallback;
		}
		if ( self::is_simple( (string) ( $settings->image()['style'] ?? '' ) ) ) {
			return $fallback;
		}
		return static fn(): array => Renderer::eyecatch( $post_id, $title, $product, $profile, $force, $settings, $width, $height );
	}
	public static function render_favicon( $fallback, array $image = array(), ?Settings $settings = null, ?Site_Profile $profile = null, int $size = 512 ): callable {
		if ( ! is_callable( $fallback ) ) {
			$fallback = static fn(): array => array();
		}
		if ( ! $settings instanceof Settings || ! $profile instanceof Site_Profile ) {
			return $fallback;
		}
		if ( self::is_simple( (string) ( $image['style'] ?? '' ) ) ) {
			return $fallback;
		}
		return static fn(): array => Renderer::favicon( $settings, $profile, $size );
	}
	public static function render_profile( $fallback, array $image = array(), ?Settings $settings = null, ?Site_Profile $profile = null, int $size = 512 ): callable {
		if ( ! is_callable( $fallback ) ) {
			$fallback = static fn(): array => array();
		}
		if ( ! $settings instanceof Settings || ! $profile instanceof Site_Profile ) {
			return $fallback;
		}
		if ( self::is_simple( (string) ( $image['style'] ?? '' ) ) ) {
			return $fallback;
		}
		return static fn(): array => Renderer::profile( $settings, $profile, $size );
	}
	public static function render_top_eyecatch( $fallback, array $image = array(), ?Settings $settings = null, ?Site_Profile $profile = null, ?string $site_name = null, ?string $description = null, int $width = 1200, int $height = 630 ): callable {
		if ( ! is_callable( $fallback ) ) {
			$fallback = static fn(): array => array();
		}
		if ( ! $settings instanceof Settings || ! $profile instanceof Site_Profile ) {
			return $fallback;
		}
		if ( self::is_simple( (string) ( $image['style'] ?? '' ) ) ) {
			return $fallback;
		}
		return static fn(): array => Renderer::top_eyecatch( $settings, $profile, $site_name, $description, $width, $height );
	}
	private static function is_simple( string $style ): bool {
		return Core_Catalog::is_simple_style( Core_Catalog::effective_style( $style ) );
	}
	public static function has_provider( $default, string $provider = '' ): bool {
		unset( $default );
		return Catalog::has( $provider );
	}
	public static function provider_label( $default, string $provider = '' ): string {
		unset( $default );
		return Catalog::label( $provider );
	}
	public static function models( $default, string $provider = '' ): array {
		unset( $default );
		return Catalog::models( $provider );
	}
	public static function default_model( $default, string $provider = '' ): string {
		unset( $default );
		return Catalog::default_model( $provider );
	}
	public static function styles_in_family( $default, string $family = '' ): array {
		unset( $default );
		return Catalog::styles_in_family( $family );
	}
	public static function family_of( $default, string $style = '' ): string {
		unset( $default );
		return Catalog::family_of( $style );
	}
	public static function default_style( $default, string $family = '' ): string {
		unset( $default );
		return Catalog::default_style( $family );
	}
	public static function normalize_style( $default, string $style = '' ): string {
		unset( $default );
		return Catalog::normalize_style( $style );
	}
	public static function allowed_families( $default ): array {
		unset( $default );
		return Status::capabilities()->allowed_image_families();
	}
	public static function default_family( $default ): string {
		unset( $default );
		return Status::capabilities()->is_free()
			? Core_Catalog::FAMILY_SIMPLE
			: Core_Catalog::FAMILY_PHOTOREAL;
	}
	public static function restricted_choice_label( $default ): string {
		unset( $default );
		return Status::capabilities()->restricted_choice_label();
	}
	public static function effective_style( $default, string $style = '' ): string {
		unset( $default );
		return Status::capabilities()->effective_image_style( $style );
	}
}
