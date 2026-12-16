<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Llm;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Llm\Provider;
use Tonkatsutei\Gachi_Review_AI\Settings;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Extension_Points {
	public static function register(): void {
		add_filter( 'gachireai_llm_gateway_enabled', array( self::class, 'gateway_enabled' ) );
		add_filter( 'gachireai_llm_gateway_provider', array( self::class, 'gateway_provider' ), 10, 4 );
		add_filter( 'gachireai_llm_judge_pending', array( self::class, 'judge_pending' ), 10, 5 );
		add_filter( 'gachireai_judge_is_excluded', array( self::class, 'judge_is_excluded' ), 10, 2 );
		add_filter( 'gachireai_judge_answers_of', array( self::class, 'judge_answers_of' ), 10, 2 );
		add_filter( 'gachireai_judge_is_clean', array( self::class, 'judge_is_clean' ), 10, 2 );
		add_filter( 'gachireai_judge_has_criticism', array( self::class, 'judge_has_criticism' ), 10, 2 );
	}
	public static function gateway_enabled( $enabled ): bool {
		unset( $enabled );
		return Gateway_Client::is_configured() && Status::capabilities()->can_fetch_prompts();
	}
	public static function gateway_provider( $provider, array $settings = array(), string $prompt_key = '', bool $json = true ): ?Provider {
		if ( $provider instanceof Provider ) {
			return $provider;
		}
		return new Gateway_Provider( $settings, $prompt_key, $json );
	}
	public static function judge_pending( $judged, Settings $settings, array $sources = array(), string $started = '', string $name = '' ): array {
		if ( array() !== (array) $judged ) {
			return (array) $judged;
		}
		return (array) Jev_Judger::from_settings( $settings )->judge_pending(
			$sources,
			$started,
			Jev_Judger::DEFAULT_LIMIT,
			$name
		);
	}
	public static function judge_is_excluded( $excluded, string $judge = '' ): bool {
		unset( $excluded );
		return Jev_Judger::is_excluded( $judge );
	}
	public static function judge_answers_of( $answers, string $judge = '' ): array {
		unset( $answers );
		return Jev_Judger::answers_of( $judge );
	}
	public static function judge_is_clean( $clean, string $judge = '' ): bool {
		unset( $clean );
		return Jev_Judger::is_clean( $judge );
	}
	public static function judge_has_criticism( $criticism, array $answers = array() ): bool {
		unset( $criticism );
		return Jev_Judger::has_criticism( $answers );
	}
}
