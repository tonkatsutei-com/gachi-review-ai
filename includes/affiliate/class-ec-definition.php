<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Affiliate;
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Ec_Definition {
	public const AMAZON_BACKEND_FREE_AMZN = 'free_amzn_creators';
	public const AMAZON_BACKEND_CREATORS = 'creators_api';
	public const AMAZON_USE_FREE_CREATORS = 'use_free_amzn_creators';
	public const AMAZON_USE_CREATORS = 'use_creators_api';
	public const AMAZON_CLIENT_ID = 'client_id';
	public const AMAZON_CLIENT_SECRET = 'client_secret';
	public const AMAZON_VERSION = 'version';
	public const AMAZON_SORT_RELEVANCE = 'Relevance';
	public const AMAZON_SORT_PRICE_ASC = 'Price:LowToHigh';
	public const AMAZON_SORT_PRICE_DESC = 'Price:HighToLow';
	public const AMAZON_SORT_RATING = 'AvgCustomerReviews';
	public const AMAZON_SORT_NEWEST = 'NewestArrivals';
	public const AMAZON_SORT_FEATURED = 'Featured';
	public const AMAZON_SORT_DEFAULT = self::AMAZON_SORT_RELEVANCE;
	public const AMAZON_SORTS = array(
		self::AMAZON_SORT_RELEVANCE,
		self::AMAZON_SORT_PRICE_ASC,
		self::AMAZON_SORT_PRICE_DESC,
		self::AMAZON_SORT_RATING,
		self::AMAZON_SORT_NEWEST,
		self::AMAZON_SORT_FEATURED,
	);
	public const YAHOO_SORT_DEFAULT = '-score';
	public const YAHOO_SORTS = array( '-score', '+price', '-price', '-review_count' );
	public static function client_classes(): array {
		$base    = array( Product_Selector::EC_RAKUTEN => Rakuten_Client::class );
		$classes = apply_filters( 'gachireai_ec_clients', $base );
		return is_array( $classes ) ? $classes : $base;
	}
	public static function client_class( string $ec ): string {
		foreach ( self::client_classes() as $slug => $class ) {
			if ( $ec === (string) $slug && is_string( $class ) && '' !== $class ) {
				return $class;
			}
		}
		return '';
	}
	public static function client( string $ec ): ?object {
		$class = self::client_class( $ec );
		return '' !== $class && class_exists( $class ) ? new $class() : null;
	}
	public static function amazon_backend( array $settings ): string {
		if ( ! empty( $settings[ self::AMAZON_USE_FREE_CREATORS ] ) && empty( $settings[ self::AMAZON_USE_CREATORS ] ) ) {
			return self::AMAZON_BACKEND_FREE_AMZN;
		}
		return self::AMAZON_BACKEND_CREATORS;
	}
	public static function amazon_sort_slug( string $selection ): string {
		return in_array( $selection, self::AMAZON_SORTS, true ) ? $selection : self::AMAZON_SORT_DEFAULT;
	}
	public static function yahoo_sort_slug( string $selection ): string {
		return in_array( $selection, self::YAHOO_SORTS, true ) ? $selection : self::YAHOO_SORT_DEFAULT;
	}
	public static function amazon_category_gateway(): ?object {
		$class = (string) apply_filters( 'gachireai_amazon_category_gateway', '' );
		return '' !== $class && class_exists( $class ) ? new $class() : null;
	}
}
