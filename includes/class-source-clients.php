<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Source_Clients {
	private static array $classes = array();
	public static function register( string $role, string $class ): void {
		self::$classes[ $role ] = $class;
	}
	public static function has( string $role ): bool {
		return isset( self::$classes[ $role ] );
	}
	public static function is_available(): bool {
		return self::has( 'service_catalog' );
	}
	public static function class_for( string $role ): ?string {
		return self::$classes[ $role ] ?? null;
	}
	public static function instance( string $role ): ?object {
		$class = self::class_for( $role );
		return null !== $class ? new $class() : null;
	}
	private static function call( string $role, string $method, array $args, $default ) {
		$class = self::class_for( $role );
		if ( null !== $class && method_exists( $class, $method ) ) {
			return $class::$method( ...$args );
		}
		return $default;
	}
	public static function service_ids(): array {
		return (array) self::call( 'service_catalog', 'ids', array(), array() );
	}
	public static function service_exists( string $id ): bool {
		return (bool) self::call( 'service_catalog', 'exists', array( $id ), false );
	}
	public static function service_label( string $id ): string {
		$label = self::call( 'service_catalog', 'label', array( $id ), $id );
		return is_string( $label ) ? $label : (string) $id;
	}
	public static function service_all(): array {
		return (array) self::call( 'service_catalog', 'all', array(), array() );
	}
	public static function store_get( string $id ): array {
		return (array) self::call( 'store', 'get', array( $id ), array() );
	}
	public static function store_is_verified( string $id ): bool {
		return (bool) self::call( 'store', 'is_verified', array( $id ), false );
	}
	public static function connection_tester_test( string $service, string $api_key ): array {
		return (array) self::call( 'connection_tester', 'test', array( $service, $api_key ), array() );
	}
	public static function hackernews_search_terms( string $name ): array {
		return (array) self::call( 'hackernews_collector', 'search_terms', array( $name ), array() );
	}
	public static function sns_is_available(): bool {
		return (bool) self::call( 'sns_collector', 'is_available', array(), false );
	}
	public static function mastodon_test( ...$args ): array {
		$client = self::instance( 'mastodon_client' );
		if ( null !== $client && method_exists( $client, 'test' ) ) {
			return (array) $client->test( ...$args );
		}
		return array(
			'type'      => 'warning',
			'message'   => __( 'この取得元は利用できません。', GACHIREAI_TEXT_DOMAIN ),
			'connected' => false,
		);
	}
	public const ROLE_PROVIDERS = 'providers';
	private static function provider( string $method, array $args, $default ) {
		return self::call( self::ROLE_PROVIDERS, $method, $args, $default );
	}
	public static function direct_sources(): array {
		return (array) self::provider( 'direct_sources', array(), array() );
	}
	public static function sns_ids(): array {
		return (array) self::provider( 'sns_ids', array(), array() );
	}
	public static function source_label( string $source ): string {
		$label = self::provider( 'source_label', array( $source ), '' );
		return is_string( $label ) ? $label : '';
	}
	public static function data_setup_groups(): array {
		return (array) self::provider( 'data_setup_groups', array(), array() );
	}
	public static function data_setup_definitions( string $group ): array {
		return (array) self::provider( 'data_setup_definitions', array( $group ), array() );
	}
	public static function data_setup_section_specs( array $values ): array {
		return (array) self::provider( 'data_setup_section_specs', array( $values ), array() );
	}
	public static function data_setup_is_proposable( string $group ): bool {
		return (bool) self::provider( 'data_setup_is_proposable', array( $group ), false );
	}
	public static function data_setup_propose( string $group ): array {
		$result = self::provider( 'data_setup_propose', array( $group ), array() );
		return is_array( $result ) ? $result : array();
	}
	public static function data_setup_propose_button( string $group, string $field, string $action ): array {
		$button = self::provider( 'propose_button', array( $group, $field, $action ), array() );
		return is_array( $button ) ? $button : array();
	}
	public static function data_setup_propose_hint( string $group ): string {
		$hint = self::provider( 'data_setup_propose_hint', array( $group ), '' );
		return is_string( $hint ) ? $hint : '';
	}
	public static function data_setup_missing(): array {
		return (array) self::provider( 'data_setup_missing', array(), array() );
	}
	public static function data_setup_has_connection( string $group ): bool {
		return (bool) self::provider( 'data_setup_has_connection', array( $group ), false );
	}
	public static function data_setup_test_connection( string $group, array $values ): ?array {
		$result = self::provider( 'data_setup_test_connection', array( $group, $values ), null );
		return is_array( $result ) ? $result : null;
	}
	public static function partner_rows(): array {
		return (array) self::provider( 'partner_rows', array(), array() );
	}
	public static function common_sections(): array {
		return (array) self::provider( 'common_sections', array(), array() );
	}
	public static function common_save( string $section ): ?array {
		$result = self::provider( 'common_save', array( $section ), null );
		return is_array( $result ) ? $result : null;
	}
	public static function common_status( string $section ): string {
		$status = self::provider( 'common_status', array( $section ), '' );
		return is_string( $status ) ? $status : '';
	}
	public static function progress_sections(): array {
		return (array) self::provider( 'progress_sections', array(), array() );
	}
	public static function initial_source_keys(): array {
		return (array) self::provider( 'initial_source_keys', array(), array() );
	}
	public static function collect( array $result, array $context ): array {
		$merged = self::provider( 'collect', array( $result, $context ), $result );
		return is_array( $merged ) ? $merged : $result;
	}
}
