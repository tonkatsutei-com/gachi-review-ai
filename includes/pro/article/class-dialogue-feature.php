<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Article;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Dialogue_Feature {
	public const BODY_TYPE = 'dialogue';
	private const SPEAKERS = array( 'mentor', 'mentee' );
	private const MAX_TOKENS = 16000;
	public static function register(): void {
		add_filter( 'gachireai_article_body_types', array( self::class, 'body_types' ) );
		add_filter( 'gachireai_article_ai_review_types', array( self::class, 'ai_review_types' ) );
		add_filter( 'gachireai_article_prompt_context', array( self::class, 'prompt_context' ), 10, 2 );
		add_filter( 'gachireai_article_max_tokens', array( self::class, 'max_tokens' ), 10, 2 );
		add_filter( 'gachireai_article_normalized_block', array( self::class, 'normalized_block' ), 10, 3 );
		add_filter( 'gachireai_article_block_model', array( self::class, 'block_model' ), 10, 3 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_assets' ) );
		Dialogue_Shortcode::register();
	}
	public static function max_tokens( int $max, string $article_type = '' ): int {
		if ( self::BODY_TYPE !== $article_type ) {
			return $max;
		}
		return max( $max, self::MAX_TOKENS );
	}
	public static function body_types( array $types ): array {
		$types[] = self::BODY_TYPE;
		return array_values( array_unique( $types ) );
	}
	public static function ai_review_types( array $types ): array {
		$types[] = self::BODY_TYPE;
		return array_values( array_unique( $types ) );
	}
	public static function prompt_context( string $context, string $article_type ): string {
		if ( self::BODY_TYPE !== $article_type ) {
			return $context;
		}
		$article  = (array) ( new Settings() )->get( 'article', array() );
		$dialogue = is_array( $article['dialogue'] ?? null ) ? (array) $article['dialogue'] : array();
		$mentee   = is_array( $dialogue['mentee'] ?? null ) ? (array) $dialogue['mentee'] : array();
		$name   = trim( (string) ( $mentee['name'] ?? '' ) );
		$gender = trim( (string) ( $mentee['gender'] ?? '' ) );
		$age    = trim( (string) ( $mentee['age'] ?? '' ) );
		$tone   = trim( (string) ( $mentee['tone'] ?? '' ) );
		if ( '' === $name && '' === $gender && '' === $age && '' === $tone ) {
			return $context;
		}
		$lines = array( '【対話の相手（メンティー）】' );
		if ( '' !== $name ) {
			$lines[] = '名前: ' . $name;
		}
		if ( '' !== $gender ) {
			$lines[] = '性別: ' . $gender;
		}
		if ( '' !== $age ) {
			$lines[] = '年齢: ' . $age;
		}
		if ( '' !== $tone ) {
			$lines[] = '口調: ' . $tone;
		}
		return implode( "\n", $lines );
	}
	public static function normalized_block( array $normalized, array $raw, string $type ): array {
		if ( self::BODY_TYPE !== $type ) {
			return $normalized;
		}
		$speaker = strtolower( trim( (string) ( $raw['speaker'] ?? '' ) ) );
		if ( ! in_array( $speaker, self::SPEAKERS, true ) ) {
			$speaker = self::detect_speaker( (string) ( $normalized['text'] ?? '' ) );
			if ( '' !== $speaker ) {
				$normalized['text'] = self::strip_prefix( (string) ( $normalized['text'] ?? '' ) );
			}
		}
		if ( '' === $speaker ) {
			$normalized['type'] = 'p';
			return $normalized;
		}
		$normalized['speaker'] = $speaker;
		return $normalized;
	}
	public static function block_model( array $model, array $raw, string $article_type ): array {
		$type    = (string) ( $raw['type'] ?? 'p' );
		$text    = (string) ( $raw['text'] ?? '' );
		$speaker = '';
		if ( self::BODY_TYPE === $type ) {
			$speaker = strtolower( trim( (string) ( $raw['speaker'] ?? '' ) ) );
			if ( ! in_array( $speaker, self::SPEAKERS, true ) ) {
				$speaker = self::detect_speaker( $text );
			}
		} elseif ( 'p' === $type && self::BODY_TYPE === $article_type ) {
			$speaker = self::detect_speaker( $text );
		}
		if ( '' === $speaker ) {
			return $model;
		}
		$model['block_is_p']       = false;
		$model['block_has_markup'] = true;
		$model['block_markup']     = trim(
			( new Php_Renderer() )->render(
				'pro/article/dialogue-turn',
				array(
					'dialogue_speaker'         => esc_attr( $speaker ),
					'dialogue_text'            => esc_html( self::strip_prefix( $text ) ),
					'dialogue_has_source_note' => ! empty( $model['block_has_source_note'] ),
					'dialogue_source_reviews'  => (string) ( $model['block_source_reviews'] ?? '' ),
				)
			)
		);
		return $model;
	}
	public static function enqueue_assets(): void {
		if ( ! is_singular() ) {
			return;
		}
		$post_id = (int) get_queried_object_id();
		$content = (string) get_post_field( 'post_content', $post_id );
		if ( ! str_contains( $content, 'gachireai-dialogue-turn' ) && ! str_contains( $content, 'gachireai_dialogue' ) ) {
			return;
		}
		$path = GACHIREAI_PLUGIN_DIR . 'assets/css/dialogue.css';
		if ( ! is_readable( $path ) ) {
			return;
		}
		wp_enqueue_style(
			'gachireai-dialogue',
			GACHIREAI_PLUGIN_URL . 'assets/css/dialogue.css',
			array( 'gachireai-front' ),
			(string) filemtime( $path )
		);
	}
	private static function detect_speaker( string $text ): string {
		$text = ltrim( $text );
		if ( 1 === preg_match( '/^メンター\s*[:：]/u', $text ) ) {
			return 'mentor';
		}
		if ( 1 === preg_match( '/^メンティー\s*[:：]/u', $text ) ) {
			return 'mentee';
		}
		return '';
	}
	private static function strip_prefix( string $text ): string {
		return trim( (string) preg_replace( '/^\s*メン(?:ター|ティー)\s*[:：]\s*/u', '', $text, 1 ) );
	}
}
