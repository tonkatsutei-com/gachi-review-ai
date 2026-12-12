<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Ec;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Amazon_Category_Clients {
	public const LEVEL_MAX = 3;
	private static ?string $class = null;
	public static function register( string $class ): void {
		self::$class = $class;
	}
	public static function is_available(): bool {
		return null !== self::$class;
	}
	public static function instance(): ?object {
		$class = self::$class;
		return null !== $class ? new $class() : null;
	}
}
