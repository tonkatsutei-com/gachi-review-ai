<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Policy;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Features {
	private static ?object $provider = null;
	private static ?Free_Capabilities $free = null;
	public static function set_provider( ?object $provider ): void {
		self::$provider = $provider;
	}
	public static function capabilities(): object {
		if ( null !== self::$provider ) {
			return self::$provider;
		}
		if ( null === self::$free ) {
			self::$free = new Free_Capabilities();
		}
		return self::$free;
	}
}
