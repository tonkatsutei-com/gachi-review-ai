<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\License;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Box_Renderer;
use Tonkatsutei\Gachi_Review_AI\Article\Source_Settings;
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Catalog;
if (! defined('ABSPATH')) {
	exit;
}
final class Capabilities
{
	private const ARTICLE_TYPES = array('summary', 'quote', 'experience');
	private const PRO_ARTICLE_TYPES = array('dialogue');
	private string $tier;
	private bool $free_distribution;
	public function __construct(string $tier, bool $free_distribution = false)
	{
		$this->tier              = Status::normalize_tier($tier);
		$this->free_distribution = $free_distribution;
	}
	public function tier(): string
	{
		return $this->tier;
	}
	public function is_pro(): bool
	{
		return Status::TIER_PRO === $this->tier;
	}
	public function is_basic_or_higher(): bool
	{
		return in_array($this->tier, array(Status::TIER_PRO, Status::TIER_BASIC), true);
	}
	public function is_free(): bool
	{
		return Status::TIER_FREE === $this->tier;
	}
	public function is_free_distribution(): bool
	{
		return $this->free_distribution;
	}
	public function allowed_ecs(): array
	{
		if ($this->is_free()) {
			return array(Product_Selector::EC_RAKUTEN);
		}
		return array(Product_Selector::EC_RAKUTEN, Product_Selector::EC_YAHOO, Product_Selector::EC_AMAZON);
	}
	public function can_use_ec(string $ec): bool
	{
		return in_array($ec, $this->allowed_ecs(), true);
	}
	public function can_collect_source(string $source): bool
	{
		$source = trim($source);
		if ('' === $source || 'ai' === $source) {
			return true;
		}
		if (! $this->is_free()) {
			return true;
		}
		return $this->is_free_distribution() && 'youtube' === $source;
	}
	public function allowed_article_types(): array
	{
		if ($this->is_free()) {
			return $this->is_free_distribution() ? array('summary') : array('quote');
		}
		if ($this->is_pro()) {
			return array_merge(self::ARTICLE_TYPES, self::PRO_ARTICLE_TYPES);
		}
		return self::ARTICLE_TYPES;
	}
	public function can_use_article_type(string $type): bool
	{
		return in_array($type, $this->allowed_article_types(), true);
	}
	public function can_use_dialogue(): bool
	{
		return $this->is_pro();
	}
	public function allowed_card_patterns(): array
	{
		return $this->is_free() ? array(Box_Renderer::DEFAULT_PATTERN) : Box_Renderer::pattern_keys();
	}
	public function can_use_card_pattern(string $pattern): bool
	{
		return in_array($pattern, $this->allowed_card_patterns(), true);
	}
	public function can_auto_post(): bool
	{
		return $this->is_pro();
	}
	public function can_use_cron(): bool
	{
		return $this->is_pro();
	}
	public function can_judge_reviews(): bool
	{
		return $this->is_basic_or_higher();
	}
	public function can_generate_image(): bool
	{
		return $this->is_basic_or_higher();
	}
	public function allowed_image_families(): array
	{
		if ($this->is_free()) {
			return array(Image_Catalog::FAMILY_SIMPLE);
		}
		return array(
			Image_Catalog::FAMILY_SIMPLE,
			Image_Catalog::FAMILY_PHOTOREAL,
			Image_Catalog::FAMILY_ILLUSTRATION,
			Image_Catalog::FAMILY_3DCG,
			Image_Catalog::FAMILY_ANIME,
			Image_Catalog::FAMILY_PAINT,
		);
	}
	public function can_use_image_family(string $family): bool
	{
		return in_array($family, $this->allowed_image_families(), true);
	}
	public function effective_image_style(string $style): string
	{
		if (Image_Catalog::STYLE_CUSTOM === $style) {
			return $this->is_pro() ? Image_Catalog::STYLE_CUSTOM : Image_Catalog::STYLE_SIMPLE_SOLID;
		}
		$family = Image_Catalog::family_of($style);
		if ($this->can_use_image_family($family)) {
			return $style;
		}
		return Image_Catalog::STYLE_SIMPLE_SOLID;
	}
	public function can_use_multisite(): bool
	{
		return $this->is_pro();
	}
	public function can_fetch_prompts(): bool
	{
		return $this->is_basic_or_higher();
	}
	public function bundles_prompts(): bool
	{
		return $this->is_free();
	}
	public function distribution_label(): string
	{
		if ($this->is_free()) {
			return __('FREEライセンス', GACHIREAI_TEXT_DOMAIN);
		}
		return Status::TIER_BASIC === $this->tier
			? __('BASICライセンス', GACHIREAI_TEXT_DOMAIN)
			: __('PROライセンス', GACHIREAI_TEXT_DOMAIN);
	}
	public function unavailable_ec_label(string $label): string
	{
		/* translators: %s: EC の表示名 */
		return sprintf(__('%s（このライセンスでは使えません）', GACHIREAI_TEXT_DOMAIN), $label);
	}
	public function dialogue_unavailable_note(): string
	{
		return __('対話型は PRO ライセンスのみ利用できます。', GACHIREAI_TEXT_DOMAIN);
	}
	public function article_types_description(): string
	{
		return __("生成する記事のタイプです。\n総評型＝複数のレビューを分析し、投稿者の言葉で要約します。\n引用型＝良い評価と悪い評価のレビューを数件引用で列挙し、文末に総評を付けます。\n体験談型＝取得したデータであることを書かず、投稿者のレビューとして文章を書きます。\n対話型＝質問者と回答者の会話でレビューを伝えます（PRO ライセンスのみ）。", GACHIREAI_TEXT_DOMAIN);
	}
	public function source_unavailable_note(): string
	{
		return __('この取得元は現在のライセンスでは利用できません。FREE は AI 生成のみ利用できます。', GACHIREAI_TEXT_DOMAIN);
	}
	public function review_group_note(): string
	{
		return $this->is_free()
			? __('*3　FREE は AI 生成のみのため、実レビューの取得設定は不要です。', GACHIREAI_TEXT_DOMAIN)
			: __('*3　一つ以上を取得対象にすること。', GACHIREAI_TEXT_DOMAIN);
	}
	public function card_pattern_note(): string
	{
		return $this->is_free() ? __('FREEライセンスでは「01」しか選択できません。', GACHIREAI_TEXT_DOMAIN) : '';
	}
	public function card_reward_note(): string
	{
		return $this->is_free() ? __('FREEライセンスでは楽天市場以外は報酬が発生しません。', GACHIREAI_TEXT_DOMAIN) : '';
	}
	public function restricted_choice_label(): string
	{
		return $this->is_free() ? __('FREEでは選択不可', GACHIREAI_TEXT_DOMAIN) : '';
	}
	public function custom_style_label(): string
	{
		return $this->is_pro()
			? __('自由設定（自由記述）', GACHIREAI_TEXT_DOMAIN)
			: __('自由設定（PROライセンスのみ）', GACHIREAI_TEXT_DOMAIN);
	}
	public function custom_style_promo_note(): string
	{
		return $this->is_pro() ? '' : __('「自由設定」は PRO ライセンスでご利用いただけます。', GACHIREAI_TEXT_DOMAIN);
	}
	public function custom_style_unavailable_message(): string
	{
		return __('画風の自由設定は PRO ライセンスでご利用いただけます。', GACHIREAI_TEXT_DOMAIN);
	}
	public function gateway_requirement_note(): string
	{
		return __('この機能は BASIC 以上のライセンスと LLM ゲートウェイの設定が必要です。', GACHIREAI_TEXT_DOMAIN);
	}
	public function multisite_notice_text(): string
	{
		return __('gachi-review-ai のマルチサイト機能は PRO ライセンスでのみ利用できます。現在のライセンスではメインサイトのみ動作します。PRO にすると、ネットワーク内のすべてのサイトで利用できます。', GACHIREAI_TEXT_DOMAIN);
	}
	public function backup_description(): string
	{
		return __('ガチレビュー.AI の設定（ライセンスを含む）を JSON でダウンロードします。', GACHIREAI_TEXT_DOMAIN);
	}
	public function backup_contents_note(): string
	{
		return __('ライセンスIDと、チェックしたサイトの設定を含みます。', GACHIREAI_TEXT_DOMAIN);
	}
	public function allowed_sources(): array
	{
		$all = array_merge(
			array('ec', 'ai'),
			Source_Settings::PARTNER_SNS,
			Source_Settings::DIRECT_SOURCES
		);
		if (! $this->is_free()) {
			return $all;
		}
		return array_values(array_filter($all, array($this, 'can_collect_source')));
	}
}
