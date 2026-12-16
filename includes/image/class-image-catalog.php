<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Image;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Image_Catalog {
	public const STYLE_CINEMATIC = 'cinematic';
	public const STYLE_EDITORIAL = 'editorial';
	public const STYLE_3D        = 'minimal3d';
	public const STYLE_FLAT      = 'flat';
	public const STYLE_CUSTOM    = 'custom';
	public const STYLE_SIMPLE_SOLID = 'simple-solid';
	public const FAMILY_PHOTOREAL    = 'photoreal';
	public const FAMILY_ILLUSTRATION = 'illustration';
	public const FAMILY_3DCG         = '3dcg';
	public const FAMILY_ANIME        = 'anime';
	public const FAMILY_PAINT        = 'paint';
	public const FAMILY_SIMPLE       = 'simple';
	private const FAMILIES = array(
		self::FAMILY_SIMPLE       => array(
			'label'  => 'シンプル（非AI）',
			'styles' => array(
				'simple-cat-basic',
				'simple-cat-line',
				'simple-cat-dot',
				'simple-cat-grid',
				'simple-cat-gradient',
				'simple-cat-texture',
			),
		),
	);
	private const STYLES = array(
		'simple-solid'     => array(
			'label'  => 'シンプル（無地）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-gradient'  => array(
			'label'  => 'シンプル（グラデーション）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-stripes'   => array(
			'label'  => 'シンプル（ストライプ）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-geometric' => array(
			'label'  => 'シンプル（幾何学模様）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-gradient-horizontal' => array(
			'label'  => 'シンプル（グラデーション・横）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-gradient-diagonal' => array(
			'label'  => 'シンプル（グラデーション・斜め）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-stripes-horizontal' => array(
			'label'  => 'シンプル（ストライプ・横）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-stripes-vertical' => array(
			'label'  => 'シンプル（ストライプ・縦）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-chevron' => array(
			'label'  => 'シンプル（シェブロン）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-crosshatch' => array(
			'label'  => 'シンプル（クロスハッチ）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-cat-basic' => array(
			'label'  => '単色',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-cat-line' => array(
			'label'  => 'ライン・ストライプ',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-cat-dot' => array(
			'label'  => 'ドット・サークル',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-cat-grid' => array(
			'label'  => 'グリッド・幾何学',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-cat-gradient' => array(
			'label'  => 'グラデーション・光',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-cat-texture' => array(
			'label'  => '質感・テクスチャ',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-geometric-checker' => array(
			'label'  => 'シンプル（幾何学模様・チェッカー）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-geometric-waves' => array(
			'label'  => 'シンプル（幾何学模様・波）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-dots' => array(
			'label'  => 'シンプル（水玉）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-dots-staggered' => array(
			'label'  => 'シンプル（水玉・千鳥）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-concentric' => array(
			'label'  => 'シンプル（同心円）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-bubbles' => array(
			'label'  => 'シンプル（バブル）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-memphis' => array(
			'label'  => 'シンプル（メンフィス）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-grid' => array(
			'label'  => 'シンプル（方眼）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-gingham' => array(
			'label'  => 'シンプル（ギンガムチェック）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-triangles' => array(
			'label'  => 'シンプル（三角形モザイク）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-honeycomb' => array(
			'label'  => 'シンプル（六角形）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-radial' => array(
			'label'  => 'シンプル（放射状）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-bokeh' => array(
			'label'  => 'シンプル（ボケ味）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-aurora' => array(
			'label'  => 'シンプル（オーロラ）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-washi' => array(
			'label'  => 'シンプル（和紙）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-noise' => array(
			'label'  => 'シンプル（ノイズ）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-speedlines' => array(
			'label'  => 'シンプル（集中線）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-sunburst' => array(
			'label'  => 'シンプル（サンバースト）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
		'simple-pixel' => array(
			'label'  => 'シンプル（ドット絵）',
			'prompt' => '',
			'family' => self::FAMILY_SIMPLE,
		),
	);
	public static function styles(): array {
		$styles = array();
		foreach ( self::STYLES as $slug => $entry ) {
			$styles[ (string) $slug ] = (string) $entry['label'];
		}
		foreach ( (array) apply_filters( 'gachireai_image_styles', array() ) as $slug => $label ) {
			$styles[ (string) $slug ] = (string) $label;
		}
		return $styles;
	}
	public static function default_provider(): string {
		$provider = apply_filters( 'gachireai_image_default_provider', '' );
		return is_string( $provider ) ? $provider : '';
	}
	public static function providers(): array {
		return (array) apply_filters( 'gachireai_image_providers', array() );
	}
	public static function has( string $provider ): bool {
		return (bool) apply_filters( 'gachireai_image_has_provider', false, $provider );
	}
	public static function label( string $provider ): string {
		$label = apply_filters( 'gachireai_image_provider_label', $provider, $provider );
		return is_string( $label ) ? $label : $provider;
	}
	public static function models( string $provider ): array {
		return (array) apply_filters( 'gachireai_image_models', array(), $provider );
	}
	public static function default_model( string $provider ): string {
		$model = apply_filters( 'gachireai_image_default_model', '', $provider );
		return is_string( $model ) ? $model : '';
	}
	public static function families(): array {
		$families = array();
		foreach ( self::FAMILIES as $slug => $entry ) {
			$families[ (string) $slug ] = (string) $entry['label'];
		}
		foreach ( (array) apply_filters( 'gachireai_image_families', array() ) as $slug => $label ) {
			$families[ (string) $slug ] = (string) $label;
		}
		return $families;
	}
	public static function styles_in_family( string $family ): array {
		if ( self::FAMILY_SIMPLE !== $family ) {
			return (array) apply_filters( 'gachireai_image_styles_in_family', array(), $family );
		}
		if ( ! isset( self::FAMILIES[ $family ] ) ) {
			return array();
		}
		$styles = array();
		foreach ( (array) self::FAMILIES[ $family ]['styles'] as $slug ) {
			$slug = (string) $slug;
			if ( isset( self::STYLES[ $slug ] ) ) {
				$styles[ $slug ] = (string) self::STYLES[ $slug ]['label'];
			}
		}
		return $styles;
	}
	public static function simple_categories(): array {
		return array(
			'simple-cat-basic'    => array(
				'label'  => '単色',
				'styles' => array( 'simple-solid' ),
			),
			'simple-cat-line'     => array(
				'label'  => 'ライン・ストライプ',
				'styles' => array( 'simple-stripes', 'simple-stripes-horizontal', 'simple-stripes-vertical', 'simple-chevron', 'simple-crosshatch' ),
			),
			'simple-cat-dot'      => array(
				'label'  => 'ドット・サークル',
				'styles' => array( 'simple-geometric', 'simple-dots', 'simple-dots-staggered', 'simple-concentric', 'simple-bubbles', 'simple-memphis' ),
			),
			'simple-cat-grid'     => array(
				'label'  => 'グリッド・幾何学',
				'styles' => array( 'simple-geometric-checker', 'simple-grid', 'simple-gingham', 'simple-triangles', 'simple-honeycomb' ),
			),
			'simple-cat-gradient' => array(
				'label'  => 'グラデーション・光',
				'styles' => array( 'simple-gradient', 'simple-gradient-horizontal', 'simple-gradient-diagonal', 'simple-radial', 'simple-bokeh', 'simple-aurora' ),
			),
			'simple-cat-texture'  => array(
				'label'  => '質感・テクスチャ',
				'styles' => array( 'simple-geometric-waves', 'simple-washi', 'simple-noise', 'simple-speedlines', 'simple-sunburst', 'simple-pixel' ),
			),
		);
	}
	public static function simple_category_of( string $style ): string {
		$style = self::normalize_style( $style );
		foreach ( self::simple_categories() as $cat => $def ) {
			if ( $cat === $style || in_array( $style, (array) $def['styles'], true ) ) {
				return (string) $cat;
			}
		}
		return '';
	}
	private static function pattern_pool( string $category ): array {
		$cats = self::simple_categories();
		return isset( $cats[ $category ]['styles'] ) ? array_values( (array) $cats[ $category ]['styles'] ) : array();
	}
	public static function default_pattern( string $category ): string {
		$pool = self::pattern_pool( $category );
		return (string) ( $pool[0] ?? self::STYLE_SIMPLE_SOLID );
	}
	public static function random_pattern( string $category, array $exclude = array() ): string {
		$pool = self::pattern_pool( $category );
		if ( array() === $pool ) {
			return self::STYLE_SIMPLE_SOLID;
		}
		if ( array() !== $exclude ) {
			$filtered = array_values( array_diff( $pool, $exclude ) );
			if ( array() !== $filtered ) {
				$pool = $filtered;
			}
		}
		return (string) $pool[ array_rand( $pool ) ];
	}
	public static function normalize_pattern( string $pattern ): string {
		$cats = self::simple_categories();
		if ( isset( $cats[ $pattern ] ) ) {
			return self::default_pattern( $pattern );
		}
		foreach ( $cats as $def ) {
			if ( in_array( $pattern, (array) $def['styles'], true ) ) {
				return $pattern;
			}
		}
		return self::STYLE_SIMPLE_SOLID;
	}
	public static function pattern_for_category( string $pattern, string $category ): string {
		$pool = self::pattern_pool( $category );
		if ( in_array( $pattern, $pool, true ) ) {
			return $pattern;
		}
		return (string) ( $pool[0] ?? self::STYLE_SIMPLE_SOLID );
	}
	public static function family_of( string $style ): string {
		if ( self::STYLE_CUSTOM === $style ) {
			return self::STYLE_CUSTOM;
		}
		if ( isset( self::STYLES[ $style ] ) ) {
			return self::FAMILY_SIMPLE;
		}
		$family = apply_filters( 'gachireai_image_family_of', self::FAMILY_SIMPLE, $style );
		return is_string( $family ) && '' !== $family ? $family : self::FAMILY_SIMPLE;
	}
	public static function is_simple_style( string $style ): bool {
		return self::FAMILY_SIMPLE === self::family_of( $style );
	}
	public static function default_style( string $family ): string {
		if ( self::FAMILY_SIMPLE === $family ) {
			$styles = array_keys( self::styles_in_family( self::FAMILY_SIMPLE ) );
			return (string) ( $styles[0] ?? self::STYLE_SIMPLE_SOLID );
		}
		$style = apply_filters( 'gachireai_image_default_style', self::STYLE_SIMPLE_SOLID, $family );
		return is_string( $style ) && '' !== $style ? $style : self::STYLE_SIMPLE_SOLID;
	}
	public static function normalize_style( string $style ): string {
		if ( self::STYLE_CUSTOM === $style ) {
			return self::STYLE_CUSTOM;
		}
		if ( isset( self::STYLES[ $style ] ) ) {
			return $style;
		}
		$normalized = apply_filters( 'gachireai_image_normalize_style', self::STYLE_SIMPLE_SOLID, $style );
		return is_string( $normalized ) && '' !== $normalized ? $normalized : self::STYLE_SIMPLE_SOLID;
	}
	public static function allowed_families(): array {
		return array_values( (array) apply_filters( 'gachireai_image_allowed_families', array( self::FAMILY_SIMPLE ) ) );
	}
	public static function default_family(): string {
		return (string) apply_filters( 'gachireai_image_default_family', self::FAMILY_SIMPLE );
	}
	public static function restricted_choice_label(): string {
		return (string) apply_filters( 'gachireai_image_restricted_choice_label', '' );
	}
	public static function effective_style( string $style ): string {
		$default = self::default_effective_style( $style );
		return (string) apply_filters( 'gachireai_image_effective_style', $default, $style );
	}
	private static function default_effective_style( string $style ): string {
		if ( self::STYLE_CUSTOM === $style ) {
			return self::STYLE_SIMPLE_SOLID;
		}
		return self::FAMILY_SIMPLE === self::family_of( $style )
			? $style
			: self::STYLE_SIMPLE_SOLID;
	}
}
