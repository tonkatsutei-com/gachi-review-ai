<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;
use Tonkatsutei\Gachi_Review_AI\Admin\Api_Affiliate;
use Tonkatsutei\Gachi_Review_AI\Common\Store as Common_Store;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Clients;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Catalog;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Manager as Image_Manager;
use Tonkatsutei\Gachi_Review_AI\Llm\Llm_Clients;
use Tonkatsutei\Gachi_Review_AI\Policy\Features;
use Tonkatsutei\Gachi_Review_AI\Settings;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Api_Affiliate_Extra {
	private const KEY_JEV = 'jev';
	private const KEY_IMAGE = 'image';
	public static function definitions( string $key ): array {
		if ( self::KEY_JEV === $key ) {
			return self::definitions_judge_reviews();
		}
		if ( self::KEY_IMAGE === $key ) {
			return self::definitions_image();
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
		return array();
	}
	public static function secret_keys( string $key ): array {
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
		return null;
	}
	public static function save( string $key, Api_Affiliate $host ): ?array {
		if ( self::KEY_JEV === $key ) {
			return self::save_jev_form( $host );
		}
		if ( self::KEY_IMAGE === $key ) {
			return self::save_image_form( $host );
		}
		return null;
	}
	public static function test( string $key, array $values ): ?array {
		if ( self::KEY_JEV === $key ) {
			return self::test_jev( $values );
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
		return '';
	}
	public static function description( string $key ): string {
		if ( self::KEY_JEV === $key ) {
			return __( 'レビューを判定する判定AI（Jev）の設定です。判定AI（Jev）を使うと、収集したレビューを「採用・保留・要クリーニング・除外」に自動判定でき、記事に使う素材の品質を保てます（商品に無関係な投稿・別の商品・配送のみの投稿・宣伝目的の投稿などを除外するほか、商品レビューが一部でも含まれる投稿は不要な部分だけを除去して活用します。判定専用AIのため高速・低コスト）。判定AI（Jev）は安価な有料サービスです（利用には Jev（typesafe.ai）のアカウントと API キーが必要です）。必須ではありません（任意設定）。未設定でもレビューの収集・記事生成は行われ、判定だけがスキップされます。ただし、EC・SNS 以外の取得元（Reddit・5ちゃんねる・YouTube・Hacker News・Mastodon）は、判定AI（Jev）を設定しないと他商品や配送など関係ないレビューが混ざるリスクが高まります。', GACHIREAI_TEXT_DOMAIN );
		}
		if ( self::KEY_IMAGE === $key ) {
			return __( "ファビコン・プロフィール画像・アイキャッチなどの生成に使う画像生成AIの設定です。\n画像生成は PRO, BASIC ライセンスのみです（BASIC は一部制限あり）。", GACHIREAI_TEXT_DOMAIN );
		}
		return '';
	}
	public static function is_disabled( string $key ): bool {
		return ( self::KEY_JEV === $key && ! Features::capabilities()->can_judge_reviews() )
			|| ( self::KEY_IMAGE === $key && ! Features::capabilities()->can_generate_image() );
	}
	public static function section_note( string $key ): string {
		if ( self::KEY_JEV === $key && ! Features::capabilities()->can_judge_reviews() ) {
			return esc_html__( 'レビュー判定は PRO, BASIC ライセンスのみ利用できます。', GACHIREAI_TEXT_DOMAIN );
		}
		if ( self::KEY_IMAGE === $key && ! Features::capabilities()->can_generate_image() ) {
			return esc_html__( '画像生成AIは PRO, BASIC ライセンスのみです（FREE は「シンプル（非AI）」の画像生成が使えます）。', GACHIREAI_TEXT_DOMAIN );
		}
		return '';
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
		$disabled = ! Features::capabilities()->can_judge_reviews();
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
		$disabled = ! Features::capabilities()->can_generate_image();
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
}
