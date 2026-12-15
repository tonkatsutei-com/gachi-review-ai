<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Policy;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Box_Renderer;
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Catalog;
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
	public static function ec_allowed( string $ec ): bool {
		return in_array( $ec, self::ecs(), true );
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
	public static function youtube_only_flow(): bool {
		return (bool) apply_filters( 'gachireai_policy_youtube_only_flow', true );
	}
	public static function filter_youtube_by_product(): bool {
		return (bool) apply_filters( 'gachireai_policy_filter_youtube_by_product', true );
	}
	public static function ai_review_forced_mode(): string {
		return (string) apply_filters( 'gachireai_policy_ai_review_forced_mode', 'off' );
	}
	public static function fixed_review_counts(): bool {
		return (bool) apply_filters( 'gachireai_policy_fixed_review_counts', true );
	}
	public static function review_sources_optional(): bool {
		return (bool) apply_filters( 'gachireai_policy_review_sources_optional', true );
	}
	public static function review_sections_with_ai(): bool {
		return (bool) apply_filters( 'gachireai_policy_review_sections_with_ai', false );
	}
	public static function network_admin_enabled(): bool {
		return (bool) apply_filters( 'gachireai_policy_network_admin_enabled', false );
	}
	public static function multisite_restriction_enabled(): bool {
		return (bool) apply_filters( 'gachireai_policy_multisite_restriction_enabled', false );
	}
	public static function multisite_enabled(): bool {
		return (bool) apply_filters( 'gachireai_policy_multisite_enabled', false );
	}
	public static function multisite_notice_text(): string {
		return (string) apply_filters( 'gachireai_policy_multisite_notice_text', '' );
	}
	public static function image_generation_enabled(): bool {
		return (bool) apply_filters( 'gachireai_policy_image_generation_enabled', false );
	}
	public static function image_families(): array {
		return array_values( (array) apply_filters( 'gachireai_policy_image_families', array( Image_Catalog::FAMILY_SIMPLE ) ) );
	}
	public static function image_families_for_ui(): array {
		return array_values( (array) apply_filters( 'gachireai_policy_image_families_for_ui', array( Image_Catalog::FAMILY_SIMPLE ) ) );
	}
	public static function show_custom_style_option(): bool {
		return (bool) apply_filters( 'gachireai_policy_show_custom_style_option', false );
	}
	public static function effective_image_style( string $style ): string {
		$default = self::default_effective_image_style( $style );
		return (string) apply_filters( 'gachireai_policy_effective_image_style', $default, $style );
	}
	private static function default_effective_image_style( string $style ): string {
		if ( Image_Catalog::STYLE_CUSTOM === $style ) {
			return Image_Catalog::STYLE_SIMPLE_SOLID;
		}
		return Image_Catalog::FAMILY_SIMPLE === Image_Catalog::family_of( $style )
			? $style
			: Image_Catalog::STYLE_SIMPLE_SOLID;
	}
	public static function custom_style_enabled(): bool {
		return (bool) apply_filters( 'gachireai_policy_custom_style_enabled', false );
	}
	public static function custom_style_label(): string {
		return (string) apply_filters(
			'gachireai_policy_custom_style_label',
			__( '自由設定（自由記述）', GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function custom_style_promo_note(): string {
		return (string) apply_filters( 'gachireai_policy_custom_style_promo_note', '' );
	}
	public static function custom_style_unavailable_message(): string {
		return (string) apply_filters(
			'gachireai_policy_custom_style_unavailable_message',
			__( '画風の自由設定は利用できません。', GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function default_image_family(): string {
		return (string) apply_filters( 'gachireai_policy_default_image_family', Image_Catalog::FAMILY_SIMPLE );
	}
	public static function restricted_choice_label(): string {
		return (string) apply_filters( 'gachireai_policy_restricted_choice_label', '' );
	}
	public static function card_patterns(): array {
		return array_values( (array) apply_filters( 'gachireai_policy_card_patterns', array( Box_Renderer::DEFAULT_PATTERN ) ) );
	}
	public static function card_pattern_choices(): array {
		return array_values( (array) apply_filters( 'gachireai_policy_card_pattern_choices', array( Box_Renderer::DEFAULT_PATTERN ) ) );
	}
	public static function card_pattern_allowed( string $pattern ): bool {
		return (bool) apply_filters(
			'gachireai_policy_card_pattern_allowed',
			in_array( $pattern, self::card_patterns(), true ),
			$pattern
		);
	}
	public static function card_pattern_note(): string {
		return (string) apply_filters( 'gachireai_policy_card_pattern_note', '' );
	}
	public static function card_reward_note(): string {
		return (string) apply_filters( 'gachireai_policy_card_reward_note', '' );
	}
	public static function auto_post_enabled(): bool {
		return (bool) apply_filters( 'gachireai_policy_auto_post_enabled', false );
	}
	public static function fetch_prompts_enabled(): bool {
		return (bool) apply_filters( 'gachireai_policy_fetch_prompts_enabled', false );
	}
	public static function is_server_only_prompt( string $prompt_key ): bool {
		return (bool) apply_filters( 'gachireai_policy_is_server_only_prompt', false, $prompt_key );
	}
	public static function gateway_requirement_note(): string {
		return (string) apply_filters(
			'gachireai_policy_gateway_requirement_note',
			__( 'この機能は利用できません。', GACHIREAI_TEXT_DOMAIN )
		);
	}
	public static function review_group_note(): string {
		return (string) apply_filters(
			'gachireai_policy_review_group_note',
			__( '*3　一つ以上を取得対象にすること。', GACHIREAI_TEXT_DOMAIN )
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
	public static function ai_review_locked_to_only(): bool {
		return (bool) apply_filters( 'gachireai_policy_ai_review_locked_to_only', false );
	}
	public static function ai_review_only_warning(): string {
		return (string) apply_filters( 'gachireai_policy_ai_review_only_warning', '' );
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
