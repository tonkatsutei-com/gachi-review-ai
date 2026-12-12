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
		$definitions = array(
			Product_Selector::EC_RAKUTEN => array( 'label' => __( '楽天市場', GACHIREAI_TEXT_DOMAIN ), 'class' => Rakuten_Client::class ),
		);
		foreach ( array(
			Product_Selector::EC_YAHOO  => __( 'Yahoo!ショッピング', GACHIREAI_TEXT_DOMAIN ),
			Product_Selector::EC_AMAZON => __( 'Amazon', GACHIREAI_TEXT_DOMAIN ),
		) as $ec => $label ) {
			$class = Ec_Clients::class_for( (string) $ec );
			if ( null !== $class ) {
				$definitions[ (string) $ec ] = array( 'label' => $label, 'class' => $class );
			}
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
		$rakuten = (array) $settings->get( Product_Selector::EC_RAKUTEN, array() );
		if ( '' !== trim( (string) ( $rakuten['affiliate_id'] ?? '' ) ) ) {
			$providers[] = array(
				'provider' => Product_Selector::EC_RAKUTEN,
				'label'    => __( '楽天市場', GACHIREAI_TEXT_DOMAIN ),
				'class'    => Rakuten_Client::class,
				'settings' => $rakuten,
				'icon'     => self::icon( Product_Selector::EC_RAKUTEN ),
			);
		}
		$yahoo_class = Ec_Clients::class_for( Product_Selector::EC_YAHOO );
		$yahoo       = (array) $settings->get( Product_Selector::EC_YAHOO, array() );
		if ( null !== $yahoo_class && '' !== trim( (string) ( $yahoo['affiliate_code'] ?? '' ) ) ) {
			$providers[] = array(
				'provider' => Product_Selector::EC_YAHOO,
				'label'    => __( 'Yahoo!ショッピング', GACHIREAI_TEXT_DOMAIN ),
				'class'    => $yahoo_class,
				'settings' => $yahoo,
				'icon'     => self::icon( Product_Selector::EC_YAHOO ),
			);
		}
		$amazon_class = Ec_Clients::class_for( Product_Selector::EC_AMAZON );
		$amazon       = (array) $settings->get( Product_Selector::EC_AMAZON, array() );
		if ( null !== $amazon_class && '' !== trim( (string) ( $amazon['partner_tag'] ?? '' ) ) ) {
			$providers[] = array(
				'provider' => Product_Selector::EC_AMAZON,
				'label'    => __( 'Amazon', GACHIREAI_TEXT_DOMAIN ),
				'class'    => $amazon_class,
				'settings' => $amazon,
				'icon'     => self::icon( Product_Selector::EC_AMAZON ),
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
