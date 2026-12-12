<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;
use Tonkatsutei\Gachi_Review_AI\Settings;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Api_Extra_Clients {
	private static ?string $class = null;
	public static function register( string $class ): void {
		self::$class = $class;
	}
	public static function is_available(): bool {
		return null !== self::$class;
	}
	private static function call( string $method, array $args, $default ) {
		$class = self::$class;
		if ( null !== $class && method_exists( $class, $method ) ) {
			return $class::$method( ...$args );
		}
		return $default;
	}
	public static function definitions( string $key ): array {
		$definitions = self::call( 'definitions', array( $key ), array() );
		return is_array( $definitions ) ? $definitions : array();
	}
	public static function field_keys( string $key ): array {
		$keys = self::call( 'field_keys', array( $key ), array() );
		return is_array( $keys ) ? $keys : array();
	}
	public static function secret_keys( string $key ): array {
		$keys = self::call( 'secret_keys', array( $key ), array() );
		return is_array( $keys ) ? $keys : array();
	}
	public static function stored_values( string $key, Settings $store ): ?array {
		$values = self::call( 'stored_values', array( $key, $store ), null );
		return is_array( $values ) ? $values : null;
	}
	public static function save( string $key, Api_Affiliate $host ): ?array {
		$result = self::call( 'save', array( $key, $host ), null );
		return is_array( $result ) ? $result : null;
	}
	public static function test( string $key, array $values ): ?array {
		$result = self::call( 'test', array( $key, $values ), null );
		return is_array( $result ) ? $result : null;
	}
	public static function title( string $key ): string {
		$title = self::call( 'title', array( $key ), '' );
		return is_string( $title ) ? $title : '';
	}
	public static function description( string $key ): string {
		$description = self::call( 'description', array( $key ), '' );
		return is_string( $description ) ? $description : '';
	}
	public static function is_disabled( string $key ): bool {
		return (bool) self::call( 'is_disabled', array( $key ), false );
	}
	public static function section_note( string $key ): string {
		$note = self::call( 'section_note', array( $key ), '' );
		return is_string( $note ) ? $note : '';
	}
}
