<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Free_Upsell_Notice {
	private const PLAN_URL = 'https://gachi-review-ai.tonkatsutei.com';
	public const DISMISS_HOURS = 120;
	public const DISMISS_META_KEY = 'gachireai_free_upsell_dismissed_until';
	public const AJAX_ACTION = 'gachireai_free_upsell_dismiss';
	private const NONCE_ACTION = 'gachireai_free_upsell_dismiss';
	public static function register(): void {
		add_action( 'admin_notices', array( self::class, 'render' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue_script' ) );
	}
	public static function render(): void {
		if ( ! self::is_target_screen() || self::is_dismissed() ) {
			return;
		}
		try {
			$html = ( new Php_Renderer() )->render( 'admin/partials/plan-notice', self::model() );
		} catch ( \RuntimeException $e ) {
			return;
		}
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートが HTML を出力し、値は PHP 側でエスケープ済み。
	}
	public static function enqueue_script(): void {
		if ( ! self::is_target_screen() || self::is_dismissed() ) {
			return;
		}
		$css = GACHIREAI_PLUGIN_DIR . 'assets/css/plan-notice.css';
		if ( is_readable( $css ) ) {
			wp_enqueue_style(
				'gachireai-plan-notice',
				GACHIREAI_PLUGIN_URL . 'assets/css/plan-notice.css',
				array(),
				(string) filemtime( $css )
			);
		}
		$path = GACHIREAI_PLUGIN_DIR . 'assets/js/plan-notice.js';
		if ( ! is_readable( $path ) ) {
			return;
		}
		wp_enqueue_script(
			'gachireai-plan-notice',
			GACHIREAI_PLUGIN_URL . 'assets/js/plan-notice.js',
			array(),
			(string) filemtime( $path ),
			true
		);
		wp_localize_script(
			'gachireai-plan-notice',
			'gachireaiPlanNotice',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'action'  => self::AJAX_ACTION,
				'nonce'   => self::create_nonce(),
				'i18n'    => array(
					'requestFailed' => __( '通信に失敗しました。時間をおいて、もう一度お試しください。', GACHIREAI_TEXT_DOMAIN ),
				),
			)
		);
	}
	public static function create_nonce(): string {
		return wp_create_nonce( self::NONCE_ACTION );
	}
	public static function ajax_dismiss(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error(
				array( 'message' => __( 'この操作を行う権限がありません。', GACHIREAI_TEXT_DOMAIN ) ),
				403
			);
		}
		if ( ! check_ajax_referer( self::NONCE_ACTION, '_wpnonce', false ) ) {
			wp_send_json_error(
				array( 'message' => __( 'セキュリティチェックに失敗しました。画面を再読み込みしてから、もう一度お試しください。', GACHIREAI_TEXT_DOMAIN ) ),
				403
			);
		}
		$until = time() + self::DISMISS_HOURS * HOUR_IN_SECONDS;
		update_user_meta( get_current_user_id(), self::DISMISS_META_KEY, $until );
		wp_send_json_success( array( 'until' => $until ) );
	}
	private static function is_dismissed(): bool {
		if ( ! function_exists( 'get_user_meta' ) ) {
			return false;
		}
		$until = (int) get_user_meta( get_current_user_id(), self::DISMISS_META_KEY, true );
		return $until > time();
	}
	private static function target_screens(): array {
		return array(
			'dashboard',
			'plugins',
			'toplevel_page_' . Tabs::PAGE_SLUG,
		);
	}
	private static function is_target_screen(): bool {
		if ( ! function_exists( 'get_current_screen' ) ) {
			return false;
		}
		$screen = get_current_screen();
		if ( ! $screen instanceof \WP_Screen ) {
			return false;
		}
		return in_array( $screen->id, self::target_screens(), true );
	}
	private static function model(): array {
		return array(
			'plan_message'       => esc_html__( 'ガチレビュー.AI 無料版をご利用中です。全EC・レビュー取得・自動投稿などは、有料版（BASIC / PRO）でご利用いただけます。', GACHIREAI_TEXT_DOMAIN ),
			'plan_url'           => esc_url( self::PLAN_URL ),
			'plan_link_label'    => esc_html__( '有料版を見る', GACHIREAI_TEXT_DOMAIN ),
			'plan_dismiss_label' => esc_html__( '×しばらく表示しない', GACHIREAI_TEXT_DOMAIN ),
			'plan_notice_type'   => 'info',
		);
	}
}
