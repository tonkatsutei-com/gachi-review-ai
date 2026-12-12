<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Article;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Publish_Clients {
	private const ROLE_PUBLISHER = 'publisher';
	private static array $classes = array();
	public static function register( string $role, string $class ): void {
		self::$classes[ $role ] = $class;
	}
	public static function is_available(): bool {
		return isset( self::$classes[ self::ROLE_PUBLISHER ] );
	}
	public static function publish( int $post_id ): void {
		$class = self::$classes[ self::ROLE_PUBLISHER ] ?? null;
		if ( null !== $class && method_exists( $class, 'publish' ) ) {
			$class::publish( $post_id );
		}
	}
}
