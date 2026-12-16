<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Scraping;
use Tonkatsutei\Gachi_Review_AI\Article\Source_Settings;
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Source_Selector;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Fivech\Fivech_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Fivech\Fivech_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Hacker_News\Hacker_News_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Mastodon\Mastodon_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Mastodon\Mastodon_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Reddit\Reddit_Collector;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Sns\Sns_Review_Collector;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Profile;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Providers {
	public static function direct_sources(): array {
		return array( 'fivech', 'reddit', 'hackernews', 'mastodon' );
	}
	public static function sns_ids(): array {
		return Source_Settings::PARTNER_SNS;
	}
	public static function source_label( string $source ): string {
		$labels = array(
			'x'          => 'X',
			'instagram'  => 'Instagram',
			'facebook'   => 'Facebook',
			'reddit'     => __( 'Reddit', GACHIREAI_TEXT_DOMAIN ),
			'fivech'     => __( '5ちゃんねる', GACHIREAI_TEXT_DOMAIN ),
			'hackernews' => __( 'Hacker News', GACHIREAI_TEXT_DOMAIN ),
			'mastodon'   => __( 'Mastodon', GACHIREAI_TEXT_DOMAIN ),
		);
		return $labels[ $source ] ?? '';
	}
	public static function data_setup_groups(): array {
		return array( 'fivech', 'reddit', 'hackernews', 'mastodon' );
	}
	public static function data_setup_is_proposable( string $group ): bool {
		return in_array( $group, array( 'fivech', 'reddit' ), true );
	}
	public static function data_setup_has_connection( string $group ): bool {
		return 'mastodon' === $group;
	}
	public static function propose_button( string $group, string $field, string $action ): array {
		$selector = new Source_Selector();
		$disabled = ! $selector->is_available();
		$reason   = Source_Selector::unavailable_message();
		return array(
			'btn_name'     => esc_attr( $field ),
			'btn_value'    => esc_attr( $group ),
			'btn_label'    => esc_html__( 'AI 提案', GACHIREAI_TEXT_DOMAIN ),
			'btn_disabled' => $disabled,
			'btn_title'    => $disabled ? esc_attr( $reason ) : esc_attr( self::data_setup_propose_hint( $group ) ),
			'btn_action'   => esc_attr( $action ),
			'button_icon'  => 'robot',
		);
	}
	public static function data_setup_propose_hint( string $group ): string {
		if ( 'fivech' === $group ) {
			return __( '実際の 5ch の板一覧（実データ）から、サイトに合うカテゴリー・板を選びます（提案は入力欄へ入るだけで、保存は「保存」を押したときに行われます）', GACHIREAI_TEXT_DOMAIN );
		}
		return __( '同梱のサブレディット一覧（実在するサブレ）から、サイトに合うものを選びます（提案は入力欄へ入るだけで、保存は「保存」を押したときに行われます）', GACHIREAI_TEXT_DOMAIN );
	}
	public static function data_setup_missing(): array {
		$settings = new Settings();
		$missing  = array();
		if ( Source_Settings::can_collect( 'fivech' ) && '' === trim( (string) $settings->get( 'fivech.boards', '' ) ) ) {
			$missing[] = __( '5ちゃんねるの板', GACHIREAI_TEXT_DOMAIN );
		}
		if ( Source_Settings::can_collect( 'reddit' ) && '' === trim( (string) $settings->get( 'reddit.subreddits', '' ) ) ) {
			$missing[] = __( 'Reddit のサブレディット', GACHIREAI_TEXT_DOMAIN );
		}
		return $missing;
	}
	public static function data_setup_definitions( string $group ): array {
		switch ( $group ) {
			case 'fivech':
				return self::fivech_definitions();
			case 'reddit':
				return self::reddit_definitions();
			case 'hackernews':
				return self::hackernews_definitions();
			case 'mastodon':
				return self::mastodon_definitions();
		}
		return array();
	}
	private static function period_definition(): array {
		return array(
			'label'       => __( '取得期間', GACHIREAI_TEXT_DOMAIN ),
			'type'        => 'select',
			'options'     => Source_Settings::period_options(),
			'default'     => (string) Source_Settings::DEFAULT_PERIOD_DAYS,
			'description' => __( 'この期間に投稿されたレビューを集めます。', GACHIREAI_TEXT_DOMAIN ),
		);
	}
	private static function fivech_definitions(): array {
		return array(
			'categories' => array(
				'label'       => __( 'カテゴリー', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'textarea',
				'rows'        => 3,
				'max'         => 1000,
				'headless'    => true,
				'placeholder' => __( '例: 家電製品, 生活', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( "5ch のカテゴリー名をカンマ区切りで指定します。\n収集に使うのは「板」です。\n「AI 提案」が実データから選びます。", GACHIREAI_TEXT_DOMAIN ),
			),
			'boards'     => array(
				'label'       => __( '板', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'textarea',
				'rows'        => 5,
				'max'         => 1000,
				'headless'    => true,
				'placeholder' => __( '例: 家電製品, パソコン, 家具', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( "レビューを集める 5ch の板名（日本語）をカンマ区切りで指定します。\n収集時に実データ（板一覧）で照合し、見つからない板は使いません。", GACHIREAI_TEXT_DOMAIN ),
			),
			'limit'      => array(
				'label'       => __( '取得の上限', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'select',
				'options'     => array(
					'25'  => __( '25 レス', GACHIREAI_TEXT_DOMAIN ),
					'50'  => __( '50 レス', GACHIREAI_TEXT_DOMAIN ),
					'100' => __( '100 レス（上限）', GACHIREAI_TEXT_DOMAIN ),
				),
				'default'     => (string) 50,
				'description' => __( "1 スレッドあたりに保存するレス数の上限です。\n板ごとのスレッド数は現状 6 件までです。", GACHIREAI_TEXT_DOMAIN ),
			),
			'period'     => self::period_definition(),
		);
	}
	private static function reddit_definitions(): array {
		return array(
			'subreddits' => array(
				'label'       => __( 'サブレディット', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'textarea',
				'rows'        => 5,
				'max'         => 1000,
				'headless'    => true,
				'placeholder' => __( '例: headphones, buildapc, Cooking', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( "レビューを集める Reddit のサブレディット名をカンマ区切りで指定します。\n「AI 提案」が同梱の一覧（実在するサブレ）から選びます。", GACHIREAI_TEXT_DOMAIN ),
			),
			'limit'      => array(
				'label'       => __( '取得の上限', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'select',
				'options'     => array(
					'25'  => __( '25 件', GACHIREAI_TEXT_DOMAIN ),
					'50'  => __( '50 件', GACHIREAI_TEXT_DOMAIN ),
					'100' => __( '100 件（上限）', GACHIREAI_TEXT_DOMAIN ),
				),
				'default'     => (string) 100,
				'description' => __( '1 回の収集で採用する投稿数の上限です（コメントは現状、上位 10 投稿 × 各 50 件まで）。', GACHIREAI_TEXT_DOMAIN ),
			),
			'period'     => self::period_definition(),
		);
	}
	private static function hackernews_definitions(): array {
		return array(
			'terms'     => array(
				'label'       => __( '検索時付加語', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'placeholder' => __( '例: レビュー', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( "検索時に商品名へ付加する語（カンマ区切り）。\n空なら「商品名のみ」で検索します。", GACHIREAI_TEXT_DOMAIN ),
			),
			'limit'     => array(
				'label'       => __( '取得の上限', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'select',
				'options'     => array(
					'3'  => __( '3 件', GACHIREAI_TEXT_DOMAIN ),
					'5'  => __( '5 件', GACHIREAI_TEXT_DOMAIN ),
					'10' => __( '10 件（上限）', GACHIREAI_TEXT_DOMAIN ),
				),
				'default'     => (string) 5,
				'description' => __( '採用する投稿（story）数の上限です（コメントは現状 50 件まで）。', GACHIREAI_TEXT_DOMAIN ),
			),
			'period'    => self::period_definition(),
		);
	}
	private static function mastodon_definitions(): array {
		return array(
			'instance'      => array(
				'label'       => __( 'インスタンス', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 191,
				'default'     => 'mastodon.social',
				'placeholder' => __( '例: mastodon.social', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( "収集する Mastodon のインスタンス（ドメイン）です。\n全文検索が有効なインスタンスを指定してください。", GACHIREAI_TEXT_DOMAIN ),
			),
			'token'         => array(
				'label'       => __( 'アクセストークン', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'placeholder' => __( 'read:search スコープのアクセストークン', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( 'Mastodon の「開発」で作成したアプリのアクセストークン（read:search）を貼り付けます。', GACHIREAI_TEXT_DOMAIN ),
			),
			'terms'         => array(
				'label'       => __( '検索時付加語', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'placeholder' => __( '例: レビュー, 使ってみた', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( "検索時に商品名へ付加する語（カンマ区切り）。\n空なら「商品名のみ」で検索します。", GACHIREAI_TEXT_DOMAIN ),
			),
			'limit'         => array(
				'label'       => __( '取得の上限', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'select',
				'options'     => array(
					'10' => __( '10 件', GACHIREAI_TEXT_DOMAIN ),
					'20' => __( '20 件', GACHIREAI_TEXT_DOMAIN ),
					'40' => __( '40 件（上限）', GACHIREAI_TEXT_DOMAIN ),
				),
				'default'     => (string) 20,
				'description' => __( '採用する投稿（status）数の上限です。', GACHIREAI_TEXT_DOMAIN ),
			),
			'period'        => self::period_definition(),
			'fetch_replies' => array(
				'label'       => __( '返信の取得', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'radio',
				'options'     => array(
					'off' => __( '取得しない', GACHIREAI_TEXT_DOMAIN ),
					'on'  => __( '取得する', GACHIREAI_TEXT_DOMAIN ),
				),
				'default'     => 'off',
				'description' => __( '投稿に付いた返信もコメントとして取得します（通信が増えます）。', GACHIREAI_TEXT_DOMAIN ),
			),
		);
	}
	public static function data_setup_section_specs( array $values ): array {
		unset( $values );
		$mastodon_overrides = self::mastodon_overrides();
		return array(
			array(
				'group'       => 'fivech',
				'title'       => __( '5ちゃんねる', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( 'レビューを集める 5ちゃんねるのカテゴリー・板を決めます。「AI 提案」は実際の板一覧（実データ）から選びます。収集に使うのは「板」（日本語の板名）です。', GACHIREAI_TEXT_DOMAIN ),
				'blocks'      => array(
					array(
						'title'  => __( 'カテゴリー', GACHIREAI_TEXT_DOMAIN ),
						'fields' => array( 'categories' ),
					),
					array(
						'title'  => __( '板', GACHIREAI_TEXT_DOMAIN ),
						'fields' => array( 'boards' ),
					),
					array(
						'title'  => __( '検索', GACHIREAI_TEXT_DOMAIN ),
						'fields' => array( 'limit', 'period' ),
					),
				),
			),
			array(
				'group'       => 'reddit',
				'title'       => __( 'Reddit', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( 'レビューを集める Reddit のサブレディットを決めます。「AI 提案」は同梱の一覧（実在するサブレ）から選びます。', GACHIREAI_TEXT_DOMAIN ),
				'blocks'      => array(
					array(
						'title'  => __( 'サブレディット', GACHIREAI_TEXT_DOMAIN ),
						'fields' => array( 'subreddits' ),
					),
					array(
						'title'  => __( '検索', GACHIREAI_TEXT_DOMAIN ),
						'fields' => array( 'limit', 'period' ),
					),
				),
			),
			array(
				'group'       => 'hackernews',
				'title'       => __( 'Hacker News', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( "商品名で Hacker News を検索し、投稿（story）とコメント（実ユーザーの発言）を集めます。\nAPI キーは不要です。", GACHIREAI_TEXT_DOMAIN ),
				'blocks'      => array(
					array(
						'title'  => __( '検索', GACHIREAI_TEXT_DOMAIN ),
						'fields' => array( 'terms', 'limit', 'period' ),
					),
				),
			),
			array(
				'group'       => 'mastodon',
				'title'       => __( 'Mastodon', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( "商品名で Mastodon を全文検索し、投稿（実ユーザーの発言）を集めます。\n全文検索には「インスタンス」と「アクセストークン（read:search）」が必要です。", GACHIREAI_TEXT_DOMAIN ),
				'blocks'      => array(
					array(
						'title'     => __( '接続', GACHIREAI_TEXT_DOMAIN ),
						'fields'    => array( 'instance', 'token' ),
						'overrides' => $mastodon_overrides,
					),
					array(
						'title'  => __( '検索', GACHIREAI_TEXT_DOMAIN ),
						'fields' => array( 'terms', 'limit', 'period', 'fetch_replies' ),
					),
				),
			),
		);
	}
	private static function mastodon_overrides(): array {
		$overrides = array();
		if ( ! is_multisite() ) {
			return $overrides;
		}
		$settings = new Settings();
		foreach ( array( 'instance', 'token' ) as $field ) {
			$overrides[ $field ] = array( 'common_target' => 'mastodon' );
		}
		if ( $settings->uses_common( 'mastodon' ) && ! self::is_pending_copy( 'mastodon' ) ) {
			foreach ( array( 'instance', 'token' ) as $field ) {
				$overrides[ $field ]['field_disabled'] = true;
			}
		}
		return $overrides;
	}
	public static function data_setup_propose( string $group ): array {
		if ( Status::capabilities()->is_free_distribution() ) {
			return array();
		}
		$scope = ( new Site_Profile() )->get_scope();
		if ( 'fivech' === $group ) {
			$client = new Fivech_Client();
			$result = ( new Source_Selector() )->select_fivech( $client->categories(), $scope );
			$boards = $client->resolvable_boards( $result['boards'] );
			return array(
				'categories' => implode( ', ', $result['categories'] ),
				'boards'     => implode( ', ', $boards ),
			);
		}
		$result = ( new Source_Selector() )->select_reddit( Source_Selector::subreddit_catalog(), $scope );
		return array( 'subreddits' => implode( ', ', $result['subreddits'] ) );
	}
	public static function data_setup_test_connection( string $group, array $values ): ?array {
		if ( 'mastodon' !== $group ) {
			return null;
		}
		$instance = trim( (string) ( $values['instance'] ?? '' ) );
		$token    = trim( (string) ( $values['token'] ?? '' ) );
		if ( '' === $instance || '' === $token ) {
			return array( 'connected' => false );
		}
		return ( new Mastodon_Client() )->test( $instance, $token );
	}
	public static function partner_rows(): array {
		$sns_options   = self::partner_sns_options();
		$gachi_options = array( 'youtube' => Source_Settings::source_label( 'youtube' ) );
		foreach ( self::direct_sources() as $source ) {
			$gachi_options[ $source ] = self::source_label( $source );
		}
		$ec_ready  = class_exists( 'Get_Ec_Reviews_API' )
			&& method_exists( 'Get_Ec_Reviews_API', 'has_usable_service' )
			&& (bool) call_user_func( array( 'Get_Ec_Reviews_API', 'has_usable_service' ) );
		$sns_ready = class_exists( 'Get_SNS_Reviews_API' )
			&& method_exists( 'Get_SNS_Reviews_API', 'has_usable_service' )
			&& (bool) call_user_func( array( 'Get_SNS_Reviews_API', 'has_usable_service' ) );
		return array(
			Source_Settings::PARTNER_EC_KEY    => array(
				'label'       => '公式ECレビュー取得',
				'type'        => 'checkbox',
				'options'     => array( '1' => self::partner_ec_label() ),
				'normalize'   => array( self::class, 'normalize_enabled' ),
				'disabled'    => ( ! Status::capabilities()->can_collect_source( 'ec' ) || ! $ec_ready )
					? array( '1' )
					: array(),
				'description' => __( "チェックすると、ASP設定で選んだメインEC の商品レビューを集めます。\n[EC]が付いているサービスを最低一つ有効にすることでチェックできるようになります。", GACHIREAI_TEXT_DOMAIN ),
			),
			Source_Settings::PARTNER_SNS_KEY   => array(
				'label'       => 'SNSのレビュー取得',
				'type'        => 'checkbox_multi',
				'options'     => $sns_options,
				'disabled'    => ( ! Status::capabilities()->can_collect_source( 'x' ) || ! $sns_ready )
					? array_keys( $sns_options )
					: array(),
				'description' => __( "チェックした SNS を商品名で検索し、投稿をレビューとして集めます。\n[SNS]が付いているサービスを最低一つ有効にすることでチェックできるようになります。", GACHIREAI_TEXT_DOMAIN ),
			),
			Source_Settings::PARTNER_GACHI_KEY => array(
				'label'       => 'その他',
				'type'        => 'checkbox_multi',
				'options'     => $gachi_options,
				'disabled'    => ! Status::capabilities()->can_collect_source( 'reddit' )
					? array_keys( $gachi_options )
					: array(),
				'description' => __( "当プラグインで直接レビューを取得するサービス（サイト）です。\nチェックしたサイトを商品名で検索し、投稿をレビューとして集めます。", GACHIREAI_TEXT_DOMAIN ),
			),
		);
	}
	private static function partner_ec_label(): string {
		$labels = array();
		foreach ( array( Product_Selector::EC_RAKUTEN, Product_Selector::EC_AMAZON, Product_Selector::EC_YAHOO ) as $slug ) {
			$labels[] = Product_Selector::ec_label( $slug );
		}
		return sprintf(
			/* translators: %s: メインEC になり得る EC 名（読点区切り）。 */
			__( 'メインECで選択しているサイト（%s）', GACHIREAI_TEXT_DOMAIN ),
			implode( ', ', $labels )
		);
	}
	public static function initial_source_keys(): array {
		$keys = array(
			'subreddits' => array(),
			'boards'     => array(),
			'hackernews' => array(),
			'mastodon'   => array(),
		);
		foreach ( self::sns_ids() as $sns ) {
			$keys[ $sns ] = array();
		}
		return $keys;
	}
	public static function collect( array $result, array $context ): array {
		$product    = (array) ( $context['product'] ?? array() );
		$wanted     = (array) ( $context['wanted'] ?? array() );
		$source     = (string) ( $context['source'] ?? '' );
		$is_generic = ! empty( $context['is_generic'] );
		$settings   = $context['settings'] ?? new Settings();
		$injected   = (array) ( $context['injected'] ?? array() );
		$merge      = $context['merge'] ?? null;
		if ( ! is_callable( $merge ) ) {
			return $result;
		}
		$name = trim( (string) ( $product['product_name'] ?? '' ) );
		if ( $is_generic ) {
			$wanted = array_values( array_diff( $wanted, array( 'reddit', 'fivech' ) ) );
			if ( '' !== $source && in_array( $source, array( 'reddit', 'fivech' ), true ) ) {
				$result['skipped'] = true;
				$result['message'] = sprintf(
					/* translators: %s: 商品名 */
					__( '「%s」はブランド・型番が取れない一般名称のため、5ちゃんねる・Reddit からのレビュー取得を省略しました（他商品のレビューが混じるため）。', GACHIREAI_TEXT_DOMAIN ),
					$name
				);
				return $result;
			}
		}
		$keywords = self::keywords( $product );
		$result = self::collect_direct( $result, $product, $wanted, $settings, $injected, $merge, $keywords, $name );
		$result = self::collect_sns( $result, $product, $wanted, $injected, $merge, $name );
		return $result;
	}
	private static function collect_direct( array $result, array $product, array $wanted, Settings $settings, array $injected, callable $merge, array $keywords, string $name ): array {
		unset( $product );
		$subreddits = in_array( 'reddit', $wanted, true )
			? self::list_from( (string) $settings->get( 'reddit.subreddits', '' ) )
			: array();
		$requested  = in_array( 'fivech', $wanted, true )
			? self::list_from( (string) $settings->get( 'fivech.boards', '' ) )
			: array();
		$boards  = array();
		$unknown = array();
		$client  = null;
		foreach ( $requested as $board ) {
			try {
				$client = $client ?? new Fivech_Client();
				$key    = $client->resolve_board( $board );
			} catch ( \Throwable $e ) {
				$result['errors'][] = $e->getMessage();
				return $result;
			}
			if ( null === $key ) {
				$unknown[] = $board;
				continue;
			}
			$boards[] = $key;
		}
		if ( array() !== $unknown ) {
			$result['errors'][] = sprintf(
				/* translators: %s: 解決できなかった板名（「 / 」区切り） */
				__( '5ch の板を特定できませんでした（設定: %s）。「レビュー設定」タブの「AI 提案」で板を選び直すか、入力を確認してください。', GACHIREAI_TEXT_DOMAIN ),
				implode( ' / ', array_slice( $unknown, 0, 10 ) )
			);
		}
		$subreddits = array_values( array_unique( $subreddits ) );
		$boards     = array_values( array_unique( $boards ) );
		$result['sources']['subreddits'] = $subreddits;
		$result['sources']['boards']     = $boards;
		$hn_wanted = in_array( 'hackernews', $wanted, true );
		$hackernews = $hn_wanted ? ( $injected['hackernews'] ?? new Hacker_News_Collector() ) : ( $injected['hackernews'] ?? null );
		$hn_ready   = $hn_wanted && null !== $hackernews && $hackernews->is_available();
		$result['sources']['hackernews'] = $hn_ready ? Hacker_News_Collector::search_terms( $name ) : array();
		$ma_wanted = in_array( 'mastodon', $wanted, true );
		$mastodon  = $ma_wanted ? ( $injected['mastodon'] ?? new Mastodon_Collector() ) : ( $injected['mastodon'] ?? null );
		$ma_ready  = $ma_wanted && null !== $mastodon && $mastodon->is_available();
		$result['sources']['mastodon'] = $ma_ready ? $mastodon->search_terms( $name ) : array();
		if ( array() !== $subreddits ) {
			$reddit = $injected['reddit'] ?? new Reddit_Collector();
			$result = $merge(
				$result,
				static fn(): array => $reddit->collect(
					array(
						'subreddits' => implode( ',', $subreddits ),
						'keywords'   => implode( ' ', $keywords['reddit'] ),
					)
				)
			);
		}
		if ( array() !== $boards ) {
			$fivech = $injected['fivech'] ?? new Fivech_Collector();
			$result = $merge(
				$result,
				static fn(): array => $fivech->collect(
					array(
						'boards'   => implode( ',', $boards ),
						'keywords' => implode( ' ', $keywords['fivech'] ),
					)
				)
			);
		}
		if ( $hn_ready ) {
			$result = $merge( $result, static fn(): array => $hackernews->collect( array( 'product_name' => $name ) ) );
		}
		if ( $ma_ready ) {
			$result = $merge( $result, static fn(): array => $mastodon->collect( array( 'product_name' => $name ) ) );
		}
		return $result;
	}
	private static function collect_sns( array $result, array $product, array $wanted, array $injected, callable $merge, string $name ): array {
		$sns_wanted = array_values( array_intersect( $wanted, self::sns_ids() ) );
		if ( array() === $sns_wanted ) {
			return $result;
		}
		$sns = $injected['sns'] ?? new Sns_Review_Collector();
		if ( null === $sns || ! $sns->is_available() ) {
			return $result;
		}
		foreach ( $sns_wanted as $sns_id ) {
			$result['sources'][ $sns_id ] = array( $name );
			$result = $merge( $result, static fn(): array => $sns->collect( $product, $sns_id ) );
		}
		return $result;
	}
	private static function keywords( array $product ): array {
		$name  = trim( (string) ( $product['product_name'] ?? '' ) );
		$brand = trim( (string) ( $product['brand'] ?? '' ) );
		$model = trim( (string) ( $product['model_number'] ?? '' ) );
		return array(
			'fivech' => self::unique( array( $name, $brand, $model ) ),
			'reddit' => self::unique( array( $brand, $model, $name ) ),
		);
	}
	private static function list_from( string $value ): array {
		$parts = preg_split( '/[,\x{3001}\n]+/u', $value );
		if ( ! is_array( $parts ) ) {
			return array();
		}
		$list = array();
		foreach ( $parts as $part ) {
			$text = trim( (string) $part );
			if ( '' !== $text ) {
				$list[] = $text;
			}
		}
		return array_values( array_unique( $list ) );
	}
	private static function unique( array $values ): array {
		return array_values( array_unique( array_filter( $values, static fn( string $v ): bool => '' !== trim( $v ) ) ) );
	}
	private static function partner_sns_options(): array {
		$options = array();
		foreach ( Source_Settings::PARTNER_SNS as $sns ) {
			$options[ $sns ] = Source_Settings::source_label( $sns );
		}
		return $options;
	}
	public static function normalize_enabled( $value ): string {
		return '1' === (string) $value ? '1' : '0';
	}
	private static function is_pending_copy( string $key ): bool {
		$saved = get_transient( 'gachireai_pending_copy_' . get_current_user_id() );
		return is_array( $saved ) && isset( $saved[ $key ] );
	}
	public static function migrate_scraping_overrides(): void {
		$service_ids = (array) apply_filters( 'gachireai_scraping_service_ids', array() );
		if ( array() === $service_ids ) {
			return;
		}
		$settings = new Settings();
		$all      = $settings->all();
		if ( array_key_exists( 'scraping_overrides', $all ) ) {
			return;
		}
		$legacy    = $all['common_overrides'] ?? null;
		$used_site = is_array( $legacy ) && in_array( 'scraping', $legacy, true );
		$settings->set( 'scraping_overrides', $used_site ? $service_ids : array() );
	}
}
