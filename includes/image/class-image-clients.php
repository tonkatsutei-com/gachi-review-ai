<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Image;
use Tonkatsutei\Gachi_Review_AI\Settings;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Image_Clients {
	public const ROLE_CATALOG = 'catalog';
	public const ROLE_RENDERER = 'renderer';
	public const ROLE_MANAGER = 'manager';
	private static array $classes = array();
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
	public static function catalog( string $method, array $args = array(), $default = null ) {
		return self::call( self::ROLE_CATALOG, $method, $args, $default );
	}
	public static function renderer( string $method, array $args = array(), $default = null ) {
		return self::call( self::ROLE_RENDERER, $method, $args, $default );
	}
	public static function manager_available( array $image, Settings $settings ): bool {
		return (bool) self::call( self::ROLE_MANAGER, 'is_available', array( $image, $settings ), false );
	}
	public static function manager_provider( array $image, string $api_key ): ?object {
		return self::call( self::ROLE_MANAGER, 'provider', array( $image, $api_key ), null );
	}
	public static function manager_provider_for( array $image, string $api_key ): ?object {
		return self::call( self::ROLE_MANAGER, 'provider_for', array( $image, $api_key ), null );
	}
	public static function manager_generate( ?object $provider, string $prompt, array $opts = array() ): array {
		if ( null === $provider ) {
			throw new \RuntimeException( esc_html__( 'この画像生成は利用できません。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$result = self::call( self::ROLE_MANAGER, 'generate', array( $provider, $prompt, $opts ), null );
		if ( ! is_array( $result ) ) {
			throw new \RuntimeException( esc_html__( 'この画像生成は利用できません。', GACHIREAI_TEXT_DOMAIN ) );
		}
		return $result;
	}
	public static function manager_test( ?object $provider ): array {
		if ( null === $provider ) {
			return array(
				'type'    => 'error',
				'message' => __( 'この画像生成は利用できません。', GACHIREAI_TEXT_DOMAIN ),
			);
		}
		$result = self::call( self::ROLE_MANAGER, 'test', array( $provider ), null );
		return is_array( $result ) ? $result : array(
			'type'    => 'error',
			'message' => __( 'この画像生成は利用できません。', GACHIREAI_TEXT_DOMAIN ),
		);
	}
}
