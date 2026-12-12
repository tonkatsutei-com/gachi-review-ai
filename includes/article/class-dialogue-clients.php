<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Article;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Dialogue_Clients {
	private static array $classes = array();
	private static array $instances = array();
	public static function register( string $role, string $class ): void {
		self::$classes[ $role ] = $class;
	}
	public static function has( string $role ): bool {
		return isset( self::$classes[ $role ] );
	}
	public static function instance( string $role ): ?object {
		$class = self::$classes[ $role ] ?? null;
		if ( null === $class || ! class_exists( $class ) ) {
			return null;
		}
		if ( ! isset( self::$instances[ $role ] ) ) {
			self::$instances[ $role ] = new $class();
		}
		return self::$instances[ $role ];
	}
	public static function character(): ?object {
		return self::instance( 'character' );
	}
}
