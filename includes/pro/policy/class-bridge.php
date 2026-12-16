<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Policy;
use Tonkatsutei\Gachi_Review_AI\Article\Ai_Review;
use Tonkatsutei\Gachi_Review_AI\Article\Source_Settings;
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Multisite;
use Tonkatsutei\Gachi_Review_AI\Settings;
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
		add_filter( 'gachireai_policy_gateway_requirement_note', array( self::class, 'gateway_requirement_note' ) );
		add_filter( 'gachireai_policy_source_unavailable_note', array( self::class, 'source_unavailable_note' ) );
		add_filter( 'gachireai_policy_backup_description', array( self::class, 'backup_description' ) );
		add_filter( 'gachireai_policy_backup_contents_note', array( self::class, 'backup_contents_note' ) );
		add_filter( 'gachireai_policy_credit_description', array( self::class, 'credit_description' ) );
		add_filter( 'gachireai_policy_ai_review_count_description', array( self::class, 'ai_review_count_description' ) );
		add_filter( 'gachireai_policy_eyecatch_description', array( self::class, 'eyecatch_description' ) );
		add_filter( 'gachireai_policy_text_side_description', array( self::class, 'text_side_description' ) );
		add_filter( 'gachireai_card_patterns', array( self::class, 'card_patterns' ) );
		add_filter( 'gachireai_card_intro_note', array( self::class, 'card_intro_note' ) );
		add_filter( 'gachireai_card_reward_note', array( self::class, 'card_reward_note' ) );
		add_filter( 'gachireai_ai_review_default_mode', array( self::class, 'ai_review_default_mode' ) );
		add_filter( 'gachireai_ai_review_mode', array( self::class, 'ai_review_mode' ) );
		add_filter( 'gachireai_ai_review_count', array( self::class, 'ai_review_count' ) );
		add_filter( 'gachireai_ai_review_published_max', array( self::class, 'ai_review_published_max' ) );
		add_filter( 'gachireai_ai_review_disabled_modes', array( self::class, 'ai_review_disabled_modes' ) );
		add_filter( 'gachireai_ai_review_mode_warning', array( self::class, 'ai_review_mode_warning' ) );
		add_filter( 'gachireai_multisite_allowed', array( self::class, 'multisite_allowed' ) );
		add_filter( 'gachireai_multisite_notice_text', array( self::class, 'multisite_notice_text' ) );
		add_filter( 'gachireai_admin_restricted_site', array( self::class, 'admin_restricted_site' ) );
		add_filter( 'gachireai_product_sources', array( self::class, 'product_sources' ) );
		add_filter( 'gachireai_source_save_groups', array( self::class, 'source_save_groups' ), 10, 2 );
		add_filter( 'gachireai_source_partner_value', array( self::class, 'source_partner_value' ) );
		add_filter( 'gachireai_source_form_sections', array( self::class, 'source_form_sections' ), 10, 2 );
		add_filter( 'gachireai_collect_unavailable_message', array( self::class, 'collect_unavailable_message' ) );
		add_filter( 'gachireai_llm_server_only_prompts', array( self::class, 'server_only_prompts' ) );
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
	public static function ai_review_default_mode(): string {
		return Status::capabilities()->is_free() ? Ai_Review::MODE_ONLY : Ai_Review::MODE_FILL;
	}
	public static function ai_review_mode(): string {
		if ( Status::capabilities()->is_free() ) {
			return Ai_Review::MODE_ONLY;
		}
		$values = ( new Settings() )->get( Ai_Review::GROUP, array() );
		$value  = is_array( $values ) && isset( $values[ Ai_Review::KEY_MODE ] ) && is_scalar( $values[ Ai_Review::KEY_MODE ] )
			? (string) $values[ Ai_Review::KEY_MODE ]
			: '';
		return in_array( $value, Ai_Review::MODE_VALUES, true ) ? $value : self::ai_review_default_mode();
	}
	public static function ai_review_count( int $default = 0 ): int {
		unset( $default );
		$values = ( new Settings() )->get( Ai_Review::GROUP, array() );
		$value  = is_array( $values ) && isset( $values[ Ai_Review::KEY_COUNT ] ) && is_scalar( $values[ Ai_Review::KEY_COUNT ] )
			? (string) $values[ Ai_Review::KEY_COUNT ]
			: '';
		if ( '' === $value || ! ctype_digit( $value ) ) {
			return Ai_Review::DEFAULT_COUNT;
		}
		return max( Ai_Review::MIN_COUNT, min( Ai_Review::MAX_COUNT, (int) $value ) );
	}
	public static function ai_review_published_max( int $default = 0 ): int {
		unset( $default );
		$values = ( new Settings() )->get( Ai_Review::GROUP, array() );
		$value  = is_array( $values ) && isset( $values[ Ai_Review::KEY_PUBLISHED_MAX ] ) && is_scalar( $values[ Ai_Review::KEY_PUBLISHED_MAX ] )
			? (string) $values[ Ai_Review::KEY_PUBLISHED_MAX ]
			: '';
		if ( '' === $value || ! ctype_digit( $value ) ) {
			return Ai_Review::DEFAULT_PUBLISHED_MAX;
		}
		return max( Ai_Review::MIN_PUBLISHED, min( Ai_Review::MAX_PUBLISHED, (int) $value ) );
	}
	public static function ai_review_disabled_modes(): array {
		return Status::capabilities()->is_free() ? array( Ai_Review::MODE_OFF, Ai_Review::MODE_FILL ) : array();
	}
	public static function ai_review_mode_warning(): string {
		$caps = Status::capabilities();
		if ( ! $caps->is_free() ) {
			return '';
		}
		/* translators: %s: 配布版の呼称 */
		return sprintf( __( '%sでは「AI生成のみ」のみ選択できます。', GACHIREAI_TEXT_DOMAIN ), $caps->distribution_label() );
	}
	public static function multisite_allowed(): bool {
		return Status::capabilities()->can_use_multisite();
	}
	public static function multisite_notice_text(): string {
		return Status::capabilities()->multisite_notice_text();
	}
	public static function admin_restricted_site(): bool {
		return ! Multisite::is_enabled_on_current_blog();
	}
	public static function card_patterns(): array {
		return Status::capabilities()->allowed_card_patterns();
	}
	public static function card_intro_note(): string {
		$note = Status::capabilities()->card_pattern_note();
		return '' !== $note ? '<br>' . esc_html( $note ) : '';
	}
	public static function card_reward_note(): string {
		return Status::capabilities()->card_reward_note();
	}
	public static function product_sources(): array {
		return array();
	}
	public static function source_save_groups( array $groups, array $all ): array {
		unset( $groups );
		return $all;
	}
	public static function source_partner_value(): string {
		return '';
	}
	public static function source_form_sections( array $keys, array $all ): array {
		unset( $keys );
		return $all;
	}
	public static function collect_unavailable_message(): string {
		return '';
	}
	public static function server_only_prompts(): array {
		return self::SERVER_ONLY_PROMPTS;
	}
	public static function gateway_requirement_note(): string {
		return Status::capabilities()->gateway_requirement_note();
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
