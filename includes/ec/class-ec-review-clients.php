<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Ec;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Ec_Review_Clients {
	public const SOURCE = 'ec';
	private static ?string $class = null;
	public static function register( string $class ): void {
		self::$class = $class;
	}
	public static function is_registered(): bool {
		return null !== self::$class;
	}
	public static function is_available(): bool {
		$class = self::$class;
		if ( null === $class || ! method_exists( $class, 'is_available' ) ) {
			return false;
		}
		return (bool) $class::is_available();
	}
	public static function instance(): ?object {
		$class = self::$class;
		return null !== $class ? new $class() : null;
	}
	public static function stored_product_name( string $product_name ): string {
		$class = self::$class;
		if ( null !== $class && method_exists( $class, 'stored_product_name' ) ) {
			return (string) $class::stored_product_name( $product_name );
		}
		return '';
	}
}
