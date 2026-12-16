<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Article;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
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
	public static function mode(): string {
		$value = (string) apply_filters( 'gachireai_ai_review_mode', self::default_mode() );
		return in_array( $value, self::MODE_VALUES, true ) ? $value : self::default_mode();
	}
	public static function default_mode(): string {
		$mode = (string) apply_filters( 'gachireai_ai_review_default_mode', self::MODE_OFF );
		return in_array( $mode, self::MODE_VALUES, true ) ? $mode : self::MODE_OFF;
	}
	public static function is_off(): bool {
		return self::MODE_OFF === self::mode();
	}
	public static function is_only(): bool {
		return self::MODE_ONLY === self::mode();
	}
	public static function count(): int {
		$count = (int) apply_filters( 'gachireai_ai_review_count', self::DEFAULT_COUNT );
		return max( self::MIN_COUNT, min( self::MAX_COUNT, $count ) );
	}
	public static function max_count(): int {
		return self::MAX_COUNT;
	}
	public static function published_max(): int {
		$max = (int) apply_filters( 'gachireai_ai_review_published_max', self::DEFAULT_PUBLISHED_MAX );
		return max( self::MIN_PUBLISHED, min( self::MAX_PUBLISHED, $max ) );
	}
	public static function max_published(): int {
		return self::MAX_PUBLISHED;
	}
	public static function published_max_error(): string {
		return __( '掲載最大数は掲載最低数以上にしてください。', GACHIREAI_TEXT_DOMAIN );
	}
}
