<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Policy;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Box_Renderer;
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Catalog;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Free_Capabilities {
	public function tier(): string {
		return 'free';
	}
	public function is_free_distribution(): bool {
		return true;
	}
	public function is_free(): bool {
		return true;
	}
	public function is_pro(): bool {
		return false;
	}
	public function is_basic_or_higher(): bool {
		return false;
	}
	public function allowed_ecs(): array {
		return array( Product_Selector::EC_RAKUTEN );
	}
	public function can_use_ec( string $ec ): bool {
		return in_array( $ec, $this->allowed_ecs(), true );
	}
	public function can_collect_source( string $source ): bool {
		$source = trim( $source );
		if ( '' === $source || 'ai' === $source ) {
			return true;
		}
		return 'youtube' === $source;
	}
	public function allowed_article_types(): array {
		return array( 'summary' );
	}
	public function can_use_article_type( string $type ): bool {
		return in_array( $type, $this->allowed_article_types(), true );
	}
	public function can_use_dialogue(): bool {
		return false;
	}
	public function allowed_card_patterns(): array {
		return array( Box_Renderer::DEFAULT_PATTERN );
	}
	public function can_use_card_pattern( string $pattern ): bool {
		return in_array( $pattern, $this->allowed_card_patterns(), true );
	}
	public function can_auto_post(): bool {
		return false;
	}
	public function can_use_cron(): bool {
		return false;
	}
	public function can_judge_reviews(): bool {
		return false;
	}
	public function can_generate_image(): bool {
		return false;
	}
	public function allowed_image_families(): array {
		return array( Image_Catalog::FAMILY_SIMPLE );
	}
	public function can_use_image_family( string $family ): bool {
		return in_array( $family, $this->allowed_image_families(), true );
	}
	public function effective_image_style( string $style ): string {
		if ( Image_Catalog::STYLE_CUSTOM === $style ) {
			return Image_Catalog::STYLE_SIMPLE_SOLID;
		}
		$family = Image_Catalog::family_of( $style );
		return $this->can_use_image_family( $family ) ? $style : Image_Catalog::STYLE_SIMPLE_SOLID;
	}
	public function can_use_multisite(): bool {
		return false;
	}
	public function can_fetch_prompts(): bool {
		return false;
	}
	public function bundles_prompts(): bool {
		return true;
	}
	public function distribution_label(): string {
		return __( '無料版', GACHIREAI_TEXT_DOMAIN );
	}
	public function unavailable_ec_label( string $label ): string {
		/* translators: %s: EC の表示名 */
		return sprintf( __( '%s（利用できません）', GACHIREAI_TEXT_DOMAIN ), $label );
	}
	public function dialogue_unavailable_note(): string {
		return __( '対話型は利用できません。', GACHIREAI_TEXT_DOMAIN );
	}
	public function article_types_description(): string {
		return __( '生成する記事のタイプです。総評型は、複数のレビューを分析して長所・短所をまとめ、記事の最後に総評を書きます（レビューの文をそのまま引用しません）。', GACHIREAI_TEXT_DOMAIN );
	}
	public function source_unavailable_note(): string {
		return __( 'この取得元は利用できません。', GACHIREAI_TEXT_DOMAIN );
	}
	public function review_group_note(): string {
		return __( '*3　一つ以上を取得対象にすること。', GACHIREAI_TEXT_DOMAIN );
	}
	public function card_pattern_note(): string {
		return '';
	}
	public function card_reward_note(): string {
		return '';
	}
	public function restricted_choice_label(): string {
		return '';
	}
	public function custom_style_label(): string {
		return __( '自由設定（自由記述）', GACHIREAI_TEXT_DOMAIN );
	}
	public function custom_style_promo_note(): string {
		return '';
	}
	public function custom_style_unavailable_message(): string {
		return __( '画風の自由設定は利用できません。', GACHIREAI_TEXT_DOMAIN );
	}
	public function gateway_requirement_note(): string {
		return __( 'この機能は利用できません。', GACHIREAI_TEXT_DOMAIN );
	}
	public function multisite_notice_text(): string {
		return '';
	}
	public function backup_description(): string {
		return __( 'ガチレビュー.AI の設定を JSON でダウンロードします。', GACHIREAI_TEXT_DOMAIN );
	}
	public function backup_contents_note(): string {
		return __( 'チェックしたサイトの設定を含みます。', GACHIREAI_TEXT_DOMAIN );
	}
	public function allowed_sources(): array {
		$all = array( 'ec', 'ai', 'youtube', 'reddit', 'fivech', 'hackernews', 'mastodon', 'x', 'instagram', 'facebook' );
		return array_values( array_filter( $all, array( $this, 'can_collect_source' ) ) );
	}
}
