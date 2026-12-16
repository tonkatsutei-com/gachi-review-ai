<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Scraping;
use Tonkatsutei\Gachi_Review_AI\Settings;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Overrides {
	public static function uses_common( string $service ): bool {
		if ( ! is_multisite() ) {
			return false;
		}
		return ! in_array( $service, self::list(), true );
	}
	public static function set_override( string $service, bool $override ): void {
		$services = (array) apply_filters( 'gachireai_scraping_service_ids', array() );
		if ( ! in_array( $service, $services, true ) ) {
			return;
		}
		$list = self::list();
		if ( $override ) {
			$list[] = $service;
			$list   = array_values( array_unique( $list ) );
		} else {
			$list = array_values( array_diff( $list, array( $service ) ) );
		}
		( new Settings() )->set( 'scraping_overrides', $list );
	}
	private static function list(): array {
		$raw = ( new Settings() )->get( 'scraping_overrides', array() );
		if ( ! is_array( $raw ) ) {
			return array();
		}
		$list     = array();
		$services = (array) apply_filters( 'gachireai_scraping_service_ids', array() );
		foreach ( $raw as $service ) {
			if ( is_scalar( $service ) && in_array( (string) $service, $services, true ) ) {
				$list[] = (string) $service;
			}
		}
		return array_values( array_unique( $list ) );
	}
}