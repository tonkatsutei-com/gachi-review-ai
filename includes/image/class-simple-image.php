<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Image;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Simple_Image {
	private const EYECATCH_WIDTH  = 1200;
	private const EYECATCH_HEIGHT = 630;
	private const ICON_SIZE = 512;
	private const PROFILE_ICON_SCALE_MIN = 0.8;
	private const PROFILE_ICON_SCALE_MAX = 2.0;
	private const PROFILE_ICON_TOP_MARGIN_RATIO = 0.06;
	private const VARIATION = array(
		'simple-stripes'            => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'phase'   => array(
				'min' => 0.0,
				'max' => 0.999,
			),
		),
		'simple-stripes-horizontal' => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'phase'   => array(
				'min' => 0.0,
				'max' => 0.999,
			),
		),
		'simple-stripes-vertical'   => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'phase'   => array(
				'min' => 0.0,
				'max' => 0.999,
			),
		),
		'simple-crosshatch'         => array(
			'density'   => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'thickness' => array(
				'min' => 0.6,
				'max' => 1.5,
			),
			'phase'     => array(
				'min' => 0.0,
				'max' => 0.999,
			),
		),
		'simple-dots'               => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'size'    => array(
				'min' => 0.6,
				'max' => 1.5,
			),
			'phase'   => array(
				'min' => 0.0,
				'max' => 0.999,
			),
		),
		'simple-dots-staggered'     => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'size'    => array(
				'min' => 0.6,
				'max' => 1.5,
			),
			'phase'   => array(
				'min' => 0.0,
				'max' => 0.999,
			),
		),
		'simple-grid'               => array(
			'density'   => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'thickness' => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-geometric-checker'  => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'phase'   => array(
				'min' => 0.0,
				'max' => 0.999,
			),
		),
		'simple-gingham'            => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'phase'   => array(
				'min' => 0.0,
				'max' => 0.999,
			),
		),
		'simple-honeycomb'          => array(
			'density'   => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'thickness' => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-pixel'              => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'phase'   => array(
				'min' => 0.0,
				'max' => 0.999,
			),
		),
		'simple-chevron'            => array(
			'density'   => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'thickness' => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-geometric'          => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'size'    => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-geometric-waves'    => array(
			'density'   => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'thickness' => array(
				'min' => 0.6,
				'max' => 1.5,
			),
			'size'      => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-concentric'         => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
		),
		'simple-bubbles'            => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'size'    => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-memphis'            => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'size'    => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-triangles'          => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
		),
		'simple-radial'             => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
		),
		'simple-bokeh'              => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'size'    => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-aurora'             => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'size'    => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-washi'              => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'size'    => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-noise'              => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
		),
		'simple-speedlines'         => array(
			'density'   => array(
				'min' => 0.8,
				'max' => 1.25,
			),
			'thickness' => array(
				'min' => 0.6,
				'max' => 1.5,
			),
		),
		'simple-sunburst'           => array(
			'density' => array(
				'min' => 0.8,
				'max' => 1.25,
			),
		),
	);
	public static function is_available(): bool {
		return function_exists( 'imagecreatetruecolor' )
			&& function_exists( 'imagecolorallocate' )
			&& function_exists( 'imagecolorallocatealpha' )
			&& function_exists( 'imagefilledrectangle' )
			&& function_exists( 'imagefilledellipse' )
			&& function_exists( 'imagefilledpolygon' )
			&& function_exists( 'imagepolygon' )
			&& function_exists( 'imagejpeg' )
			&& function_exists( 'imagepng' );
	}
	public static function eyecatch( string $pattern, string $param_seed = '' ): array {
		if ( ! self::is_available() ) {
			throw new \RuntimeException( esc_html__( 'このサーバーでは GD が有効でないため、シンプル画像を生成できません。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$param_seed = self::ensure_seed( $param_seed );
		$width  = self::EYECATCH_WIDTH;
		$height = self::EYECATCH_HEIGHT;
		$pattern = Image_Catalog::normalize_pattern( $pattern );
		$image = self::render_pattern( $width, $height, $pattern, self::palette( $param_seed ), $param_seed );
		ob_start();
		imagejpeg( $image, null, 88 );
		$data = (string) ob_get_clean();
		imagedestroy( $image );
		return array(
			'data'   => $data,
			'mime'   => 'image/jpeg',
			'width'  => $width,
			'height' => $height,
		);
	}
	private static function paint_pattern( $image, int $width, int $height, string $pattern, array $palette, string $param_seed ): void {
		$params = self::resolve_params( $pattern, $param_seed );
		switch ( $pattern ) {
			case 'simple-gradient':
				self::paint_gradient( $image, $width, $height, $palette );
				break;
			case 'simple-gradient-horizontal':
				self::paint_gradient_horizontal( $image, $width, $height, $palette );
				break;
			case 'simple-gradient-diagonal':
				self::paint_gradient_diagonal( $image, $width, $height, $palette );
				break;
			case 'simple-stripes':
				self::paint_stripes( $image, $width, $height, $palette, $params );
				break;
			case 'simple-stripes-horizontal':
				self::paint_stripes_horizontal( $image, $width, $height, $palette, $params );
				break;
			case 'simple-stripes-vertical':
				self::paint_stripes_vertical( $image, $width, $height, $palette, $params );
				break;
			case 'simple-chevron':
				self::paint_chevron( $image, $width, $height, $palette, $params );
				break;
			case 'simple-crosshatch':
				self::paint_crosshatch( $image, $width, $height, $palette, $params );
				break;
			case 'simple-geometric':
				self::paint_geometric( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-geometric-checker':
				self::paint_geometric_checker( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-geometric-waves':
				self::paint_geometric_waves( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-dots':
				self::paint_dots( $image, $width, $height, $palette, $params );
				break;
			case 'simple-dots-staggered':
				self::paint_dots_staggered( $image, $width, $height, $palette, $params );
				break;
			case 'simple-concentric':
				self::paint_concentric( $image, $width, $height, $palette, $params );
				break;
			case 'simple-bubbles':
				self::paint_bubbles( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-memphis':
				self::paint_memphis( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-grid':
				self::paint_grid( $image, $width, $height, $palette, $params );
				break;
			case 'simple-gingham':
				self::paint_gingham( $image, $width, $height, $palette, $params );
				break;
			case 'simple-triangles':
				self::paint_triangles( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-honeycomb':
				self::paint_honeycomb( $image, $width, $height, $palette, $params );
				break;
			case 'simple-radial':
				self::paint_radial( $image, $width, $height, $palette, $params );
				break;
			case 'simple-bokeh':
				self::paint_bokeh( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-aurora':
				self::paint_aurora( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-washi':
				self::paint_washi( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-noise':
				self::paint_noise( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-speedlines':
				self::paint_speedlines( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-sunburst':
				self::paint_sunburst( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-pixel':
				self::paint_pixel( $image, $width, $height, $palette, $param_seed, $params );
				break;
			case 'simple-solid':
			default:
				self::paint_solid( $image, $width, $height, $palette );
				break;
		}
	}
	public static function favicon( string $pattern, string $param_seed = '', string $avoid_icon = '', string $icon_seed = '' ): array {
		$param_seed = self::ensure_seed( $param_seed );
		$icon_seed  = self::ensure_seed( $icon_seed );
		$pool       = Tabler_Icons::favicon_slugs();
		$slug = self::pick_icon_slug( $pool, $icon_seed, $avoid_icon );
		$out  = self::icon( $slug, $pattern, $param_seed );
		$out['icon'] = $slug;
		return $out;
	}
	public static function profile( string $pattern, string $param_seed = '', string $avoid_icon = '', string $icon_seed = '' ): array {
		$param_seed = self::ensure_seed( $param_seed );
		$icon_seed  = self::ensure_seed( $icon_seed );
		$pool       = Tabler_Icons::profile_slugs();
		$slug = self::pick_icon_slug( $pool, $icon_seed, $avoid_icon );
		$scale      = self::icon_scale( $icon_seed );
		$top_margin = (int) round( self::ICON_SIZE * self::PROFILE_ICON_TOP_MARGIN_RATIO );
		$out        = self::icon( $slug, $pattern, $param_seed, $scale, $top_margin );
		$out['icon'] = $slug;
		return $out;
	}
	private static function pick_icon_slug( array $pool, string $seed, string $avoid_icon ): string {
		$pool  = array_values( $pool );
		$count = count( $pool );
		if ( $count <= 0 ) {
			return '';
		}
		$index = self::seed_index( $seed, $count );
		$slug  = (string) $pool[ $index ];
		if ( '' !== $avoid_icon && $slug === $avoid_icon && $count > 1 ) {
			$slug = (string) $pool[ ( $index + 1 ) % $count ];
		}
		return $slug;
	}
	private static function icon_scale( string $seed ): float {
		$u = self::seed_index( $seed . ':scale', 10000 ) / 10000;
		return self::PROFILE_ICON_SCALE_MIN + ( self::PROFILE_ICON_SCALE_MAX - self::PROFILE_ICON_SCALE_MIN ) * $u;
	}
	private static function icon( string $slug, string $pattern, string $param_seed, float $scale = 1.0, int $top_margin = 0 ): array {
		if ( ! self::is_available() ) {
			throw new \RuntimeException( esc_html__( 'このサーバーでは GD が有効でないため、シンプル画像を生成できません。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$param_seed = self::ensure_seed( $param_seed );
		$size = self::ICON_SIZE;
		$pattern = Image_Catalog::normalize_pattern( $pattern );
		$palette = self::palette( $param_seed );
		$image = self::render_pattern( $size, $size, $pattern, $palette, $param_seed );
		$foreground = self::alloc( $image, (string) $palette['light'] );
		self::draw_icon( $image, $slug, $size, $foreground, $scale, $top_margin );
		ob_start();
		imagepng( $image );
		$data = (string) ob_get_clean();
		imagedestroy( $image );
		return array(
			'data'   => $data,
			'mime'   => 'image/png',
			'width'  => $size,
			'height' => $size,
		);
	}
	private static function render_pattern( int $width, int $height, string $pattern, array $palette, string $param_seed ) {
		$angle = self::rotation_angle( $pattern, $param_seed );
		$scale = self::render_scale( $pattern, $angle );
		$rw    = max( 1, (int) round( $width * $scale ) );
		$rh    = max( 1, (int) round( $height * $scale ) );
		$side   = 0 === $angle ? 0 : (int) ceil( sqrt( (float) ( $rw * $rw + $rh * $rh ) ) ) + 4;
		$draw_w = 0 === $angle ? $rw : $side;
		$draw_h = 0 === $angle ? $rh : $side;
		$canvas = imagecreatetruecolor( $draw_w, $draw_h );
		if ( false === $canvas ) {
			throw new \RuntimeException( esc_html__( 'シンプル画像のキャンバスを作成できませんでした。', GACHIREAI_TEXT_DOMAIN ) );
		}
		if ( function_exists( 'imageantialias' ) ) {
			imageantialias( $canvas, true );
		}
		self::paint_pattern( $canvas, $draw_w, $draw_h, $pattern, $palette, $param_seed );
		if ( 0 === $angle ) {
			$result = $canvas;
		} else {
			$bg      = self::alloc( $canvas, (string) $palette['bg'] );
			$rotated = imagerotate( $canvas, $angle, $bg );
			if ( false === $rotated ) {
				$rotated = $canvas;
			} else {
				imagedestroy( $canvas );
			}
			$result = imagecreatetruecolor( $rw, $rh );
			if ( false === $result ) {
				imagedestroy( $rotated );
				throw new \RuntimeException( esc_html__( 'シンプル画像のキャンバスを作成できませんでした。', GACHIREAI_TEXT_DOMAIN ) );
			}
			if ( function_exists( 'imageantialias' ) ) {
				imageantialias( $result, true );
			}
			$src_x = max( 0, (int) ( ( imagesx( $rotated ) - $rw ) / 2 ) );
			$src_y = max( 0, (int) ( ( imagesy( $rotated ) - $rh ) / 2 ) );
			imagecopy( $result, $rotated, 0, 0, $src_x, $src_y, $rw, $rh );
			imagedestroy( $rotated );
		}
		if ( $rw === $width && $rh === $height ) {
			return $result;
		}
		$out = imagecreatetruecolor( $width, $height );
		if ( false === $out ) {
			imagedestroy( $result );
			throw new \RuntimeException( esc_html__( 'シンプル画像のキャンバスを作成できませんでした。', GACHIREAI_TEXT_DOMAIN ) );
		}
		if ( function_exists( 'imageantialias' ) ) {
			imageantialias( $out, true );
		}
		imagecopyresampled( $out, $result, 0, 0, 0, 0, $width, $height, $rw, $rh );
		imagedestroy( $result );
		return $out;
	}
	private static function rotation_angle( string $pattern, string $seed ): int {
		if ( 'simple-solid' === $pattern ) {
			return 0;
		}
		$angles = array( 0, 30, 45 );
		return $angles[ self::seed_index( $seed . ':rot', 3 ) ];
	}
	private static function render_scale( string $pattern, int $angle ): float {
		if ( 'simple-solid' === $pattern ) {
			return 1.0;
		}
		switch ( $pattern ) {
			case 'simple-bokeh':
			case 'simple-radial':
			case 'simple-aurora':
				return 0.45;
		}
		return 0 !== $angle ? 0.5 : 0.75;
	}
	private static function paint_solid( $image, int $width, int $height, array $palette ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
	}
	private static function paint_gradient( $image, int $width, int $height, array $palette ): void {
		$from = self::rgb( (string) $palette['bg'] );
		$to   = self::rgb( (string) $palette['accent'] );
		for ( $y = 0; $y < $height; $y++ ) {
			$ratio = $height > 1 ? $y / ( $height - 1 ) : 0.0;
			$color = imagecolorallocate(
				$image,
				(int) round( $from[0] + ( $to[0] - $from[0] ) * $ratio ),
				(int) round( $from[1] + ( $to[1] - $from[1] ) * $ratio ),
				(int) round( $from[2] + ( $to[2] - $from[2] ) * $ratio )
			);
			imageline( $image, 0, $y, $width - 1, $y, $color );
		}
	}
	private static function paint_stripes( $image, int $width, int $height, array $palette, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent  = self::alloc( $image, (string) $palette['accent'] );
		$density = (float) ( $params['density'] ?? 1.0 );
		$phase   = (float) ( $params['phase'] ?? 0.0 );
		$stripe  = max( 24, (int) round( $width / 26 * $density ) );
		$period  = $stripe * 2;
		$start   = (int) round( -$height + $phase * $period );
		imagesetthickness( $image, $stripe );
		for ( $x = $start; $x < $width + $height; $x += $period ) {
			imageline( $image, $x, 0, $x + $height, $height, $accent );
		}
		imagesetthickness( $image, 1 );
	}
	private static function paint_geometric( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$colors = array(
			self::alloc( $image, (string) $palette['accent'] ),
			self::alloc( $image, (string) $palette['light'] ),
		);
		$density = (float) ( $params['density'] ?? 1.0 );
		$size_k  = (float) ( $params['size'] ?? 1.0 );
		$cell    = max( 1, (int) round( $height / 6 * $density ) );
		$base    = abs( (int) crc32( $seed ) ) & 0x7fffffff;
		$index   = 0;
		for ( $gy = 0; $gy < $height; $gy += $cell ) {
			for ( $gx = 0; $gx < $width; $gx += $cell ) {
				$hash  = ( $base + $index * 2654435761 ) & 0x7fffffff;
				$size  = (int) round( $cell * ( 0.18 + ( $hash % 55 ) / 100 ) * $size_k );
				$color = $colors[ $hash % 2 ];
				imagefilledellipse(
					$image,
					$gx + (int) ( $cell / 2 ),
					$gy + (int) ( $cell / 2 ),
					$size,
					$size,
					$color
				);
				++$index;
			}
		}
	}
	private static function paint_gradient_horizontal( $image, int $width, int $height, array $palette ): void {
		$from = self::rgb( (string) $palette['bg'] );
		$to   = self::rgb( (string) $palette['accent'] );
		for ( $x = 0; $x < $width; $x++ ) {
			$ratio = $width > 1 ? $x / ( $width - 1 ) : 0.0;
			$color = imagecolorallocate(
				$image,
				(int) round( $from[0] + ( $to[0] - $from[0] ) * $ratio ),
				(int) round( $from[1] + ( $to[1] - $from[1] ) * $ratio ),
				(int) round( $from[2] + ( $to[2] - $from[2] ) * $ratio )
			);
			imageline( $image, $x, 0, $x, $height - 1, $color );
		}
	}
	private static function paint_gradient_diagonal( $image, int $width, int $height, array $palette ): void {
		$from = self::rgb( (string) $palette['bg'] );
		$to   = self::rgb( (string) $palette['accent'] );
		$max  = max( 1, ( $width - 1 ) + ( $height - 1 ) );
		for ( $c = 0; $c <= $max; $c++ ) {
			$ratio = $c / $max;
			$color = imagecolorallocate(
				$image,
				(int) round( $from[0] + ( $to[0] - $from[0] ) * $ratio ),
				(int) round( $from[1] + ( $to[1] - $from[1] ) * $ratio ),
				(int) round( $from[2] + ( $to[2] - $from[2] ) * $ratio )
			);
			$y1 = min( $c, $height - 1 );
			$x1 = $c - $y1;
			$x2 = min( $c, $width - 1 );
			$y2 = $c - $x2;
			imageline( $image, $x1, $y1, $x2, $y2, $color );
		}
	}
	private static function paint_stripes_horizontal( $image, int $width, int $height, array $palette, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent  = self::alloc( $image, (string) $palette['accent'] );
		$density = (float) ( $params['density'] ?? 1.0 );
		$phase   = (float) ( $params['phase'] ?? 0.0 );
		$stripe  = max( 16, (int) round( $height / 13 * $density ) );
		$period  = $stripe * 2;
		$start   = (int) round( $phase * $period ) - $period;
		for ( $y = $start; $y < $height; $y += $period ) {
			imagefilledrectangle( $image, 0, $y, $width - 1, min( $height - 1, $y + $stripe - 1 ), $accent );
		}
	}
	private static function paint_stripes_vertical( $image, int $width, int $height, array $palette, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent  = self::alloc( $image, (string) $palette['accent'] );
		$density = (float) ( $params['density'] ?? 1.0 );
		$phase   = (float) ( $params['phase'] ?? 0.0 );
		$stripe  = max( 16, (int) round( $width / 26 * $density ) );
		$period  = $stripe * 2;
		$start   = (int) round( $phase * $period ) - $period;
		for ( $x = $start; $x < $width; $x += $period ) {
			imagefilledrectangle( $image, $x, 0, min( $width - 1, $x + $stripe - 1 ), $height - 1, $accent );
		}
	}
	private static function paint_geometric_checker( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		$colors = array(
			self::alloc( $image, (string) $palette['bg'] ),
			self::alloc( $image, (string) $palette['accent'] ),
			self::alloc( $image, (string) $palette['light'] ),
		);
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, $colors[0] );
		$shift   = abs( (int) crc32( $seed ) ) % 3;
		$color_a = $colors[ $shift ];
		$color_b = $colors[ ( $shift + 1 ) % 3 ];
		$density = (float) ( $params['density'] ?? 1.0 );
		$phase   = (float) ( $params['phase'] ?? 0.0 );
		$cell    = max( 10, (int) round( $height / 7 * $density ) );
		$origin  = (int) round( $phase * $cell );
		for ( $gy = $origin, $iy = 0; $gy < $height; $gy += $cell, ++$iy ) {
			for ( $gx = $origin, $jx = 0; $gx < $width; $gx += $cell, ++$jx ) {
				$color = ( 0 === ( $iy + $jx ) % 2 ) ? $color_a : $color_b;
				imagefilledrectangle( $image, $gx, $gy, min( $width - 1, $gx + $cell - 1 ), min( $height - 1, $gy + $cell - 1 ), $color );
			}
		}
	}
	private static function paint_geometric_waves( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$colors = array(
			self::alloc( $image, (string) $palette['accent'] ),
			self::alloc( $image, (string) $palette['light'] ),
		);
		$density   = (float) ( $params['density'] ?? 1.0 );
		$thickness = (float) ( $params['thickness'] ?? 1.0 );
		$size_k    = (float) ( $params['size'] ?? 1.0 );
		$bands = max( 2, (int) round( 6 * $density ) );
		$phase = ( abs( (int) crc32( $seed ) ) % 360 ) * M_PI / 180;
		$amp   = $height / ( $bands * 3 ) * $size_k;
		$thick = max( 8, (int) round( $height / 22 * $thickness ) );
		$step  = max( 2, (int) round( $width / 160 ) );
		imagesetthickness( $image, $thick );
		for ( $b = 0; $b < $bands; $b++ ) {
			$color  = $colors[ $b % 2 ];
			$base   = $height * ( $b + 0.5 ) / $bands;
			$prev_x = null;
			$prev_y = null;
			for ( $x = 0; $x <= $width; $x += $step ) {
				$y = (int) round( $base + $amp * sin( ( 2 * M_PI * $x / max( 1, $width ) ) + $phase + $b ) );
				if ( null !== $prev_x ) {
					imageline( $image, $prev_x, $prev_y, $x, $y, $color );
				}
				$prev_x = $x;
				$prev_y = $y;
			}
		}
		imagesetthickness( $image, 1 );
	}
	private static function paint_chevron( $image, int $width, int $height, array $palette, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent    = self::alloc( $image, (string) $palette['accent'] );
		$density   = (float) ( $params['density'] ?? 1.0 );
		$thickness = (float) ( $params['thickness'] ?? 1.0 );
		$band      = max( 20, (int) round( $height / 8 * $density ) );
		$amp       = (int) round( $band / 2 );
		$step      = max( 8, (int) round( $width / 20 ) );
		imagesetthickness( $image, max( 6, (int) round( $height / 28 * $thickness ) ) );
		for ( $by = 0; $by <= $height + $band; $by += $band ) {
			$prev = null;
			for ( $x = 0, $k = 0; $x <= $width; $x += $step, ++$k ) {
				$y = $by + ( 0 === $k % 2 ? 0 : $amp );
				if ( null !== $prev ) {
					imageline( $image, $prev[0], $prev[1], $x, $y, $accent );
				}
				$prev = array( $x, $y );
			}
		}
		imagesetthickness( $image, 1 );
	}
	private static function paint_crosshatch( $image, int $width, int $height, array $palette, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent    = self::alloc( $image, (string) $palette['accent'] );
		$density   = (float) ( $params['density'] ?? 1.0 );
		$thickness = (float) ( $params['thickness'] ?? 1.0 );
		$phase     = (float) ( $params['phase'] ?? 0.0 );
		$gap       = max( 12, (int) round( $width / 40 * $density ) );
		$shift     = (int) round( $phase * $gap );
		imagesetthickness( $image, max( 1, (int) round( $height / 200 * $thickness ) ) );
		for ( $x = -$height + $shift; $x < $width; $x += $gap ) {
			imageline( $image, $x, 0, $x + $height, $height, $accent );
		}
		for ( $x = $shift; $x < $width + $height; $x += $gap ) {
			imageline( $image, $x, 0, $x - $height, $height, $accent );
		}
		imagesetthickness( $image, 1 );
	}
	private static function paint_dots( $image, int $width, int $height, array $palette, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent  = self::alloc( $image, (string) $palette['accent'] );
		$density = (float) ( $params['density'] ?? 1.0 );
		$size_k  = (float) ( $params['size'] ?? 1.0 );
		$phase   = (float) ( $params['phase'] ?? 0.0 );
		$cell    = max( 1, (int) round( $height / 8 * $density ) );
		$size    = max( 2, (int) round( $cell * 0.18 * $size_k ) * 2 );
		$ox      = (int) round( $phase * $cell );
		$oy      = (int) round( $phase * $cell );
		for ( $gy = 0; $gy < $height; $gy += $cell ) {
			for ( $gx = 0; $gx < $width; $gx += $cell ) {
				imagefilledellipse( $image, $gx + (int) ( $cell / 2 ) + $ox, $gy + (int) ( $cell / 2 ) + $oy, $size, $size, $accent );
			}
		}
	}
	private static function paint_dots_staggered( $image, int $width, int $height, array $palette, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent  = self::alloc( $image, (string) $palette['accent'] );
		$density = (float) ( $params['density'] ?? 1.0 );
		$size_k  = (float) ( $params['size'] ?? 1.0 );
		$phase   = (float) ( $params['phase'] ?? 0.0 );
		$cell    = max( 1, (int) round( $height / 8 * $density ) );
		$size    = max( 2, (int) round( $cell * 0.18 * $size_k ) * 2 );
		$ox      = (int) round( $phase * $cell );
		$oy      = (int) round( $phase * $cell );
		$row = 0;
		for ( $gy = 0; $gy < $height; $gy += $cell, ++$row ) {
			$offset = ( 0 === $row % 2 ) ? 0 : (int) ( $cell / 2 );
			for ( $gx = 0; $gx < $width; $gx += $cell ) {
				imagefilledellipse( $image, $gx + (int) ( $cell / 2 ) + $offset + $ox, $gy + (int) ( $cell / 2 ) + $oy, $size, $size, $accent );
			}
		}
	}
	private static function paint_concentric( $image, int $width, int $height, array $palette, array $params = array() ): void {
		$bg     = self::alloc( $image, (string) $palette['bg'] );
		$accent = self::alloc( $image, (string) $palette['accent'] );
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, $bg );
		$density = (float) ( $params['density'] ?? 1.0 );
		$cx   = (int) ( $width / 2 );
		$cy   = (int) ( $height / 2 );
		$step = max( 1, (int) round( $height / 16 * $density ) );
		$max  = (int) round( max( $width, $height ) / 1.5 );
		$i = 0;
		for ( $r = $max; $r > 0; $r -= $step ) {
			imagefilledellipse( $image, $cx, $cy, $r * 2, $r * 2, ( 0 === $i % 2 ) ? $accent : $bg );
			++$i;
		}
	}
	private static function paint_bubbles( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$density = (float) ( $params['density'] ?? 1.0 );
		$size_k  = (float) ( $params['size'] ?? 1.0 );
		$count   = max( 8, (int) round( ( 40 + self::seed_index( $seed, 21 ) ) * $density ) );
		for ( $i = 0; $i < $count; $i++ ) {
			$x      = self::seed_index( $seed . ':x:' . $i, $width );
			$y      = self::seed_index( $seed . ':y:' . $i, $height );
			$radius = (int) round( $height * ( 0.02 + self::seed_index( $seed . ':r:' . $i, 11 ) / 100 ) * $size_k );
			$alpha  = 40 + self::seed_index( $seed . ':a:' . $i, 51 );
			$hex    = ( 0 === self::seed_index( $seed . ':c:' . $i, 2 ) ) ? (string) $palette['accent'] : (string) $palette['light'];
			$rgb    = self::rgb( $hex );
			$color = imagecolorallocatealpha( $image, $rgb[0], $rgb[1], $rgb[2], $alpha );
			imagefilledellipse( $image, $x, $y, $radius * 2, $radius * 2, $color );
		}
	}
	private static function paint_memphis( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$colors = array(
			self::alloc( $image, (string) $palette['accent'] ),
			self::alloc( $image, (string) $palette['light'] ),
			self::alloc( $image, (string) ( $palette['accent2'] ?? $palette['light'] ) ),
		);
		$density = (float) ( $params['density'] ?? 1.0 );
		$size_k  = (float) ( $params['size'] ?? 1.0 );
		$count   = max( 8, (int) round( ( 30 + self::seed_index( $seed, 11 ) ) * $density ) );
		for ( $i = 0; $i < $count; $i++ ) {
			$x     = self::seed_index( $seed . ':mx:' . $i, $width );
			$y     = self::seed_index( $seed . ':my:' . $i, $height );
			$size  = (int) round( $height * ( 0.03 + self::seed_index( $seed . ':ms:' . $i, 8 ) / 100 ) * $size_k );
			$type  = self::seed_index( $seed . ':mt:' . $i, 3 );
			$color = $colors[ self::seed_index( $seed . ':mc:' . $i, 3 ) ];
			if ( 0 === $type ) {
				imagefilledellipse( $image, $x, $y, $size, $size, $color );
			} elseif ( 1 === $type ) {
				imagefilledrectangle( $image, $x, $y, $x + $size, $y + $size, $color );
			} else {
				$angle = self::seed_index( $seed . ':ma:' . $i, 180 );
				$len   = (int) round( $size * 1.6 );
				$rad   = $angle * M_PI / 180;
				imagesetthickness( $image, max( 2, (int) round( $size / 6 ) ) );
				imageline( $image, $x, $y, $x + (int) round( cos( $rad ) * $len ), $y + (int) round( sin( $rad ) * $len ), $color );
				imagesetthickness( $image, 1 );
			}
		}
	}
	private static function filled_polygon( $image, array $points, int $color ): void {
		if ( PHP_VERSION_ID >= 80100 ) {
			imagefilledpolygon( $image, $points, $color );
		} else {
			imagefilledpolygon( $image, $points, (int) ( count( $points ) / 2 ), $color );
		}
	}
	private static function polygon_outline( $image, array $points, int $color ): void {
		if ( PHP_VERSION_ID >= 80100 ) {
			imagepolygon( $image, $points, $color );
		} else {
			imagepolygon( $image, $points, (int) ( count( $points ) / 2 ), $color );
		}
	}
	private static function paint_grid( $image, int $width, int $height, array $palette, array $params = array() ): void {
		$bg     = self::alloc( $image, (string) $palette['bg'] );
		$accent = self::alloc( $image, (string) $palette['accent'] );
		$light  = self::alloc( $image, (string) $palette['light'] );
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, $bg );
		$density   = (float) ( $params['density'] ?? 1.0 );
		$thickness = (float) ( $params['thickness'] ?? 1.0 );
		$thin = max( 1, (int) round( $height / 24 * $density ) );
		imagesetthickness( $image, 1 );
		for ( $x = 0; $x < $width; $x += $thin ) { imageline( $image, $x, 0, $x, $height - 1, $light ); }
		for ( $y = 0; $y < $height; $y += $thin ) { imageline( $image, 0, $y, $width - 1, $y, $light ); }
		$thick = max( 1, (int) round( $height / 6 * $density ) );
		imagesetthickness( $image, max( 2, (int) round( $height / 200 * $thickness ) ) );
		for ( $x = 0; $x < $width; $x += $thick ) { imageline( $image, $x, 0, $x, $height - 1, $accent ); }
		for ( $y = 0; $y < $height; $y += $thick ) { imageline( $image, 0, $y, $width - 1, $y, $accent ); }
		imagesetthickness( $image, 1 );
	}
	private static function paint_gingham( $image, int $width, int $height, array $palette, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$rgb_x  = self::rgb( (string) ( $palette['accent2'] ?? $palette['accent'] ) );
		$band_x = imagecolorallocatealpha( $image, $rgb_x[0], $rgb_x[1], $rgb_x[2], 60 );
		$rgb_y  = self::rgb( (string) $palette['accent'] );
		$band_y = imagecolorallocatealpha( $image, $rgb_y[0], $rgb_y[1], $rgb_y[2], 60 );
		$density = (float) ( $params['density'] ?? 1.0 );
		$phase   = (float) ( $params['phase'] ?? 0.0 );
		$w       = max( 4, (int) round( $height / 12 * $density ) );
		$period  = $w * 2;
		$start   = (int) round( $phase * $period ) - $period;
		for ( $x = $start; $x < $width; $x += $period ) { imagefilledrectangle( $image, $x, 0, $x + $w - 1, $height - 1, $band_x ); }
		for ( $y = $start; $y < $height; $y += $period ) { imagefilledrectangle( $image, 0, $y, $width - 1, $y + $w - 1, $band_y ); }
	}
	private static function paint_triangles( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		$colors = array(
			self::alloc( $image, (string) $palette['bg'] ),
			self::alloc( $image, (string) $palette['accent'] ),
			self::alloc( $image, (string) $palette['light'] ),
		);
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, $colors[0] );
		$density = (float) ( $params['density'] ?? 1.0 );
		$cell = max( 2, (int) round( $height / 8 * $density ) );
		$idx  = 0;
		for ( $gy = 0; $gy < $height; $gy += $cell ) {
			for ( $gx = 0; $gx < $width; $gx += $cell ) {
				$x2 = min( $width - 1, $gx + $cell );
				$y2 = min( $height - 1, $gy + $cell );
				$c1 = $colors[ self::seed_index( $seed . ':t1:' . $idx, 3 ) ];
				$c2 = $colors[ self::seed_index( $seed . ':t2:' . $idx, 3 ) ];
				self::filled_polygon( $image, array( $gx, $gy, $x2, $gy, $gx, $y2 ), $c1 );
				self::filled_polygon( $image, array( $x2, $gy, $x2, $y2, $gx, $y2 ), $c2 );
				++$idx;
			}
		}
	}
	private static function paint_honeycomb( $image, int $width, int $height, array $palette, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent    = self::alloc( $image, (string) $palette['accent'] );
		$density   = (float) ( $params['density'] ?? 1.0 );
		$thickness = (float) ( $params['thickness'] ?? 1.0 );
		$r         = max( 4, (int) round( $height / 18 * $density ) );
		$dx        = max( 1, (int) round( $r * sqrt( 3.0 ) ) );
		$dy        = max( 1, (int) round( $r * 1.5 ) );
		imagesetthickness( $image, max( 1, (int) round( $height / 300 * $thickness ) ) );
		$row = 0;
		for ( $cy = -$r; $cy < $height + $r; $cy += $dy, ++$row ) {
			$offset = ( 0 === $row % 2 ) ? 0 : (int) ( $dx / 2 );
			for ( $cx = -$dx; $cx < $width + $dx; $cx += $dx ) {
				$points = array();
				for ( $k = 0; $k < 6; $k++ ) {
					$angle    = ( M_PI / 180 ) * ( 60 * $k + 30 );
					$points[] = (int) round( $cx + $offset + $r * cos( $angle ) );
					$points[] = (int) round( $cy + $r * sin( $angle ) );
				}
				self::polygon_outline( $image, $points, $accent );
			}
		}
		imagesetthickness( $image, 1 );
	}
	private static function paint_radial( $image, int $width, int $height, array $palette, array $params = array() ): void {
		$from = self::rgb( (string) $palette['accent'] );
		$to   = self::rgb( (string) $palette['bg'] );
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$density = (float) ( $params['density'] ?? 1.0 );
		$cx   = (int) ( $width / 2 );
		$cy   = (int) ( $height / 2 );
		$max  = (int) round( sqrt( $width * $width + $height * $height ) / 2 );
		$step = max( 1, (int) round( $height / 80 * $density ) );
		for ( $r = $max; $r > 0; $r -= $step ) {
			$ratio = $r / $max;
			$color = imagecolorallocate(
				$image,
				(int) round( $from[0] + ( $to[0] - $from[0] ) * $ratio ),
				(int) round( $from[1] + ( $to[1] - $from[1] ) * $ratio ),
				(int) round( $from[2] + ( $to[2] - $from[2] ) * $ratio )
			);
			imagefilledellipse( $image, $cx, $cy, $r * 2, $r * 2, $color );
		}
	}
	private static function paint_bokeh( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$density = (float) ( $params['density'] ?? 1.0 );
		$size_k  = (float) ( $params['size'] ?? 1.0 );
		$count   = max( 6, (int) round( ( 15 + self::seed_index( $seed, 11 ) ) * $density ) );
		$hexes = array(
			(string) $palette['accent'],
			(string) $palette['light'],
			(string) ( $palette['accent2'] ?? $palette['light'] ),
		);
		for ( $i = 0; $i < $count; $i++ ) {
			$x      = self::seed_index( $seed . ':bx:' . $i, $width );
			$y      = self::seed_index( $seed . ':by:' . $i, $height );
			$radius = (int) round( $height * ( 0.08 + self::seed_index( $seed . ':br:' . $i, 18 ) / 100 ) * $size_k );
			$alpha  = 70 + self::seed_index( $seed . ':ba:' . $i, 41 );
			$hex    = $hexes[ self::seed_index( $seed . ':bc:' . $i, 3 ) ];
			$rgb    = self::rgb( $hex );
			$color = imagecolorallocatealpha( $image, $rgb[0], $rgb[1], $rgb[2], $alpha );
			imagefilledellipse( $image, $x, $y, $radius * 2, $radius * 2, $color );
		}
		if ( function_exists( 'imagefilter' ) ) {
			@imagefilter( $image, IMG_FILTER_GAUSSIAN_BLUR );
			@imagefilter( $image, IMG_FILTER_GAUSSIAN_BLUR );
		}
	}
	private static function paint_aurora( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		$from = self::rgb( (string) $palette['bg'] );
		$to   = array(
			(int) round( $from[0] * 0.35 ),
			(int) round( $from[1] * 0.35 ),
			(int) round( $from[2] * 0.35 ),
		);
		for ( $y = 0; $y < $height; $y++ ) {
			$ratio = $height > 1 ? $y / ( $height - 1 ) : 0.0;
			$color = imagecolorallocate(
				$image,
				(int) round( $from[0] + ( $to[0] - $from[0] ) * $ratio ),
				(int) round( $from[1] + ( $to[1] - $from[1] ) * $ratio ),
				(int) round( $from[2] + ( $to[2] - $from[2] ) * $ratio )
			);
			imageline( $image, 0, $y, $width - 1, $y, $color );
		}
		$density = (float) ( $params['density'] ?? 1.0 );
		$size_k  = (float) ( $params['size'] ?? 1.0 );
		$count   = max( 2, (int) round( ( 3 + self::seed_index( $seed, 3 ) ) * $density ) );
		$hexes = array(
			(string) $palette['accent'],
			(string) $palette['light'],
			(string) ( $palette['accent2'] ?? $palette['light'] ),
		);
		for ( $i = 0; $i < $count; $i++ ) {
			$x     = self::seed_index( $seed . ':ax:' . $i, $width );
			$y     = (int) round( $height * ( 0.2 + self::seed_index( $seed . ':ay:' . $i, 60 ) / 100 ) );
			$rw    = (int) round( $width * ( 0.2 + self::seed_index( $seed . ':aw:' . $i, 30 ) / 100 ) * $size_k );
			$rh    = (int) round( $height * ( 0.1 + self::seed_index( $seed . ':ah:' . $i, 20 ) / 100 ) * $size_k );
			$alpha = 80 + self::seed_index( $seed . ':aa:' . $i, 31 );
			$hex   = $hexes[ self::seed_index( $seed . ':ac:' . $i, 3 ) ];
			$rgb   = self::rgb( $hex );
			$color = imagecolorallocatealpha( $image, $rgb[0], $rgb[1], $rgb[2], $alpha );
			imagefilledellipse( $image, $x, $y, $rw * 2, $rh * 2, $color );
		}
		if ( function_exists( 'imagefilter' ) ) {
			@imagefilter( $image, IMG_FILTER_GAUSSIAN_BLUR );
		}
	}
	private static function paint_washi( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		$bg    = self::rgb( (string) $palette['bg'] );
		$light = array(
			(int) round( $bg[0] + ( 255 - $bg[0] ) * 0.45 ),
			(int) round( $bg[1] + ( 255 - $bg[1] ) * 0.45 ),
			(int) round( $bg[2] + ( 255 - $bg[2] ) * 0.45 ),
		);
		$base = imagecolorallocate( $image, $light[0], $light[1], $light[2] );
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, $base );
		$ar    = self::rgb( (string) $palette['accent'] );
		$noise = imagecolorallocatealpha( $image, $ar[0], $ar[1], $ar[2], 110 );
		for ( $i = 0; $i < 4000; $i++ ) {
			imagesetpixel( $image, self::seed_index( $seed . ':n:' . $i, $width ), self::seed_index( $seed . ':m:' . $i, $height ), $noise );
		}
		$fiber = imagecolorallocatealpha( $image, (int) ( $ar[0] * 0.6 ), (int) ( $ar[1] * 0.6 ), (int) ( $ar[2] * 0.6 ), 100 );
		$density = (float) ( $params['density'] ?? 1.0 );
		$size_k  = (float) ( $params['size'] ?? 1.0 );
		$count   = max( 20, (int) round( ( 200 + self::seed_index( $seed, 201 ) ) * $density ) );
		for ( $i = 0; $i < $count; $i++ ) {
			$x     = self::seed_index( $seed . ':fx:' . $i, $width );
			$y     = self::seed_index( $seed . ':fy:' . $i, $height );
			$len   = (int) round( ( 10 + self::seed_index( $seed . ':fl:' . $i, 40 ) ) * $size_k );
			$angle = self::seed_index( $seed . ':fa:' . $i, 360 );
			$rad   = $angle * M_PI / 180;
			imageline( $image, $x, $y, $x + (int) round( cos( $rad ) * $len ), $y + (int) round( sin( $rad ) * $len ), $fiber );
		}
	}
	private static function paint_noise( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		if ( ! function_exists( 'imagesettile' ) ) {
			return;
		}
		$size = 256;
		$tile = imagecreatetruecolor( $size, $size );
		if ( false === $tile ) {
			return;
		}
		imagefilledrectangle( $tile, 0, 0, $size - 1, $size - 1, self::alloc( $tile, (string) $palette['bg'] ) );
		$ar   = self::rgb( (string) $palette['accent'] );
		$dark = imagecolorallocate( $tile, (int) ( $ar[0] * 0.3 ), (int) ( $ar[1] * 0.3 ), (int) ( $ar[2] * 0.3 ) );
		$density   = (float) ( $params['density'] ?? 1.0 );
		$threshold = max( 1, (int) round( 30 * $density ) );
		for ( $y = 0; $y < $size; $y++ ) {
			for ( $x = 0; $x < $size; $x++ ) {
				if ( self::seed_index( $seed . ':np:' . $x . ':' . $y, 100 ) < $threshold ) {
					imagesetpixel( $tile, $x, $y, $dark );
				}
			}
		}
		imagesettile( $image, $tile );
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, IMG_COLOR_TILED );
		imagedestroy( $tile );
	}
	private static function paint_speedlines( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent = self::alloc( $image, (string) $palette['accent'] );
		$cx     = (int) ( $width / 2 );
		$cy     = (int) ( $height / 2 );
		$max    = (int) round( sqrt( $width * $width + $height * $height ) );
		$density   = (float) ( $params['density'] ?? 1.0 );
		$thickness = (float) ( $params['thickness'] ?? 1.0 );
		$count  = max( 8, (int) round( ( 30 + self::seed_index( $seed, 21 ) ) * $density ) );
		$outer  = max( 2, (int) round( $height * 0.05 * $thickness ) );
		$half   = $max > 0 ? ( $outer / 2 ) / $max : 0.01;
		for ( $i = 0; $i < $count; $i++ ) {
			$angle = ( 360.0 * $i / $count ) + self::seed_index( $seed . ':sa:' . $i, 5 ) * 0.5;
			$rad   = $angle * M_PI / 180;
			$x1 = $cx + (int) round( cos( $rad - $half ) * $max );
			$y1 = $cy + (int) round( sin( $rad - $half ) * $max );
			$x2 = $cx + (int) round( cos( $rad + $half ) * $max );
			$y2 = $cy + (int) round( sin( $rad + $half ) * $max );
			self::filled_polygon( $image, array( $cx, $cy, $x1, $y1, $x2, $y2 ), $accent );
		}
	}
	private static function paint_sunburst( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, self::alloc( $image, (string) $palette['bg'] ) );
		$accent   = self::alloc( $image, (string) $palette['accent'] );
		$cx       = (int) ( $width / 2 );
		$cy       = (int) ( $height / 2 );
		$d        = (int) round( sqrt( $width * $width + $height * $height ) ) * 2;
		$density  = (float) ( $params['density'] ?? 1.0 );
		$segments = max( 4, (int) round( ( 12 + self::seed_index( $seed, 13 ) ) * $density ) );
		$start    = self::seed_index( $seed . ':ss', 360 );
		$step     = 360.0 / $segments;
		for ( $i = 0; $i < $segments; $i++ ) {
			if ( 0 !== $i % 2 ) {
				continue;
			}
			imagefilledarc(
				$image,
				$cx,
				$cy,
				$d,
				$d,
				(int) round( $start + $step * $i ),
				(int) round( $start + $step * ( $i + 1 ) ),
				$accent,
				IMG_ARC_PIE
			);
		}
	}
	private static function paint_pixel( $image, int $width, int $height, array $palette, string $seed, array $params = array() ): void {
		$colors = array(
			self::alloc( $image, (string) $palette['bg'] ),
			self::alloc( $image, (string) $palette['accent'] ),
			self::alloc( $image, (string) $palette['light'] ),
		);
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, $colors[0] );
		$density = (float) ( $params['density'] ?? 1.0 );
		$phase   = (float) ( $params['phase'] ?? 0.0 );
		$cell    = max( 2, (int) round( $height / 24 * $density ) );
		$origin  = (int) round( $phase * $cell );
		$idx     = 0;
		for ( $gy = $origin; $gy < $height; $gy += $cell ) {
			for ( $gx = $origin; $gx < $width; $gx += $cell ) {
				$color = $colors[ self::seed_index( $seed . ':p:' . $idx, 3 ) ];
				imagefilledrectangle( $image, $gx, $gy, min( $width - 1, $gx + $cell - 1 ), min( $height - 1, $gy + $cell - 1 ), $color );
				++$idx;
			}
		}
	}
	private static function draw_icon( $image, string $slug, int $size, int $color, float $scale = 1.0, int $top_margin = 0 ): void {
		$font     = Tabler_Icons::font_path();
		$code     = Tabler_Icons::codepoint( $slug );
		$fallback = static function () use ( $image, $size, $color, $scale ): void {
			$diameter = (int) max( 1, round( $size * 0.5 * $scale ) );
			imagefilledellipse( $image, (int) ( $size / 2 ), (int) ( $size / 2 ), $diameter, $diameter, $color );
		};
		if ( null === $code || '' === $font || ! function_exists( 'imagettftext' ) || ! function_exists( 'imagettfbbox' ) ) {
			$fallback();
			return;
		}
		$char      = self::codepoint_to_utf8( (int) $code );
		$font_size = (int) max( 1, round( $size * 0.58 * $scale ) );
		$box       = @imagettfbbox( $font_size, 0, $font, $char );
		if ( ! is_array( $box ) ) {
			$fallback();
			return;
		}
		$glyph_h = (float) ( $box[1] - $box[7] );
		$x = (int) round( ( $size - ( $box[0] + $box[2] ) ) / 2 );
		$centered_top = ( $size - $glyph_h ) / 2;
		$top          = max( (float) $top_margin, $centered_top );
		$y            = (int) round( $top - $box[7] );
		@imagettftext( $image, $font_size, 0, $x, $y, $color, $font, $char );
	}
	private static function seed_index( string $seed, int $count ): int {
		if ( $count <= 0 ) {
			return 0;
		}
		return abs( (int) crc32( $seed ) ) % $count;
	}
	private static function seed_range( string $seed, float $min, float $max ): float {
		$u = self::seed_index( $seed, 10000 ) / 10000;
		return $min + ( $max - $min ) * $u;
	}
	private static function resolve_params( string $pattern, string $seed ): array {
		$defs   = self::VARIATION[ $pattern ] ?? array();
		$params = array();
		foreach ( $defs as $axis => $range ) {
			$params[ $axis ] = self::seed_range( $seed . ':' . $axis, (float) $range['min'], (float) $range['max'] );
		}
		return $params;
	}
	private static function ensure_seed( string $seed ): string {
		return '' !== $seed ? $seed : (string) wp_rand( 1, 4294967295 );
	}
	private static function palette( string $seed ): array {
		$h = self::seed_index( $seed . ':h', 360 );      
		$s = 45 + self::seed_index( $seed . ':s', 26 );  
		$l = 22 + self::seed_index( $seed . ':l', 17 );  
		$bg = self::hsl( $h, $s, $l );
		for ( $i = 0; $i < 8 && self::luminance( $bg ) > 0.18; $i++ ) {
			$l  = max( 6, $l - 2 );
			$bg = self::hsl( $h, $s, $l );
		}
		if ( 0 === self::seed_index( $seed . ':am', 2 ) ) {
			$ah = ( $h + 12 + self::seed_index( $seed . ':ah', 19 ) ) % 360; 
			$al = $l + 8 + self::seed_index( $seed . ':al', 8 );             
		} else {
			$ah = ( $h + 150 + self::seed_index( $seed . ':ah', 31 ) ) % 360; 
			$al = $l + 10 + self::seed_index( $seed . ':al', 8 );
		}
		$accent = self::hsl( $ah, min( 90, $s + 10 ), min( 92, max( 40, $al ) ) );
		$light = self::hsl(
			$h,
			55 + self::seed_index( $seed . ':ls', 26 ), 
			88 + self::seed_index( $seed . ':ll', 7 )   
		);
		$accent2 = self::hsl(
			( $h + 150 + self::seed_index( $seed . ':a2h', 61 ) ) % 360,
			min( 90, $s + 5 ),
			min( 92, max( 42, $l + 14 ) )
		);
		$accent3 = self::hsl(
			( $h + 60 + self::seed_index( $seed . ':a3h', 61 ) ) % 360,
			min( 90, $s ),
			min( 92, max( 40, $l + 20 ) )
		);
		return array(
			'bg'      => $bg,
			'accent'  => $accent,
			'light'   => $light,
			'accent2' => $accent2,
			'accent3' => $accent3,
		);
	}
	private static function hsl( int $h, int $s, int $l ): string {
		$h = ( ( $h % 360 ) + 360 ) % 360;
		$s = max( 0, min( 100, $s ) ) / 100;
		$l = max( 0, min( 100, $l ) ) / 100;
		$c = ( 1 - abs( 2 * $l - 1 ) ) * $s;
		$x = $c * ( 1 - abs( fmod( $h / 60, 2 ) - 1 ) );
		$m = $l - $c / 2;
		if ( $h < 60 ) {
			$r = $c;
			$g = $x;
			$b = 0.0;
		} elseif ( $h < 120 ) {
			$r = $x;
			$g = $c;
			$b = 0.0;
		} elseif ( $h < 180 ) {
			$r = 0.0;
			$g = $c;
			$b = $x;
		} elseif ( $h < 240 ) {
			$r = 0.0;
			$g = $x;
			$b = $c;
		} elseif ( $h < 300 ) {
			$r = $x;
			$g = 0.0;
			$b = $c;
		} else {
			$r = $c;
			$g = 0.0;
			$b = $x;
		}
		$to = static function ( float $v ) use ( $m ): int {
			return (int) max( 0, min( 255, (int) round( ( $v + $m ) * 255 ) ) );
		};
		return sprintf( '#%02x%02x%02x', $to( (float) $r ), $to( (float) $g ), $to( (float) $b ) );
	}
	private static function luminance( string $hex ): float {
		$lin = static function ( int $v ): float {
			$c = $v / 255;
			return $c <= 0.03928 ? $c / 12.92 : ( ( $c + 0.055 ) / 1.055 ) ** 2.4;
		};
		$rgb = self::rgb( $hex );
		return 0.2126 * $lin( $rgb[0] ) + 0.7152 * $lin( $rgb[1] ) + 0.0722 * $lin( $rgb[2] );
	}
	private static function rgb( string $hex ): array {
		$hex = ltrim( $hex, '#' );
		return array(
			(int) hexdec( substr( $hex, 0, 2 ) ),
			(int) hexdec( substr( $hex, 2, 2 ) ),
			(int) hexdec( substr( $hex, 4, 2 ) ),
		);
	}
	private static function alloc( $image, string $hex ): int {
		$rgb = self::rgb( $hex );
		return (int) imagecolorallocate( $image, $rgb[0], $rgb[1], $rgb[2] );
	}
	private static function codepoint_to_utf8( int $code ): string {
		if ( function_exists( 'mb_chr' ) ) {
			$char = mb_chr( $code, 'UTF-8' );
			if ( false !== $char ) {
				return $char;
			}
		}
		return (string) html_entity_decode( '&#x' . dechex( $code ) . ';', ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	}
}
