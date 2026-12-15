<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Affiliate;
use Tonkatsutei\Gachi_Review_AI\Pro\Ec\Amazon_Category_Gateway;
use Tonkatsutei\Gachi_Review_AI\Pro\Ec\Ec_Review_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Providers;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Service_Catalog;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Sns\Sns_Review_Collector;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Extension_Points {
	public static function register(): void {
		add_filter( 'gachireai_ec_clients', array( self::class, 'ec_clients' ) );
		add_filter( 'gachireai_amazon_category_gateway', array( self::class, 'amazon_category_gateway' ) );
		add_filter( 'gachireai_ec_test_result', array( self::class, 'ec_test_result' ), 10, 4 );
		add_filter( 'gachireai_yahoo_extract_affiliate_url', array( self::class, 'yahoo_extract_affiliate_url' ), 10, 2 );
		add_filter( 'gachireai_ec_review_collector', array( self::class, 'ec_review_collector' ) );
		add_filter( 'gachireai_source_labels', array( self::class, 'source_labels' ) );
		add_filter( 'gachireai_source_data_setup_groups', array( Providers::class, 'data_setup_groups' ) );
		add_filter( 'gachireai_source_proposable_groups', array( self::class, 'proposable_groups' ) );
		add_filter( 'gachireai_source_connection_groups', array( self::class, 'connection_groups' ) );
		add_filter( 'gachireai_source_data_setup_definitions', array( self::class, 'data_setup_definitions' ), 10, 2 );
		add_filter( 'gachireai_source_data_setup_section_specs', array( self::class, 'data_setup_section_specs' ), 10, 2 );
		add_filter( 'gachireai_source_data_setup_propose', array( self::class, 'data_setup_propose' ), 10, 2 );
		add_filter( 'gachireai_source_data_setup_propose_button', array( self::class, 'propose_button' ), 10, 4 );
		add_filter( 'gachireai_source_data_setup_missing', array( Providers::class, 'data_setup_missing' ) );
		add_filter( 'gachireai_source_data_setup_test_connection', array( self::class, 'test_connection' ), 10, 3 );
		add_filter( 'gachireai_source_partner_rows', array( Providers::class, 'partner_rows' ) );
		add_filter( 'gachireai_source_initial_keys', array( Providers::class, 'initial_source_keys' ) );
		add_filter( 'gachireai_source_direct_sources', array( Providers::class, 'direct_sources' ) );
		add_filter( 'gachireai_source_sns_ids', array( Providers::class, 'sns_ids' ) );
		add_filter( 'gachireai_source_collectors', array( self::class, 'source_collectors' ) );
		add_filter( 'gachireai_source_sns_available', array( Sns_Review_Collector::class, 'is_available' ) );
		add_filter( 'gachireai_scraping_service_ids', array( Service_Catalog::class, 'ids' ) );
	}
	public static function ec_clients( array $classes ): array {
		$classes['yahoo']  = Yahoo_Client::class;
		$classes['amazon'] = Amazon_Client::class;
		return $classes;
	}
	public static function amazon_category_gateway( $class ): string {
		return '' !== (string) $class ? (string) $class : Amazon_Category_Gateway::class;
	}
	public static function ec_test_result( $result, string $ec, array $values, array $posted = array() ): ?array {
		if ( null !== $result ) {
			return (array) $result;
		}
		if ( 'amazon' === $ec ) {
			return (array) ( new Amazon_Client() )->test( $values );
		}
		if ( 'yahoo' === $ec ) {
			return (array) ( new Yahoo_Client() )->test( $values, $posted );
		}
		return null;
	}
	public static function yahoo_extract_affiliate_url( $url, string $value ): string {
		return '' !== (string) $url ? (string) $url : Yahoo_Client::extract_affiliate_url( $value );
	}
	public static function ec_review_collector( $collector ): ?object {
		return is_object( $collector ) ? $collector : new Ec_Review_Collector();
	}
	public static function source_labels( array $labels ): array {
		foreach ( array( 'x', 'instagram', 'facebook', 'reddit', 'fivech', 'hackernews', 'mastodon' ) as $source ) {
			$label = Providers::source_label( $source );
			if ( '' !== $label ) {
				$labels[ $source ] = $label;
			}
		}
		return $labels;
	}
	public static function proposable_groups(): array {
		return array( 'fivech', 'reddit' );
	}
	public static function connection_groups(): array {
		return array( 'mastodon' );
	}
	public static function data_setup_definitions( array $definitions, string $group ): array {
		return array() !== $definitions ? $definitions : Providers::data_setup_definitions( $group );
	}
	public static function data_setup_section_specs( array $specs, array $values = array() ): array {
		return array() !== $specs ? $specs : Providers::data_setup_section_specs( $values );
	}
	public static function data_setup_propose( array $pending, string $group ): array {
		return array() !== $pending ? $pending : Providers::data_setup_propose( $group );
	}
	public static function propose_button( array $button, string $group, string $field, string $action ): array {
		return array() !== $button ? $button : Providers::propose_button( $group, $field, $action );
	}
	public static function test_connection( $result, string $group, array $values ): ?array {
		if ( null !== $result ) {
			return (array) $result;
		}
		return Providers::data_setup_test_connection( $group, $values );
	}
	public static function source_collectors( array $collectors ): array {
		$collectors[] = array( Providers::class, 'collect' );
		return $collectors;
	}
}
