<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;
use Tonkatsutei\Gachi_Review_AI\Admin\Screen;
use Tonkatsutei\Gachi_Review_AI\Admin\Site_Setup;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Catalog;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Style_Proposer;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Style_Ajax extends Screen {
	public const ACTION = 'gachireai_propose_image_style';
	public const FIELD = 'gachireai_propose_image_style';
	public function ajax_propose_style(): void {
		$this->guard_ajax( Site_Setup::NONCE_ACTION_SITE_IMAGES );
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は guard_ajax で検証済み。
		$raw  = isset( $_POST[ Site_Setup::IMAGE_KEY ] ) && is_array( $_POST[ Site_Setup::IMAGE_KEY ] )
			? (array) wp_unslash( $_POST[ Site_Setup::IMAGE_KEY ] )
			: array();
		$text = isset( $raw['style_text'] ) ? sanitize_textarea_field( (string) $raw['style_text'] ) : '';
		$keep       = array(
			'style_family' => Image_Catalog::STYLE_CUSTOM,
			'style_text'   => $text,
		);
		$site_setup = new Site_Setup();
		if ( ! Status::capabilities()->is_pro() ) {
			$this->send_form_html(
				fn(): string => $site_setup->render_site_images_form(
					array(),
					$keep,
					array( 'style' => array( $this->message( 'error', esc_html( Status::capabilities()->custom_style_unavailable_message() ) ) ) )
				)
			);
			return;
		}
		try {
			$proposal = ( new Style_Proposer() )->propose();
		} catch ( \Throwable $e ) {
			$this->send_form_html(
				fn(): string => $site_setup->render_site_images_form(
					array(),
					$keep,
					array( 'style' => array( $this->message( 'error', esc_html( $e->getMessage() ) ) ) )
				)
			);
			return;
		}
		$this->send_form_html(
			fn(): string => $site_setup->render_site_images_form(
				array(),
				array(
					'style_family' => Image_Catalog::STYLE_CUSTOM,
					'style_text'   => $proposal,
				),
				array( 'style' => array( $this->message( 'success', esc_html__( '画風の候補を入力欄へ入れました。内容を確認して「保存」を押してください。', GACHIREAI_TEXT_DOMAIN ) ) ) )
			)
		);
	}
}
