<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Article;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Policy\Features;
use Tonkatsutei\Gachi_Review_AI\Settings;
final class Ai_Review {
	public const GROUP = 'ai_review';
	public const SOURCE = 'ai';
	public const KEY_MODE = 'mode';
	public const KEY_COUNT = 'count';
	public const KEY_PUBLISHED_MAX = 'published_max';
	public const MODE_OFF = 'off';
	public const MODE_FILL = 'fill';
	public const MODE_ONLY = 'only';
	public const DEFAULT_MODE = self::MODE_OFF;
	public const DEFAULT_COUNT = 1;
	public const DEFAULT_PUBLISHED_MAX = 5;
	public const MIN_COUNT = 1;
	public const MAX_COUNT = 16;
	public const MIN_PUBLISHED = 1;
	public const MAX_PUBLISHED = 16;
	public const MIN_TOTAL_CHARS = 300;
	public const MIN_REVIEW_CHARS = 20;
	public const MODE_VALUES = array( self::MODE_OFF, self::MODE_FILL, self::MODE_ONLY );
	public static function mode_options(): array {
		return array(
			self::MODE_OFF  => __( '使用できるレビューが最低掲載数や最低取得文字数に満たない時は<strong class="gachireai-bold-red">記事を生成しない</strong>', GACHIREAI_TEXT_DOMAIN ),
			self::MODE_FILL => __( '使用できるレビューが足りない時は<strong class="gachireai-bold-red">AI生成で補充する</strong>', GACHIREAI_TEXT_DOMAIN ),
			self::MODE_ONLY => __( '実レビューは取得せず<strong class="gachireai-bold-red">全てAIで生成する</strong>', GACHIREAI_TEXT_DOMAIN ),
		);
	}
	private static function values(): array {
		$values = ( new Settings() )->get( self::GROUP, array() );
		return is_array( $values ) ? $values : array();
	}
	public static function mode(): string {
		if ( Features::capabilities()->is_free_distribution() ) {
			return self::MODE_OFF;
		}
		if ( Features::capabilities()->is_free() ) {
			return self::MODE_ONLY;
		}
		$value = (string) ( self::values()[ self::KEY_MODE ] ?? '' );
		return in_array( $value, self::MODE_VALUES, true ) ? $value : self::default_mode();
	}
	public static function default_mode(): string {
		if ( Features::capabilities()->is_free_distribution() ) {
			return self::MODE_OFF;
		}
		if ( Features::capabilities()->is_free() ) {
			return self::MODE_ONLY;
		}
		return self::MODE_FILL;
	}
	public static function is_off(): bool {
		return self::MODE_OFF === self::mode();
	}
	public static function is_fill(): bool {
		return self::MODE_FILL === self::mode();
	}
	public static function is_only(): bool {
		return self::MODE_ONLY === self::mode();
	}
	public static function count(): int {
		if ( Features::capabilities()->is_free_distribution() ) {
			return self::DEFAULT_COUNT;
		}
		return self::read_count();
	}
	public static function max_count(): int {
		return self::MAX_COUNT;
	}
	public static function published_max(): int {
		if ( Features::capabilities()->is_free_distribution() ) {
			return self::DEFAULT_PUBLISHED_MAX;
		}
		$value = (string) ( self::values()[ self::KEY_PUBLISHED_MAX ] ?? '' );
		if ( '' === $value || ! ctype_digit( $value ) ) {
			return self::DEFAULT_PUBLISHED_MAX;
		}
		return max( self::MIN_PUBLISHED, min( self::MAX_PUBLISHED, (int) $value ) );
	}
	public static function max_published(): int {
		return self::MAX_PUBLISHED;
	}
	public static function published_max_error(): string {
		return __( '掲載最大数は掲載最低数以上にしてください。', GACHIREAI_TEXT_DOMAIN );
	}
	private static function read_count(): int {
		$value = (string) ( self::values()[ self::KEY_COUNT ] ?? '' );
		if ( '' === $value || ! ctype_digit( $value ) ) {
			return self::DEFAULT_COUNT;
		}
		return max( self::MIN_COUNT, min( self::MAX_COUNT, (int) $value ) );
	}
}
