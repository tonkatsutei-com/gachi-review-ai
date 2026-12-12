<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Time_Limit {
	private static array $stack = array();
	public static function begin( int $seconds ): void {
		if ( $seconds <= 0 ) {
			self::$stack[] = null;
			return;
		}
		$current = self::current_limit();
		if ( ! function_exists( 'set_time_limit' ) || $current <= 0 || $current >= $seconds ) {
			self::$stack[] = null;
			return;
		}
		// phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, Squiz.PHP.DiscouragedFunctions.Discouraged -- 無効化環境の警告を抑止し、長い生成処理の経路だけ一時的に延ばす（end() で戻す）。
		@set_time_limit( $seconds );
		self::$stack[] = $current;
	}
	public static function end(): void {
		if ( array() === self::$stack ) {
			return;
		}
		$previous = array_pop( self::$stack );
		if ( null === $previous || ! function_exists( 'set_time_limit' ) ) {
			return;
		}
		// phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, Squiz.PHP.DiscouragedFunctions.Discouraged -- 無効化環境の警告を抑止し、長い生成処理の経路だけ一時的に延ばす（end() で戻す）。
		@set_time_limit( $previous );
	}
	public static function run( int $seconds, callable $callback ) {
		self::begin( $seconds );
		try {
			return $callback();
		} finally {
			self::end();
		}
	}
	private static function current_limit(): int {
		$value = ini_get( 'max_execution_time' );
		return is_numeric( $value ) ? (int) $value : 0;
	}
}
