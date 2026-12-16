<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks;
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Network_Notice {
	public static function should_show(): bool {
		return is_multisite() && ! (bool) apply_filters( 'gachireai_multisite_allowed', false );
	}
	public static function render(): void {
		if ( ! self::should_show() ) {
			return;
		}
		if ( ! function_exists( 'current_user_can' ) || ! current_user_can( 'manage_network' ) ) {
			return;
		}
		$text = (string) apply_filters( 'gachireai_multisite_notice_text', '' );
		if ( '' === $text ) {
			return;
		}
		try {
			$html = ( new Php_Renderer() )->render(
				'admin/partials/notice',
				array(
					'type' => 'warning',
					'text' => esc_html( $text ),
				)
			);
		} catch ( \RuntimeException $e ) {
			return;
		}
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}