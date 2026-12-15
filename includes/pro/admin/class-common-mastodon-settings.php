<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Admin\Form;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Connection_Status;
use Tonkatsutei\Gachi_Review_AI\Common\Store as Common_Store;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Mastodon\Mastodon_Client;
final class Common_Mastodon_Settings {
	public static function sections(): array {
		$store    = new Common_Store();
		$mastodon = (array) $store->get( 'mastodon', array() );
		return array(
			array(
				'id'          => 'mastodon',
				'label'       => __( 'Mastodon', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( 'Mastodon の接続設定です。', GACHIREAI_TEXT_DOMAIN ),
				'definitions' => self::definitions(),
				'group'       => 'mastodon',
				'values'      => $mastodon,
				'display'     => $mastodon,
			),
		);
	}
	public static function save( string $section ): ?array {
		if ( 'mastodon' !== $section ) {
			return null;
		}
		$store = new Common_Store();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し元で検証済み。
		$posted  = isset( $_POST['mastodon'] ) && is_array( $_POST['mastodon'] ) ? (array) wp_unslash( $_POST['mastodon'] ) : array();
		$current = (array) $store->get( 'mastodon', array() );
		$clean   = ( new Form( self::definitions() ) )->sanitize( $posted, $current );
		$values  = array_replace( $current, $clean );
		$result = ( new Mastodon_Client() )->test(
			(string) ( $values['instance'] ?? '' ),
			(string) ( $values['token'] ?? '' )
		);
		$type = (string) ( $result['type'] ?? 'saved' );
		$note = (string) ( $result['message'] ?? '' );
		if ( 'error' !== $type ) {
			$store->set( 'mastodon', $values );
			$connected = ! empty( $result['connected'] ) || 'success' === $type;
			if ( $connected ) {
				Connection_Status::mark_verified( 'mastodon', $store );
			} else {
				Connection_Status::mark_unverified( 'mastodon', $store );
			}
		}
		return array(
			'type' => $type,
			'note' => $note,
		);
	}
	private static function definitions(): array {
		return array(
			'instance' => array(
				'label'       => __( 'インスタンス', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'placeholder' => 'mastodon.social',
				'description' => __( '接続先のインスタンス（例: mastodon.social）です。', GACHIREAI_TEXT_DOMAIN ),
			),
			'token'    => array(
				'label'       => __( 'アクセストークン', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 500,
				'description' => __( 'read:search スコープのユーザートークンです。', GACHIREAI_TEXT_DOMAIN ),
			),
		);
	}
}
