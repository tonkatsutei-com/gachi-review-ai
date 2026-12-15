<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Affiliate;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\Icons;
use Tonkatsutei\Gachi_Review_AI\Settings;
final class Providers {
	public const STATUS_SEARCH_ONLY = 'search_only';
	public static function icon( string $slug ): string {
		return Icons::ec( $slug );
	}
	public static function search_providers( Settings $settings ): array {
		$definitions = array();
		foreach ( Ec_Definition::client_classes() as $slug => $class ) {
			$definitions[ (string) $slug ] = array(
				'label' => Product_Selector::ec_label( (string) $slug ),
				'class' => (string) $class,
			);
		}
		$enabled   = Card_Settings::enabled_ecs( $settings );
		$providers = array();
		foreach ( $definitions as $slug => $definition ) {
			if ( ! in_array( (string) $slug, $enabled, true ) ) {
				continue;
			}
			$providers[] = array(
				'provider' => (string) $slug,
				'label'    => (string) $definition['label'],
				'class'    => (string) $definition['class'],
				'settings' => (array) $settings->get( (string) $slug, array() ),
				'icon'     => self::icon( (string) $slug ),
			);
		}
		return $providers;
	}
	public static function valid( Settings $settings ): array {
		$providers = array();
		$affiliate_keys = array(
			Product_Selector::EC_RAKUTEN => 'affiliate_id',
			Product_Selector::EC_YAHOO   => 'affiliate_code',
			Product_Selector::EC_AMAZON  => 'partner_tag',
		);
		foreach ( Ec_Definition::client_classes() as $slug => $class ) {
			$slug = (string) $slug;
			if ( ! isset( $affiliate_keys[ $slug ] ) ) {
				continue;
			}
			$ec_settings = (array) $settings->get( $slug, array() );
			if ( '' === trim( (string) ( $ec_settings[ $affiliate_keys[ $slug ] ] ?? '' ) ) ) {
				continue;
			}
			$providers[] = array(
				'provider' => $slug,
				'label'    => Product_Selector::ec_label( $slug ),
				'class'    => (string) $class,
				'settings' => $ec_settings,
				'icon'     => self::icon( $slug ),
			);
		}
		return $providers;
	}
	public static function enabled( Settings $settings ): array {
		$enabled = Card_Settings::enabled_ecs( $settings );
		return array_values(
			array_filter(
				self::valid( $settings ),
				static function ( array $provider ) use ( $enabled ): bool {
					return in_array( (string) ( $provider['provider'] ?? '' ), $enabled, true );
				}
			)
		);
	}
	public static function render_info( Settings $settings ): array {
		return self::render_info_from( self::valid( $settings ) );
	}
	public static function render_info_from( array $providers ): array {
		$info = array();
		foreach ( $providers as $provider ) {
			$info[ (string) $provider['provider'] ] = array(
				'label' => (string) $provider['label'],
				'icon'  => (string) ( $provider['icon'] ?? '' ),
			);
		}
		return $info;
	}
}
