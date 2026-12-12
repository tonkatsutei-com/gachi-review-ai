<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Admin\Form;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Connection_Status;
use Tonkatsutei\Gachi_Review_AI\Common\Store as Common_Store;
use Tonkatsutei\Gachi_Review_AI\Llm\Llm_Clients;
final class Common_Judge_Settings {
	public static function sections(): array {
		$store = new Common_Store();
		$jev   = $store->jev();
		return array(
			array(
				'id'          => 'jev',
				'label'       => __( '判定AI', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( 'レビューを判定するAIの API キーを設定します。収集したレビューを「採用・保留・要クリーニング・除外」に自動判定でき、記事に使う素材の品質を保てます。必須ではありません（任意設定）。', GACHIREAI_TEXT_DOMAIN ),
				'definitions' => self::definitions(),
				'group'       => 'jev',
				'values'      => $jev,
				'display'     => $jev,
			),
		);
	}
	public static function save( string $section ): ?array {
		if ( 'jev' !== $section ) {
			return null;
		}
		$store = new Common_Store();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し元で検証済み。
		$posted  = isset( $_POST['jev'] ) && is_array( $_POST['jev'] ) ? (array) wp_unslash( $_POST['jev'] ) : array();
		$current = (array) $store->get( 'jev', array() );
		$clean   = ( new Form( self::definitions() ) )->sanitize( $posted, $current );
		$values  = array_replace( $current, $clean );
		$client = Llm_Clients::judge_client( (string) ( $values['api_key'] ?? '' ), (string) ( $values['model'] ?? '' ) );
		$result = ( null !== $client && method_exists( $client, 'test' ) )
			? (array) $client->test()
			: array(
				'type'      => 'warning',
				'message'   => __( 'この機能はご利用いただけません。', GACHIREAI_TEXT_DOMAIN ),
				'connected' => false,
			);
		$type = (string) ( $result['type'] ?? 'saved' );
		$note = (string) ( $result['message'] ?? '' );
		if ( 'error' !== $type ) {
			$store->set( 'jev', $values );
			$connected = ! empty( $result['connected'] ) || 'success' === $type;
			if ( $connected ) {
				Connection_Status::mark_verified( 'jev', $store );
			} else {
				Connection_Status::mark_unverified( 'jev', $store );
			}
		}
		return array(
			'type' => $type,
			'note' => $note,
		);
	}
	private static function definitions(): array {
		return array(
			'api_key' => array(
				'label'       => __( 'APIキー', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 500,
				'description' => __( 'レビュー判定AIの API キーです（任意設定）。', GACHIREAI_TEXT_DOMAIN ),
			),
			'model'   => array(
				'label'       => __( 'モデル', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'description' => __( '空欄なら既定モデル（jev-latest）を使います。', GACHIREAI_TEXT_DOMAIN ),
			),
		);
	}
}
