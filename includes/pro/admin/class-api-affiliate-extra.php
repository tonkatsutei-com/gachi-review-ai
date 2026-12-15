<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;
use Tonkatsutei\Gachi_Review_AI\Admin\Api_Affiliate;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Ec_Definition;
use Tonkatsutei\Gachi_Review_AI\Common\Store as Common_Store;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Clients;
use Tonkatsutei\Gachi_Review_AI\Pro\Affiliate\Amazon_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Affiliate\Yahoo_Client;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Catalog;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Manager as Image_Manager;
use Tonkatsutei\Gachi_Review_AI\Llm\Llm_Clients;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Settings;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Api_Affiliate_Extra {
	private const KEY_JEV = 'jev';
	private const KEY_IMAGE = 'image';
	private const KEY_AMAZON = 'amazon';
	private const KEY_YAHOO = 'yahoo';
	private const EXCLUSIVE_GROUP_AMAZON = 'amazon-backend';
	public const ACTIONS = array(
		self::KEY_JEV    => 'save_jev',
		self::KEY_IMAGE  => 'save_image_ai',
		self::KEY_AMAZON => 'save_amazon',
		self::KEY_YAHOO  => 'save_yahoo',
	);
	public const AJAX_ACTIONS = array(
		self::KEY_JEV    => 'gachireai_save_jev',
		self::KEY_IMAGE  => 'gachireai_save_image_ai',
		self::KEY_AMAZON => 'gachireai_save_amazon',
		self::KEY_YAHOO  => 'gachireai_save_yahoo',
	);
	public static function actions(): array {
		return self::ACTIONS;
	}
	public static function ajax_actions(): array {
		return self::AJAX_ACTIONS;
	}
	public static function form_keys( string $tab ): array {
		$keys = array();
		if ( Api_Affiliate::TAB_ASP === $tab ) {
			$keys[] = self::KEY_AMAZON;
			$keys[] = self::KEY_YAHOO;
			return $keys;
		}
		if ( Llm_Clients::is_available( Llm_Clients::ROLE_JUDGE_CLIENT ) ) {
			$keys[] = self::KEY_JEV;
		}
		if ( Image_Clients::is_available( Image_Clients::ROLE_MANAGER ) ) {
			$keys[] = self::KEY_IMAGE;
		}
		return $keys;
	}
	public static function tab_of( string $key ): string {
		if ( in_array( $key, array( self::KEY_AMAZON, self::KEY_YAHOO ), true ) ) {
			return Api_Affiliate::TAB_ASP;
		}
		if ( in_array( $key, array( self::KEY_JEV, self::KEY_IMAGE ), true ) ) {
			return Api_Affiliate::TAB_LLM;
		}
		return '';
	}
	public static function is_implemented( string $key ): bool {
		return array_key_exists( $key, self::ACTIONS );
	}
	public static function definitions( string $key ): array {
		if ( self::KEY_JEV === $key ) {
			return self::definitions_judge_reviews();
		}
		if ( self::KEY_IMAGE === $key ) {
			return self::definitions_image();
		}
		if ( self::KEY_AMAZON === $key ) {
			return self::definitions_amazon();
		}
		if ( self::KEY_YAHOO === $key ) {
			return self::definitions_yahoo();
		}
		return array();
	}
	public static function field_keys( string $key ): array {
		if ( self::KEY_JEV === $key ) {
			return array( 'engine', 'api_key', 'model' );
		}
		if ( self::KEY_IMAGE === $key ) {
			return array( 'provider', 'account_id', 'api_key', 'reuse_llm', 'model', 'steps', 'fail_behavior' );
		}
		if ( self::KEY_AMAZON === $key ) {
			return array(
				Ec_Definition::AMAZON_USE_FREE_CREATORS,
				Ec_Definition::AMAZON_USE_CREATORS,
				Ec_Definition::AMAZON_CLIENT_ID,
				Ec_Definition::AMAZON_CLIENT_SECRET,
				Ec_Definition::AMAZON_VERSION,
				'partner_tag',
			);
		}
		if ( self::KEY_YAHOO === $key ) {
			return array( 'client_id', 'affiliate_code' );
		}
		return array();
	}
	public static function secret_keys( string $key ): array {
		if ( self::KEY_AMAZON === $key ) {
			return array( Ec_Definition::AMAZON_CLIENT_SECRET );
		}
		return in_array( $key, array( self::KEY_JEV, self::KEY_IMAGE ), true ) ? array( 'api_key' ) : array();
	}
	public static function stored_values( string $key, Settings $store ): ?array {
		if ( self::KEY_JEV === $key ) {
			$jev           = $store->jev();
			$jev['engine'] = 'jev';
			return $jev;
		}
		if ( self::KEY_IMAGE === $key ) {
			return $store->image();
		}
		if ( self::KEY_AMAZON === $key ) {
			$values = (array) $store->get( self::KEY_AMAZON, array() );
			if ( ! isset( $values[ Ec_Definition::AMAZON_USE_FREE_CREATORS ] ) && ! isset( $values[ Ec_Definition::AMAZON_USE_CREATORS ] ) ) {
				$values[ Ec_Definition::AMAZON_USE_FREE_CREATORS ] = '1';
			}
			return $values;
		}
		if ( self::KEY_YAHOO === $key ) {
			return (array) $store->get( self::KEY_YAHOO, array() );
		}
		return null;
	}
	public static function save( string $key, Api_Affiliate $host ): ?array {
		if ( self::KEY_JEV === $key ) {
			return self::save_jev_form( $host );
		}
		if ( self::KEY_IMAGE === $key ) {
			return self::save_image_form( $host );
		}
		if ( self::KEY_AMAZON === $key ) {
			return self::save_amazon_form( $host );
		}
		if ( self::KEY_YAHOO === $key ) {
			return self::save_yahoo_form( $host );
		}
		return null;
	}
	public static function test( string $key, array $values, array $posted = array() ): ?array {
		if ( self::KEY_JEV === $key ) {
			return self::test_jev( $values );
		}
		if ( self::KEY_AMAZON === $key ) {
			return (array) ( new Amazon_Client() )->test( $values );
		}
		if ( self::KEY_YAHOO === $key ) {
			return self::test_yahoo( $values, $posted );
		}
		return null;
	}
	public static function title( string $key ): string {
		if ( self::KEY_JEV === $key ) {
			return __( '判定AI', GACHIREAI_TEXT_DOMAIN );
		}
		if ( self::KEY_IMAGE === $key ) {
			return __( '画像生成AI', GACHIREAI_TEXT_DOMAIN );
		}
		if ( self::KEY_AMAZON === $key ) {
			return __( 'Amazon', GACHIREAI_TEXT_DOMAIN );
		}
		if ( self::KEY_YAHOO === $key ) {
			return __( 'Yahoo!ショッピング', GACHIREAI_TEXT_DOMAIN );
		}
		return '';
	}
	public static function description( string $key ): string {
		if ( self::KEY_JEV === $key ) {
			return __( 'レビューを判定する判定AI（Jev）の設定です。判定AI（Jev）を使うと、収集したレビューを「採用・保留・要クリーニング・除外」に自動判定でき、記事に使う素材の品質を保てます（商品に無関係な投稿・別の商品・配送のみの投稿・宣伝目的の投稿などを除外するほか、商品レビューが一部でも含まれる投稿は不要な部分だけを除去して活用します。判定専用AIのため高速・低コスト）。判定AI（Jev）は安価な有料サービスです（利用には Jev（typesafe.ai）のアカウントと API キーが必要です）。必須ではありません（任意設定）。未設定でもレビューの収集・記事生成は行われ、判定だけがスキップされます。ただし、EC・SNS 以外の取得元（Reddit・5ちゃんねる・YouTube・Hacker News・Mastodon）は、判定AI（Jev）を設定しないと他商品や配送など関係ないレビューが混ざるリスクが高まります。', GACHIREAI_TEXT_DOMAIN );
		}
		if ( self::KEY_IMAGE === $key ) {
			return __( "ファビコン・プロフィール画像・アイキャッチなどの生成に使う画像生成AIの設定です。\n画像生成は PRO, BASIC ライセンスのみです（BASIC は一部制限あり）。", GACHIREAI_TEXT_DOMAIN );
		}
		if ( self::KEY_AMAZON === $key ) {
			return __( 'Amazon の商品データの取得方法を選びます。', GACHIREAI_TEXT_DOMAIN );
		}
		if ( self::KEY_YAHOO === $key ) {
			return __( "Yahoo!ショッピング の設定です。\n1キーあたりの利用上限の目安: 50,000リクエスト/日、1クエリー/秒", GACHIREAI_TEXT_DOMAIN );
		}
		return '';
	}
	public static function is_disabled( string $key ): bool {
		return ( self::KEY_JEV === $key && ! Status::capabilities()->can_judge_reviews() )
			|| ( self::KEY_IMAGE === $key && ! Status::capabilities()->can_generate_image() );
	}
	public static function section_note( string $key ): string {
		if ( self::KEY_JEV === $key && ! Status::capabilities()->can_judge_reviews() ) {
			return esc_html__( 'レビュー判定は PRO, BASIC ライセンスのみ利用できます。', GACHIREAI_TEXT_DOMAIN );
		}
		if ( self::KEY_IMAGE === $key && ! Status::capabilities()->can_generate_image() ) {
			return esc_html__( '画像生成AIは PRO, BASIC ライセンスのみです（FREE は「シンプル（非AI）」の画像生成が使えます）。', GACHIREAI_TEXT_DOMAIN );
		}
		return '';
	}
	public static function block_definitions( string $key ): array {
		if ( self::KEY_AMAZON !== $key ) {
			return array();
		}
		return array(
			array(
				'title' => __( 'API設定', GACHIREAI_TEXT_DOMAIN ),
				'keys'  => array(
					Ec_Definition::AMAZON_USE_FREE_CREATORS,
					Ec_Definition::AMAZON_USE_CREATORS,
					Ec_Definition::AMAZON_CLIENT_ID,
					Ec_Definition::AMAZON_CLIENT_SECRET,
					Ec_Definition::AMAZON_VERSION,
				),
			),
			array(
				'title' => __( 'アフィリエイト設定', GACHIREAI_TEXT_DOMAIN ),
				'keys'  => array( 'partner_tag' ),
			),
		);
	}
	public static function display_values( string $key, array $values ): array {
		if ( self::KEY_AMAZON === $key ) {
			$values[ Ec_Definition::AMAZON_VERSION ] = Amazon_Client::normalize_version();
		}
		return $values;
	}
	private static function save_jev_form( Api_Affiliate $host ): array {
		$settings = new Settings();
		$posted   = $host->extra_posted( self::KEY_JEV );
		$current = $host->extra_use_common() ? ( new Common_Store() )->jev() : $settings->jev();
		$source  = $host->extra_use_common() ? $current : $posted;
		$clean   = $host->extra_form( self::KEY_JEV )->sanitize( $source, $current );
		$entry = array(
			'api_key' => (string) ( $clean['api_key'] ?? '' ),
			'model'   => (string) ( $clean['model'] ?? '' ),
		);
		$test = self::test_jev( $entry );
		if ( 'error' === $test['type'] ) {
			return array(
				'test'  => $test,
				'saved' => false,
			);
		}
		if ( ! $host->extra_use_common() ) {
			if ( '' === $entry['api_key'] && '' === $entry['model'] ) {
				$settings->remove( self::KEY_JEV );
			} else {
				$settings->set( self::KEY_JEV, $entry );
			}
		}
		$host->extra_record_verified( self::KEY_JEV, ! empty( $test['connected'] ), $settings );
		return array(
			'test'  => $test,
			'saved' => true,
		);
	}
	private static function test_jev( array $values ): array {
		$client = Llm_Clients::judge_client(
			(string) ( $values['api_key'] ?? '' ),
			(string) ( $values['model'] ?? '' )
		);
		if ( null === $client || ! method_exists( $client, 'test' ) ) {
			return array(
				'type'      => 'warning',
				'message'   => __( '判定AI（Jev）は有料版でご利用いただけます。', GACHIREAI_TEXT_DOMAIN ),
				'connected' => false,
			);
		}
		return (array) $client->test();
	}
	private static function save_image_form( Api_Affiliate $host ): array {
		$settings = new Settings();
		$posted   = $host->extra_posted( self::KEY_IMAGE );
		$form     = $host->extra_form( self::KEY_IMAGE );
		$current = $host->extra_use_common() ? ( new Common_Store() )->image() : $settings->image();
		$source  = $host->extra_use_common() ? $current : $posted;
		$clean   = $form->sanitize( $source, $current );
		$candidate = array_merge( $current, $clean );
		if ( '1' === (string) ( $candidate['reuse_llm'] ?? '' ) && '' === trim( (string) ( $posted['api_key'] ?? '' ) ) ) {
			$candidate['api_key'] = '';
		}
		$candidate['provider']   = (string) ( $candidate['provider'] ?? Catalog::CLOUDFLARE );
		$candidate['account_id'] = trim( (string) ( $candidate['account_id'] ?? '' ) );
		$model                   = trim( (string) ( $candidate['model'] ?? '' ) );
		$candidate['model']      = '' === $model ? '' : Catalog::normalize_model( $candidate['provider'], $model );
		$key = $settings->image_api_key( $candidate );
		if ( '' === $key ) {
			$test = array(
				'type'    => 'error',
				'message' => __( 'API キー（または AI設定の同じプロバイダーのキー）を設定してください。', GACHIREAI_TEXT_DOMAIN ),
			);
		} elseif ( Catalog::CLOUDFLARE === $candidate['provider'] && 1 !== preg_match( '/^[a-f0-9]{32}$/i', $candidate['account_id'] ) ) {
			$test = array(
				'type'    => 'error',
				'message' => __( 'Cloudflare の Account ID（32桁の16進）を入力してください。', GACHIREAI_TEXT_DOMAIN ),
			);
		} else {
			try {
				$test = Image_Manager::test( Image_Manager::provider( $candidate, $key ) );
			} catch ( \Throwable $e ) {
				$test = array(
					'type'    => 'error',
					'message' => $e->getMessage(),
				);
			}
		}
		if ( 'error' === (string) $test['type'] ) {
			return array(
				'test'  => $test,
				'saved' => false,
			);
		}
		if ( ! $host->extra_use_common() ) {
			$settings->set( self::KEY_IMAGE, $candidate );
		}
		$host->extra_record_verified( self::KEY_IMAGE, 'error' !== (string) $test['type'] && '' !== $key, $settings );
		return array(
			'test'  => $test,
			'saved' => true,
		);
	}
	private static function definitions_judge_reviews(): array {
		$disabled = ! Status::capabilities()->can_judge_reviews();
		return array(
			'engine'  => array(
				'label'       => __( '使用するAI', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'radio',
				'options'     => array( 'jev' => 'Jev' ),
				'default'     => 'jev',
				'disabled'    => $disabled ? array( 'jev' ) : array(),
				'description' => __( 'レビュー判定は PRO, BASIC ライセンスのみです。', GACHIREAI_TEXT_DOMAIN ),
			),
			'api_key' => array(
				'label'          => __( 'API キー', GACHIREAI_TEXT_DOMAIN ),
				'type'           => 'text',
				'max'            => 200,
				'field_disabled' => $disabled,
				'description'    => __( '判定AI（Jev）は安価な有料サービスです（任意設定）。API キーは Jev（typesafe.ai）で取得してください。未設定でもレビューの収集・記事生成は行われますが、EC・SNS 以外の取得元は他商品や配送など関係ないレビューが混ざるリスクが高まります。', GACHIREAI_TEXT_DOMAIN ),
			),
			'model'   => array(
				'label'          => __( 'モデル', GACHIREAI_TEXT_DOMAIN ),
				'type'           => 'datalist',
				'max'            => 100,
				'options'        => Llm_Clients::judge_model_choices(),
				'placeholder'    => Llm_Clients::JUDGE_DEFAULT_MODEL(),
				'field_disabled' => $disabled,
				'description'    => sprintf(
					/* translators: %s: 既定モデル */
					__( '空欄なら既定モデル（%s）を使います。', GACHIREAI_TEXT_DOMAIN ),
					Llm_Clients::JUDGE_DEFAULT_MODEL()
				),
			),
		);
	}
	private static function definitions_image(): array {
		$defaults = array();
		foreach ( array_keys( Catalog::providers() ) as $provider ) {
			$defaults[] = Catalog::default_model( (string) $provider );
		}
		$disabled = ! Status::capabilities()->can_generate_image();
		return array(
			'provider'      => array(
				'label'       => __( '使用するAI', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'radio',
				'options'     => Catalog::provider_choices(),
				'default'     => Catalog::CLOUDFLARE,
				'driver'      => 'image_provider',
				'disabled'    => $disabled ? array_keys( Catalog::provider_choices() ) : array(),
				'description' => __( '選択したAIを使って画像を生成します。', GACHIREAI_TEXT_DOMAIN ),
			),
			'account_id'    => array(
				'label'          => __( 'Account ID（Cloudflare）', GACHIREAI_TEXT_DOMAIN ),
				'type'           => 'text',
				'max'            => 64,
				'field_disabled' => $disabled,
				'row_depends'    => array(
					'on'     => 'image_provider',
					'values' => array( Catalog::CLOUDFLARE ),
				),
				'description'    => __( 'Cloudflare の Account ID（32 桁）です。', GACHIREAI_TEXT_DOMAIN ),
			),
			'api_key'       => array(
				'label'           => __( 'API キー / API トークン', GACHIREAI_TEXT_DOMAIN ),
				'type'            => 'text',
				'max'             => 300,
				'field_disabled'  => $disabled,
				'description'     => __( '画像の生成に使う API キー（トークン）です。', GACHIREAI_TEXT_DOMAIN ),
				'option_depends'  => 'image_provider',
				'ec_descriptions' => array(
					Catalog::CLOUDFLARE => array(
						'text'  => __( 'Cloudflare は「Workers AI: Read」権限が必要です。', GACHIREAI_TEXT_DOMAIN ),
						'class' => 'gachireai-field__warning',
					),
				),
			),
			'reuse_llm'     => array(
				'label'       => __( 'AI設定のキーを使う', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'checkbox',
				'options'     => array( '1' => __( '同じプロバイダーの API キーを AI設定から流用する', GACHIREAI_TEXT_DOMAIN ) ),
				'disabled'    => $disabled ? array( '1' ) : array(),
				'row_depends' => array(
					'on'     => 'image_provider',
					'values' => array( Catalog::GOOGLE, Catalog::OPENAI ),
				),
				'description' => __( '画像生成APIキーが空のとき、文章生成AIキーを使います。', GACHIREAI_TEXT_DOMAIN ),
			),
			'model'         => array(
				'label'          => __( 'モデル', GACHIREAI_TEXT_DOMAIN ),
				'type'           => 'datalist',
				'options'        => Catalog::all_models(),
				'max'            => 200,
				'field_disabled' => $disabled,
				'placeholder'    => implode( ' / ', $defaults ),
				'description'    => __( '空欄なら既定モデルを使います。', GACHIREAI_TEXT_DOMAIN ),
			),
			'steps'         => array(
				'label'          => __( 'ステップ数（Cloudflare）', GACHIREAI_TEXT_DOMAIN ),
				'type'           => 'number',
				'min'            => 1,
				'max'            => 8,
				'step'           => 1,
				'default'        => 4,
				'field_disabled' => $disabled,
				'row_depends'    => array(
					'on'     => 'image_provider',
					'values' => array( Catalog::CLOUDFLARE ),
				),
				'description'    => __( '増やすと品質が上がりますが、生成時間と料金も増えます。', GACHIREAI_TEXT_DOMAIN ),
			),
			'fail_behavior' => array(
				'label'       => __( '生成に失敗した時', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'radio',
				'options'     => array(
					Settings::IMAGE_FAIL_ABORT    => __( '以降の処理を中断', GACHIREAI_TEXT_DOMAIN ),
					Settings::IMAGE_FAIL_CONTINUE => __( '以降の処理を続行（手動で画像生成をやり直す）', GACHIREAI_TEXT_DOMAIN ),
				),
				'default'     => Settings::IMAGE_FAIL_ABORT,
				'description' => __( '自動サイト生成・自動記事生成など、複数の処理を一連で実行している途中で画像生成に失敗したときの以降の動作です。', GACHIREAI_TEXT_DOMAIN ),
			),
		);
	}
	private static function save_amazon_form( Api_Affiliate $host ): array {
		$settings = new Settings();
		$posted   = $host->extra_posted( self::KEY_AMAZON );
		$current = $host->extra_use_common()
			? (array) ( new Common_Store() )->get( self::KEY_AMAZON, array() )
			: (array) $settings->get( self::KEY_AMAZON, array() );
		$source = $host->extra_use_common() ? $current : $posted;
		$clean  = self::normalize_amazon_backend( $host->extra_form( self::KEY_AMAZON )->sanitize( $source, $current ) );
		$test  = self::test_amazon( $clean );
		$saved = 'error' !== (string) $test['type'];
		if ( $saved ) {
			if ( ! $host->extra_use_common() ) {
				$settings->set( self::KEY_AMAZON, array_merge( $current, $clean ) );
			}
			$host->extra_record_verified( self::KEY_AMAZON, ! empty( $test['connected'] ), $settings );
		}
		return array(
			'test'  => $test,
			'saved' => $saved,
		);
	}
	private static function save_yahoo_form( Api_Affiliate $host ): array {
		$settings = new Settings();
		$posted   = $host->extra_posted( self::KEY_YAHOO );
		$current = $host->extra_use_common()
			? (array) ( new Common_Store() )->get( self::KEY_YAHOO, array() )
			: (array) $settings->get( self::KEY_YAHOO, array() );
		unset( $current['affiliate_id'] );
		$source = $host->extra_use_common() ? $current : $posted;
		$clean  = $host->extra_form( self::KEY_YAHOO )->sanitize( $source, $current );
		$test  = self::test_yahoo( $clean, $source );
		$saved = 'error' !== (string) $test['type'];
		if ( $saved ) {
			if ( ! $host->extra_use_common() ) {
				$settings->set( self::KEY_YAHOO, array_merge( $current, $clean ) );
			}
			$host->extra_record_verified( self::KEY_YAHOO, ! empty( $test['connected'] ), $settings );
		}
		return array(
			'test'  => $test,
			'saved' => $saved,
		);
	}
	private static function normalize_amazon_backend( array $clean ): array {
		$free = ! empty( $clean[ Ec_Definition::AMAZON_USE_FREE_CREATORS ] );
		if ( $free && empty( $clean[ Ec_Definition::AMAZON_USE_CREATORS ] ) ) {
			$clean[ Ec_Definition::AMAZON_USE_FREE_CREATORS ] = '1';
			$clean[ Ec_Definition::AMAZON_USE_CREATORS ]      = '';
			return $clean;
		}
		$clean[ Ec_Definition::AMAZON_USE_FREE_CREATORS ] = '';
		$clean[ Ec_Definition::AMAZON_USE_CREATORS ]      = '1';
		return $clean;
	}
	private static function test_amazon( array $values ): array {
		return (array) ( new Amazon_Client() )->test( $values );
	}
	private static function test_yahoo( array $values, array $posted = array() ): array {
		return (array) ( new Yahoo_Client() )->test( $values, $posted );
	}
	private static function definitions_amazon(): array {
		$free_amzn_disabled = ! Amazon_Client::free_amzn_has_usable_service();
		$definitions = array(
			Ec_Definition::AMAZON_USE_FREE_CREATORS => array(
				'label'           => __( 'Free AMZN Creators API', GACHIREAI_TEXT_DOMAIN ),
				'type'            => 'checkbox',
				'options'         => array( '1' => __( '使用する', GACHIREAI_TEXT_DOMAIN ) ),
				'exclusive'       => true,
				'exclusive_group' => self::EXCLUSIVE_GROUP_AMAZON,
				'disabled'        => $free_amzn_disabled ? array( '1' ) : array(),
				'description'     => __( 'Amazon公式APIをまだ使えない方はこちらをご利用ください。先に連携サービスの設定が必要です。[AMZN]が付いているサービスを最低一つ有効にすることでチェックできるようになります。', GACHIREAI_TEXT_DOMAIN ),
			),
			'partner_tag' => array(
				'label'       => __( 'パートナータグ（アソシエイトタグ）', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 100,
				'description' => __( 'アソシエイトのトラッキング ID（例: example-22）です。メインECに選ぶにも、検索ボタンを出すのにも必要です。※パートナータグの正しさは接続テストでは検証できません。', GACHIREAI_TEXT_DOMAIN ),
			),
		);
		$definitions[ Ec_Definition::AMAZON_USE_CREATORS ] = array(
			'label'           => __( 'Creators API', GACHIREAI_TEXT_DOMAIN ),
			'type'            => 'checkbox',
			'options'         => array( '1' => __( '使用する', GACHIREAI_TEXT_DOMAIN ) ),
			'exclusive'       => true,
			'exclusive_group' => self::EXCLUSIVE_GROUP_AMAZON,
			'description'     => __( 'Amazon公式API Creators API（旧 PA-API 5.0 の後継）を使います。', GACHIREAI_TEXT_DOMAIN ),
		);
		$definitions[ Ec_Definition::AMAZON_CLIENT_ID ] = array(
			'label'       => __( 'Credential ID', GACHIREAI_TEXT_DOMAIN ),
			'type'        => 'text',
			'max'         => 200,
			'description' => __( 'Amazon アソシエイトの「CreatorsAPI」タブで作成した資格情報の ID です。メインECに選ぶには（Credential Secret と合わせて）必要です。接続テストで正しさを検証できます。', GACHIREAI_TEXT_DOMAIN ),
		);
		$definitions[ Ec_Definition::AMAZON_CLIENT_SECRET ] = array(
			'label'       => __( 'Credential Secret', GACHIREAI_TEXT_DOMAIN ),
			'type'        => 'text',
			'max'         => 200,
			'description' => __( 'Credential ID と対になる秘密の値です。メインECに選ぶには（Credential ID と合わせて）必要です。接続テストで正しさを検証できます。', GACHIREAI_TEXT_DOMAIN ),
		);
		$definitions[ Ec_Definition::AMAZON_VERSION ] = array(
			'label'       => __( 'Credential version', GACHIREAI_TEXT_DOMAIN ),
			'type'        => 'select',
			'options'     => Amazon_Client::version_options(),
			'default'     => '3.3',
			'description' => __( '資格情報の作成時に割り当てられた version です（Amazon.co.jp は 3.3 固定）。', GACHIREAI_TEXT_DOMAIN ),
		);
		return $definitions;
	}
	private static function definitions_yahoo(): array {
		return array(
			'client_id'      => array(
				'label'       => __( 'Client ID（アプリケーションID）', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'description' => __( 'Yahoo!デベロッパーネットワークで発行した Client ID です（ショッピングAPI の利用権限が必要）。メインECに選ぶには（アフィリエイトコードと合わせて）必要です。接続テストで正しさを検証できます。', GACHIREAI_TEXT_DOMAIN ),
			),
			'affiliate_code' => array(
				'label'       => __( 'アフィリエイトコード（バリューコマース）', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'textarea',
				'rows'        => 3,
				'max'         => 300,
				'normalize'   => static function ( $value ): string {
					return Yahoo_Client::extract_affiliate_url( (string) $value );
				},
				'description' => __( 'バリューコマースの「自由テキストリンク」の HTML をそのまま貼り付けます。メインECに選ぶにも、検索ボタンを出すのにも必要です（sid 単体では動きません）。※アフィリエイトコードの正しさは接続テストでは検証できません（商品URLがアフィリエイトURLに置き換わるかまでは確認します）。', GACHIREAI_TEXT_DOMAIN ),
			),
		);
	}
}
