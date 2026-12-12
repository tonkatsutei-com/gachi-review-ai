<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Llm;
use Tonkatsutei\Gachi_Review_AI\Settings;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Llm_Clients {
	public const ROLE_GATEWAY_CLIENT = 'gateway_client';
	public const ROLE_GATEWAY_PROVIDER = 'gateway_provider';
	public const ROLE_JUDGE_CLIENT = 'judge_client';
	public const ROLE_JUDGE_RUNNER = 'judge_runner';
	public const JUDGE_DEFAULT_MODEL = 'judge-latest';
	private static array $classes = array();
	public static function register( string $role, string $class ): void {
		self::$classes[ $role ] = $class;
	}
	public static function has( string $role ): bool {
		return isset( self::$classes[ $role ] );
	}
	public static function class_for( string $role ): ?string {
		return self::$classes[ $role ] ?? null;
	}
	public static function is_available( string $role ): bool {
		return self::has( $role );
	}
	private static function call( string $role, string $method, array $args, $default ) {
		$class = self::class_for( $role );
		if ( null !== $class && method_exists( $class, $method ) ) {
			return $class::$method( ...$args );
		}
		return $default;
	}
	private static function make( string $role, array $args ): ?object {
		$class = self::class_for( $role );
		return null !== $class ? new $class( ...$args ) : null;
	}
	public static function gateway_configured(): bool {
		return (bool) self::call( self::ROLE_GATEWAY_CLIENT, 'is_configured', array(), false );
	}
	public static function gateway_provider( array $settings, string $prompt_key, bool $json = true ): ?Provider {
		$instance = self::make( self::ROLE_GATEWAY_PROVIDER, array( $settings, $prompt_key, $json ) );
		return $instance instanceof Provider ? $instance : null;
	}
	public static function judge_client( string $api_key, string $model = '' ): ?object {
		return self::make( self::ROLE_JUDGE_CLIENT, array( $api_key, $model ) );
	}
	public static function judge_model_choices(): array {
		$choices = self::call( self::ROLE_JUDGE_CLIENT, 'model_choices', array(), null );
		return is_array( $choices ) && array() !== $choices ? array_values( $choices ) : array( self::JUDGE_DEFAULT_MODEL );
	}
	public static function JUDGE_DEFAULT_MODEL(): string {
		$model = self::call( self::ROLE_JUDGE_CLIENT, 'default_model', array(), null );
		return is_string( $model ) && '' !== $model ? $model : self::JUDGE_DEFAULT_MODEL;
	}
	public static function judge_is_excluded( string $judge ): bool {
		return (bool) self::call( self::ROLE_JUDGE_RUNNER, 'is_excluded', array( $judge ), false );
	}
	public static function judge_answers_of( string $judge ): array {
		$answers = self::call( self::ROLE_JUDGE_RUNNER, 'answers_of', array( $judge ), array() );
		return is_array( $answers ) ? $answers : array();
	}
	public static function judge_is_clean( string $judge ): bool {
		return (bool) self::call( self::ROLE_JUDGE_RUNNER, 'is_clean', array( $judge ), false );
	}
	public static function judge_has_criticism( array $answers ): bool {
		return (bool) self::call( self::ROLE_JUDGE_RUNNER, 'has_criticism', array( $answers ), false );
	}
	public static function judge_pending( Settings $settings, array $sources, int $started, string $name ): array {
		$class = self::class_for( self::ROLE_JUDGE_RUNNER );
		if ( null === $class || ! method_exists( $class, 'from_settings' ) ) {
			return array();
		}
		$judger = $class::from_settings( $settings );
		$limit  = defined( $class . '::DEFAULT_LIMIT' ) ? (int) constant( $class . '::DEFAULT_LIMIT' ) : 300;
		if ( ! is_object( $judger ) || ! method_exists( $judger, 'judge_pending' ) ) {
			return array();
		}
		return (array) $judger->judge_pending( $sources, $started, $limit, $name );
	}
}
