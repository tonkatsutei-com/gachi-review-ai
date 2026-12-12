<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Affiliate\Connection_Status;
use Tonkatsutei\Gachi_Review_AI\Settings;
final class Ai_Settings_Progress {
	public static function progress_rows( Settings $settings ): array {
		return array(
			array(
				'label'  => __( '判定AI', GACHIREAI_TEXT_DOMAIN ),
				'saved'  => Connection_Status::is_verified( 'jev', $settings ),
				'note'   => self::verified_note( 'jev', __( '未設定ではレビューが判定されません。', GACHIREAI_TEXT_DOMAIN ), $settings ),
				'target' => 'jev',
			),
			array(
				'label'  => __( '画像生成', GACHIREAI_TEXT_DOMAIN ),
				'saved'  => Connection_Status::is_verified( 'image', $settings ),
				'note'   => self::verified_note( 'image', '', $settings ),
				'target' => 'image',
			),
		);
	}
	private static function verified_note( string $group, string $base, Settings $settings ): string {
		if ( Connection_Status::is_revoked( $group, $settings ) ) {
			return Connection_Status::revocation_message();
		}
		return $base;
	}
}
