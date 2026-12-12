<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Common_Extra_Clients {
	private static array $classes = array();
	public static function register( string $class ): void {
		self::$classes[] = $class;
	}
	public static function sections(): array {
		$sections = array();
		foreach ( self::$classes as $class ) {
			if ( ! method_exists( $class, 'sections' ) ) {
				continue;
			}
			foreach ( (array) $class::sections() as $section ) {
				if ( is_array( $section ) ) {
					$sections[] = $section;
				}
			}
		}
		return $sections;
	}
	public static function save( string $section ): ?array {
		foreach ( self::$classes as $class ) {
			if ( ! method_exists( $class, 'save' ) ) {
				continue;
			}
			$result = $class::save( $section );
			if ( is_array( $result ) ) {
				return array(
					'type' => (string) ( $result['type'] ?? 'saved' ),
					'note' => (string) ( $result['note'] ?? '' ),
				);
			}
		}
		return null;
	}
}
