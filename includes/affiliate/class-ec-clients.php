<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Affiliate;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Ec_Clients {
	private const AMAZON = 'amazon';
	private const YAHOO = 'yahoo';
	private static array $classes = array(
		'rakuten' => Rakuten_Client::class,
	);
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
	public static function register( string $ec, string $class ): void {
		self::$classes[ $ec ] = $class;
	}
	public static function has( string $ec ): bool {
		return isset( self::$classes[ $ec ] );
	}
	public static function class_for( string $ec ): ?string {
		return self::$classes[ $ec ] ?? null;
	}
	public static function map(): array {
		return self::$classes;
	}
	public static function instance( string $ec ): ?object {
		$class = self::class_for( $ec );
		return null !== $class ? new $class() : null;
	}
	public static function test( string $ec, array $values, array $posted = array() ): array {
		$client = self::instance( $ec );
		if ( null !== $client && method_exists( $client, 'test' ) ) {
			return (array) $client->test( $values, $posted );
		}
		return array(
			'type'      => 'warning',
			'message'   => __( 'この EC は利用できません。', GACHIREAI_TEXT_DOMAIN ),
			'connected' => false,
		);
	}
	public static function amazon_backend( array $settings ): string {
		$class = self::class_for( self::AMAZON );
		if ( null !== $class && method_exists( $class, 'backend' ) ) {
			return (string) $class::backend( $settings );
		}
		if ( ! empty( $settings[ self::AMAZON_USE_FREE_CREATORS ] ) && empty( $settings[ self::AMAZON_USE_CREATORS ] ) ) {
			return self::AMAZON_BACKEND_FREE_AMZN;
		}
		return self::AMAZON_BACKEND_CREATORS;
	}
	public static function amazon_sort_slug( string $selection ): string {
		$class = self::class_for( self::AMAZON );
		if ( null !== $class && method_exists( $class, 'sort_slug' ) ) {
			return (string) $class::sort_slug( $selection );
		}
		return in_array( $selection, self::AMAZON_SORTS, true ) ? $selection : self::AMAZON_SORT_DEFAULT;
	}
	public static function yahoo_sort_slug( string $selection ): string {
		$class = self::class_for( self::YAHOO );
		if ( null !== $class && method_exists( $class, 'sort_slug' ) ) {
			return (string) $class::sort_slug( $selection );
		}
		return in_array( $selection, self::YAHOO_SORTS, true ) ? $selection : self::YAHOO_SORT_DEFAULT;
	}
	public static function yahoo_extract_affiliate_url( string $input ): string {
		$class = self::class_for( self::YAHOO );
		if ( null !== $class && method_exists( $class, 'extract_affiliate_url' ) ) {
			return (string) $class::extract_affiliate_url( $input );
		}
		return '';
	}
	public static function amazon_version_options(): array {
		$class = self::class_for( self::AMAZON );
		if ( null !== $class && method_exists( $class, 'version_options' ) ) {
			return (array) $class::version_options();
		}
		return array( '3.3' => __( '3.3（極東＝日本・シンガポール・オーストラリア）', GACHIREAI_TEXT_DOMAIN ) );
	}
	public static function amazon_normalize_version(): string {
		$class = self::class_for( self::AMAZON );
		if ( null !== $class && method_exists( $class, 'normalize_version' ) ) {
			return (string) $class::normalize_version();
		}
		return '3.3';
	}
	public static function amazon_free_amzn_has_usable_service(): bool {
		$class = self::class_for( self::AMAZON );
		if ( null !== $class && method_exists( $class, 'free_amzn_has_usable_service' ) ) {
			return (bool) $class::free_amzn_has_usable_service();
		}
		return false;
	}
}
