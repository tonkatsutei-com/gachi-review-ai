<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Affiliate\Connection_Status;
use Tonkatsutei\Gachi_Review_AI\Admin\Form;
use Tonkatsutei\Gachi_Review_AI\Common\Store as Common_Store;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Clients;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Catalog;
use Tonkatsutei\Gachi_Review_AI\Settings;
final class Common_Image_Settings {
	public static function sections(): array {
		$store = new Common_Store();
		$image = $store->image();
		return array(
			array(
				'id'          => 'image',
				'label'       => __( '画像生成AI', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( 'ファビコン・プロフィール画像・アイキャッチなどの生成に使う画像生成AIの API キーを設定します。', GACHIREAI_TEXT_DOMAIN ),
				'definitions' => self::definitions(),
				'group'       => 'image',
				'values'      => $image,
				'display'     => $image,
			),
		);
	}
	public static function save( string $section ): ?array {
		if ( 'image' !== $section ) {
			return null;
		}
		$store = new Common_Store();
		$prepared = self::prepare( $store );
		$note = '';
		$type = 'saved';
		try {
			$provider = Image_Clients::manager_provider( $prepared['test'], (string) ( $prepared['test']['api_key'] ?? '' ) );
			$result   = Image_Clients::manager_test( $provider );
			$note     = (string) ( $result['message'] ?? '' );
			$type     = (string) ( $result['type'] ?? 'saved' );
		} catch ( \Throwable $e ) {
			$note = $e->getMessage();
			$type = 'error';
		}
		if ( 'error' !== $type ) {
			$store->set( 'image', $prepared['save'] );
			if ( '' !== $store->image_api_key( $prepared['test'] ) ) {
				Connection_Status::mark_verified( 'image', $store );
			} else {
				Connection_Status::mark_unverified( 'image', $store );
			}
		}
		return array(
			'type' => $type,
			'note' => $note,
		);
	}
	private static function definitions(): array {
		return array(
			'provider'   => array(
				'label'   => __( '使用するAI', GACHIREAI_TEXT_DOMAIN ),
				'type'    => 'select',
				'options' => Catalog::provider_choices(),
				'default' => Catalog::CLOUDFLARE,
			),
			'account_id' => array(
				'label'       => __( 'アカウントID', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'description' => __( 'Cloudflare Workers AI を使うときのアカウント ID です。', GACHIREAI_TEXT_DOMAIN ),
			),
			'api_key'    => array(
				'label'       => __( 'APIキー', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 500,
				'description' => __( '画像の生成に使う API キーです。', GACHIREAI_TEXT_DOMAIN ),
			),
			'model'      => array(
				'label'       => __( 'モデル', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'description' => __( '空欄ならプロバイダーの既定モデルを使います。', GACHIREAI_TEXT_DOMAIN ),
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
	private static function prepare( Common_Store $store ): array {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し元で検証済み。
		$posted  = isset( $_POST['image'] ) && is_array( $_POST['image'] ) ? (array) wp_unslash( $_POST['image'] ) : array();
		$current = $store->image();
		$clean   = ( new Form( self::definitions() ) )->sanitize( $posted, $current );
		return array(
			'save' => array_replace( (array) $store->get( 'image', array() ), $clean ),
			'test' => array_replace( $current, $clean ),
		);
	}
}
