<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Policy;
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\Youtube\YouTube_Collector;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Rules {
	public static function article_types(): array {
		return array_values( (array) apply_filters( 'gachireai_policy_article_types', array( 'summary' ) ) );
	}
	public static function article_type_options(): array {
		return (array) apply_filters(
			'gachireai_policy_article_type_options',
			array(
				'summary' => __( '総評型', GACHIREAI_TEXT_DOMAIN ),
			)
		);
	}
	public static function default_article_type(): string {
		return (string) apply_filters( 'gachireai_policy_default_article_type', 'summary' );
	}
	public static function article_types_description(): string {
		return (string) apply_filters(
			'gachireai_policy_article_types_description',
			__( '生成する記事のタイプです。総評型は、複数のレビューを分析して長所・短所をまとめ、記事の最後に総評を書きます（レビューの文をそのまま引用しません）。', GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function ecs(): array {
		return array_values( (array) apply_filters( 'gachireai_policy_ecs', array( Product_Selector::EC_RAKUTEN ) ) );
	}
	public static function ec_options(): array {
		return (array) apply_filters(
			'gachireai_policy_ec_options',
			array(
				Product_Selector::EC_RAKUTEN => __( '楽天市場', GACHIREAI_TEXT_DOMAIN ),
			)
		);
	}
	public static function collection_sources(): array {
		return array_values( (array) apply_filters( 'gachireai_policy_collection_sources', array( YouTube_Collector::SOURCE ) ) );
	}
	public static function source_allowed( string $source ): bool {
		return (bool) apply_filters(
			'gachireai_policy_source_allowed',
			in_array( $source, self::collection_sources(), true ),
			$source
		);
	}
	public static function gateway_requirement_note(): string {
		return (string) apply_filters(
			'gachireai_policy_gateway_requirement_note',
			__( 'この機能は利用できません。', GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function source_unavailable_note(): string {
		return (string) apply_filters(
			'gachireai_policy_source_unavailable_note',
			__( 'この取得元は利用できません。', GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function backup_description(): string {
		return (string) apply_filters(
			'gachireai_policy_backup_description',
			__( 'ガチレビュー.AI の設定を JSON でダウンロードします。', GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function backup_contents_note(): string {
		return (string) apply_filters(
			'gachireai_policy_backup_contents_note',
			__( 'チェックしたサイトの設定を含みます。', GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function credit_description(): string {
		return (string) apply_filters(
			'gachireai_policy_credit_description',
			__( "記事へ出典元を表示する条件です。\n「表示する」= 引用ブロックと段落・箇条書きの末尾に表示します。\n「引用ブロックのみ表示」= 引用ブロックだけに出典を表示します。\n「表示しない」= 出典を表示しません。", GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function ai_review_count_description(): string {
		return (string) apply_filters(
			'gachireai_policy_ai_review_count_description',
			__( "記事に掲載するレビューの最低数です。\n「掲載最大数」はこの数以上にしてください。", GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function eyecatch_description(): string {
		return (string) apply_filters(
			'gachireai_policy_eyecatch_description',
			__( 'OFF にすると、以下のアイキャッチの項目はすべて無効になります。', GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function text_side_description(): string {
		return (string) apply_filters(
			'gachireai_policy_text_side_description',
			__( 'アイキャッチに文字入れする場合の位置です。', GACHIREAI_TEXT_DOMAIN )
		);
	}
}
