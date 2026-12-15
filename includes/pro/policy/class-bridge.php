<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Policy;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Box_Renderer;
use Tonkatsutei\Gachi_Review_AI\Article\Source_Settings;
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Catalog;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Youtube\YouTube_Collector;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Bridge {
	private const SERVER_ONLY_PROMPTS = array(
		'article.system.experience',
		'article.system.dialogue',
		'source_proposer.system',
		'source_select.fivech',
		'source_select.reddit',
	);
	public static function register(): void {
		add_filter( 'gachireai_policy_article_types', array( self::class, 'article_types' ) );
		add_filter( 'gachireai_policy_article_type_options', array( self::class, 'article_type_options' ) );
		add_filter( 'gachireai_policy_default_article_type', array( self::class, 'default_article_type' ) );
		add_filter( 'gachireai_policy_article_types_description', array( self::class, 'article_types_description' ) );
		add_filter( 'gachireai_policy_ecs', array( self::class, 'ecs' ) );
		add_filter( 'gachireai_policy_ec_options', array( self::class, 'ec_options' ) );
		add_filter( 'gachireai_policy_collection_sources', array( self::class, 'collection_sources' ) );
		add_filter( 'gachireai_policy_source_allowed', array( self::class, 'source_allowed' ), 10, 2 );
		add_filter( 'gachireai_policy_youtube_only_flow', array( self::class, 'youtube_only_flow' ) );
		add_filter( 'gachireai_policy_filter_youtube_by_product', array( self::class, 'filter_youtube_by_product' ) );
		add_filter( 'gachireai_policy_ai_review_forced_mode', array( self::class, 'ai_review_forced_mode' ) );
		add_filter( 'gachireai_policy_fixed_review_counts', array( self::class, 'fixed_review_counts' ) );
		add_filter( 'gachireai_policy_review_sources_optional', array( self::class, 'review_sources_optional' ) );
		add_filter( 'gachireai_policy_review_sections_with_ai', array( self::class, 'review_sections_with_ai' ) );
		add_filter( 'gachireai_policy_network_admin_enabled', array( self::class, 'network_admin_enabled' ) );
		add_filter( 'gachireai_policy_multisite_restriction_enabled', array( self::class, 'multisite_restriction_enabled' ) );
		add_filter( 'gachireai_policy_multisite_enabled', array( self::class, 'multisite_enabled' ) );
		add_filter( 'gachireai_policy_multisite_notice_text', array( self::class, 'multisite_notice_text' ) );
		add_filter( 'gachireai_policy_image_generation_enabled', array( self::class, 'image_generation_enabled' ) );
		add_filter( 'gachireai_policy_image_families', array( self::class, 'image_families' ) );
		add_filter( 'gachireai_policy_image_families_for_ui', array( self::class, 'image_families_for_ui' ) );
		add_filter( 'gachireai_policy_show_custom_style_option', array( self::class, 'show_custom_style_option' ) );
		add_filter( 'gachireai_policy_effective_image_style', array( self::class, 'effective_image_style' ), 10, 2 );
		add_filter( 'gachireai_policy_custom_style_enabled', array( self::class, 'custom_style_enabled' ) );
		add_filter( 'gachireai_policy_custom_style_label', array( self::class, 'custom_style_label' ) );
		add_filter( 'gachireai_policy_custom_style_promo_note', array( self::class, 'custom_style_promo_note' ) );
		add_filter( 'gachireai_policy_custom_style_unavailable_message', array( self::class, 'custom_style_unavailable_message' ) );
		add_filter( 'gachireai_policy_default_image_family', array( self::class, 'default_image_family' ) );
		add_filter( 'gachireai_policy_restricted_choice_label', array( self::class, 'restricted_choice_label' ) );
		add_filter( 'gachireai_policy_card_patterns', array( self::class, 'card_patterns' ) );
		add_filter( 'gachireai_policy_card_pattern_choices', array( self::class, 'card_pattern_choices' ) );
		add_filter( 'gachireai_policy_card_pattern_allowed', array( self::class, 'card_pattern_allowed' ), 10, 2 );
		add_filter( 'gachireai_policy_card_pattern_note', array( self::class, 'card_pattern_note' ) );
		add_filter( 'gachireai_policy_card_reward_note', array( self::class, 'card_reward_note' ) );
		add_filter( 'gachireai_policy_auto_post_enabled', array( self::class, 'auto_post_enabled' ) );
		add_filter( 'gachireai_policy_fetch_prompts_enabled', array( self::class, 'fetch_prompts_enabled' ) );
		add_filter( 'gachireai_policy_is_server_only_prompt', array( self::class, 'is_server_only_prompt' ), 10, 2 );
		add_filter( 'gachireai_policy_gateway_requirement_note', array( self::class, 'gateway_requirement_note' ) );
		add_filter( 'gachireai_policy_review_group_note', array( self::class, 'review_group_note' ) );
		add_filter( 'gachireai_policy_source_unavailable_note', array( self::class, 'source_unavailable_note' ) );
		add_filter( 'gachireai_policy_backup_description', array( self::class, 'backup_description' ) );
		add_filter( 'gachireai_policy_backup_contents_note', array( self::class, 'backup_contents_note' ) );
		add_filter( 'gachireai_policy_ai_review_locked_to_only', array( self::class, 'ai_review_locked_to_only' ) );
		add_filter( 'gachireai_policy_ai_review_only_warning', array( self::class, 'ai_review_only_warning' ) );
		add_filter( 'gachireai_policy_credit_description', array( self::class, 'credit_description' ) );
		add_filter( 'gachireai_policy_ai_review_count_description', array( self::class, 'ai_review_count_description' ) );
		add_filter( 'gachireai_policy_eyecatch_description', array( self::class, 'eyecatch_description' ) );
		add_filter( 'gachireai_policy_text_side_description', array( self::class, 'text_side_description' ) );
	}
	public static function article_types(): array {
		return Status::capabilities()->allowed_article_types();
	}
	public static function article_type_options(): array {
		return array(
			'quote'      => __( '引用型', GACHIREAI_TEXT_DOMAIN ),
			'summary'    => __( '総評型', GACHIREAI_TEXT_DOMAIN ),
			'experience' => __( '体験談型', GACHIREAI_TEXT_DOMAIN ),
			'dialogue'   => __( '対話型', GACHIREAI_TEXT_DOMAIN ),
		);
	}
	public static function default_article_type(): string {
		return 'quote';
	}
	public static function article_types_description(): string {
		return Status::capabilities()->article_types_description();
	}
	public static function ecs(): array {
		return Status::capabilities()->allowed_ecs();
	}
	public static function ec_options(): array {
		$caps   = Status::capabilities();
		$labels = array(
			Product_Selector::EC_RAKUTEN => __( '楽天市場', GACHIREAI_TEXT_DOMAIN ),
			Product_Selector::EC_YAHOO   => __( 'Yahoo!ショッピング', GACHIREAI_TEXT_DOMAIN ),
			Product_Selector::EC_AMAZON  => __( 'Amazon', GACHIREAI_TEXT_DOMAIN ),
		);
		$options = array();
		foreach ( $labels as $slug => $label ) {
			$options[ $slug ] = $caps->can_use_ec( $slug )
				? $label
				: $caps->unavailable_ec_label( $label );
		}
		return $options;
	}
	public static function collection_sources(): array {
		return array_values(
			array_merge(
				array( Source_Settings::SOURCE_EC, 'reddit', 'fivech', YouTube_Collector::SOURCE, 'hackernews', 'mastodon' ),
				Source_Settings::PARTNER_SNS
			)
		);
	}
	public static function source_allowed( bool $default, string $source ): bool {
		unset( $default );
		return Status::capabilities()->can_collect_source( $source );
	}
	public static function youtube_only_flow(): bool {
		return false;
	}
	public static function filter_youtube_by_product(): bool {
		return false;
	}
	public static function ai_review_forced_mode(): string {
		return Status::capabilities()->is_free() ? 'only' : '';
	}
	public static function fixed_review_counts(): bool {
		return false;
	}
	public static function review_sources_optional(): bool {
		return Status::capabilities()->is_free();
	}
	public static function review_sections_with_ai(): bool {
		return true;
	}
	public static function network_admin_enabled(): bool {
		return true;
	}
	public static function multisite_restriction_enabled(): bool {
		return true;
	}
	public static function multisite_enabled(): bool {
		return Status::capabilities()->can_use_multisite();
	}
	public static function multisite_notice_text(): string {
		return Status::capabilities()->multisite_notice_text();
	}
	public static function image_generation_enabled(): bool {
		return Status::capabilities()->can_generate_image();
	}
	public static function image_families(): array {
		return Status::capabilities()->allowed_image_families();
	}
	public static function image_families_for_ui(): array {
		return array_keys( Image_Catalog::families() );
	}
	public static function show_custom_style_option(): bool {
		return true;
	}
	public static function effective_image_style( string $default, string $style ): string {
		unset( $default );
		return Status::capabilities()->effective_image_style( $style );
	}
	public static function custom_style_enabled(): bool {
		return Status::capabilities()->is_pro();
	}
	public static function custom_style_label(): string {
		return Status::capabilities()->custom_style_label();
	}
	public static function custom_style_promo_note(): string {
		return Status::capabilities()->custom_style_promo_note();
	}
	public static function custom_style_unavailable_message(): string {
		return Status::capabilities()->custom_style_unavailable_message();
	}
	public static function default_image_family(): string {
		return Status::capabilities()->is_free()
			? Image_Catalog::FAMILY_SIMPLE
			: Image_Catalog::FAMILY_PHOTOREAL;
	}
	public static function restricted_choice_label(): string {
		return Status::capabilities()->restricted_choice_label();
	}
	public static function card_patterns(): array {
		return Status::capabilities()->allowed_card_patterns();
	}
	public static function card_pattern_choices(): array {
		return Box_Renderer::pattern_keys();
	}
	public static function card_pattern_allowed( bool $default, string $pattern ): bool {
		unset( $default );
		return Status::capabilities()->can_use_card_pattern( $pattern );
	}
	public static function card_pattern_note(): string {
		return Status::capabilities()->card_pattern_note();
	}
	public static function card_reward_note(): string {
		return Status::capabilities()->card_reward_note();
	}
	public static function auto_post_enabled(): bool {
		return Status::capabilities()->can_auto_post();
	}
	public static function fetch_prompts_enabled(): bool {
		return Status::capabilities()->can_fetch_prompts();
	}
	public static function is_server_only_prompt( bool $default, string $prompt_key ): bool {
		unset( $default );
		return in_array( trim( $prompt_key ), self::SERVER_ONLY_PROMPTS, true );
	}
	public static function gateway_requirement_note(): string {
		return Status::capabilities()->gateway_requirement_note();
	}
	public static function review_group_note(): string {
		return Status::capabilities()->review_group_note();
	}
	public static function source_unavailable_note(): string {
		return Status::capabilities()->source_unavailable_note();
	}
	public static function backup_description(): string {
		return Status::capabilities()->backup_description();
	}
	public static function backup_contents_note(): string {
		return Status::capabilities()->backup_contents_note();
	}
	public static function ai_review_locked_to_only(): bool {
		return Status::capabilities()->is_free();
	}
	public static function ai_review_only_warning(): string {
		$caps = Status::capabilities();
		if ( ! $caps->is_free() ) {
			return '';
		}
		/* translators: %s: 配布版の呼称 */
		return sprintf( __( '%sでは「AI生成のみ」のみ選択できます。', GACHIREAI_TEXT_DOMAIN ), $caps->distribution_label() );
	}
	public static function credit_description(): string {
		return __( "記事へ出典元を表示する条件です。\n「表示する」= 引用ブロックと段落・箇条書きの末尾に表示します。\n「引用ブロックのみ表示」= 引用ブロックだけに出典を表示します。\n「表示しない」= 出典を表示しません。\n※ただし、AIが生成したレビューを含む場合は、設定に関わらず出典を表示しません。", GACHIREAI_TEXT_DOMAIN );
	}
	public static function ai_review_count_description(): string {
		return __( "記事に掲載するレビューの最低数です。\n使用できるレビューがこの数に満たない場合の挙動を、下の「AI生成」で選びます。\n「掲載最大数」はこの数以上にしてください。", GACHIREAI_TEXT_DOMAIN );
	}
	public static function eyecatch_description(): string {
		return __( "画像生成が未設定のときは生成せず、記事生成の結果に警告を出します。\nOFF にすると、以下のアイキャッチの項目はすべて無効になります。", GACHIREAI_TEXT_DOMAIN );
	}
	public static function text_side_description(): string {
		return __( 'アイキャッチに文字入れする場合の位置です。<br>シンプル以外では、生成プロンプト（AIへの指示文）で、この側に文字入れ用の余白を作るよう指示します。', GACHIREAI_TEXT_DOMAIN );
	}
}
