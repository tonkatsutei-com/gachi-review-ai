<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;
use Tonkatsutei\Gachi_Review_AI\Admin\Tabs;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Plan_Notice {
	private const PLAN_URL = 'https://gachi-review-ai.tonkatsutei.com/#pricing';
	private const RESUBSCRIBE_URL = 'https://tonkatsutei.com/ent/e/pVWkVKUiSFmMkpRu/';
	public const DISMISS_HOURS = 120;
	public const DISMISS_META_KEY = 'gachireai_plan_notice_dismissed_until';
	public const AJAX_ACTION = 'gachireai_plan_notice_dismiss';
	private const NONCE_ACTION = 'gachireai_plan_notice_dismiss';
	public static function register(): void {
		add_action( 'admin_notices', array( self::class, 'render' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue_script' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue_banner_style' ) );
		add_action( 'admin_notices', array( self::class, 'render_banner' ) );
		add_action( 'enqueue_block_editor_assets', array( self::class, 'enqueue_editor_script' ) );
	}
	public static function render(): void {
		if ( ! self::is_target_screen() || self::is_dismissed() ) {
			return;
		}
		$model = self::model();
		if ( null === $model ) {
			return;
		}
		try {
			$html = ( new Php_Renderer() )->render( 'admin/partials/plan-notice', $model );
		} catch ( \RuntimeException $e ) {
			return;
		}
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートが HTML を出力し、値は PHP 側でエスケープ済み。
	}
	public static function enqueue_script(): void {
		if ( ! self::is_target_screen() || self::is_dismissed() || null === self::model() ) {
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
	public static function render_banner(): void {
		if ( ! self::is_editor_screen() || self::is_block_editor_screen() ) {
			return;
		}
		$html = self::banner_html();
		if ( '' === $html ) {
			return;
		}
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートが HTML を出力し、値は PHP 側でエスケープ済み。
	}
	public static function enqueue_banner_style(): void {
		if ( ! self::is_editor_screen() ) {
			return;
		}
		$path = GACHIREAI_PLUGIN_DIR . 'assets/css/plan-banner.css';
		if ( ! is_readable( $path ) ) {
			return;
		}
		wp_enqueue_style(
			'gachireai-plan-banner',
			GACHIREAI_PLUGIN_URL . 'assets/css/plan-banner.css',
			array(),
			(string) filemtime( $path )
		);
	}
	public static function enqueue_editor_script(): void {
		if ( ! self::is_editor_screen() || ! self::is_block_editor_screen() ) {
			return;
		}
		$data = self::editor_notice_data();
		if ( array() === $data ) {
			return;
		}
		$path = GACHIREAI_PLUGIN_DIR . 'assets/js/plan-banner-notice.js';
		if ( ! is_readable( $path ) ) {
			return;
		}
		wp_enqueue_script(
			'gachireai-plan-banner-notice',
			GACHIREAI_PLUGIN_URL . 'assets/js/plan-banner-notice.js',
			array( 'wp-data', 'wp-dom-ready' ),
			(string) filemtime( $path ),
			true
		);
		wp_localize_script( 'gachireai-plan-banner-notice', 'gachireaiPlanBannerNotice', $data );
	}
	public static function banner_html(): string {
		$model = self::banner_model();
		if ( array() === $model ) {
			return '';
		}
		try {
			return ( new Php_Renderer() )->render( 'admin/partials/plan-banner', $model );
		} catch ( \RuntimeException $e ) {
			return '';
		}
	}
	public static function editor_notice_data(): array {
		$html = self::banner_html();
		if ( '' === $html ) {
			return array();
		}
		return array(
			'id'        => 'gachireai-plan-banner',
			'className' => 'gachireai-plan-banner-notice',
			'html'      => $html,
		);
	}
	private static function is_block_editor_screen(): bool {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen instanceof \WP_Screen ) {
			return false;
		}
		return method_exists( $screen, 'is_block_editor' ) && $screen->is_block_editor();
	}
	private static function is_editor_screen(): bool {
		if ( ! current_user_can( 'manage_options' ) || ! function_exists( 'get_current_screen' ) ) {
			return false;
		}
		$screen = get_current_screen();
		if ( ! $screen instanceof \WP_Screen ) {
			return false;
		}
		return 'post' === (string) $screen->base && 'post' === (string) $screen->post_type;
	}
	public static function banner_model(): array {
		$offer = self::offer();
		if ( null === $offer ) {
			return array();
		}
		return array(
			'image'    => esc_url( GACHIREAI_PLUGIN_URL . 'assets/img/brand-icon.png' ),
			'headline' => esc_html( $offer['headline'] ),
			'message'  => esc_html( $offer['message'] ),
			'url'      => esc_url( $offer['url'] ),
			'label'    => esc_html( $offer['label'] ),
			'tone'     => 'warning' === $offer['tone'] ? 'warning' : 'info',
		);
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
	public static function offer(): ?array {
		$plan = Status::plan();
		if ( Status::TIER_FREE === $plan ) {
			return array(
				'headline' => __( '上位プランで機能をフル活用', GACHIREAI_TEXT_DOMAIN ),
				'message'  => __( 'ガチレビュー.AI は満足していただけましたか？本格運用は BASIC・PRO で！', GACHIREAI_TEXT_DOMAIN ),
				'url'      => self::PLAN_URL,
				'label'    => __( 'プランを見る', GACHIREAI_TEXT_DOMAIN ),
				'tone'     => 'info',
			);
		}
		if ( Status::TIER_BASIC === $plan ) {
			return array(
				'headline' => __( 'PRO なら、もっと自由に', GACHIREAI_TEXT_DOMAIN ),
				'message'  => __( 'ガチレビュー.AI で、もっと複数サイトを簡単に運用してみませんか？', GACHIREAI_TEXT_DOMAIN ),
				'url'      => self::PLAN_URL,
				'label'    => __( 'プランを見る', GACHIREAI_TEXT_DOMAIN ),
				'tone'     => 'info',
			);
		}
		if ( Status::TIER_PRO === $plan && Status::TIER_BASIC === Status::tier() ) {
			return array(
				'headline' => __( 'サブスクの有効期限が切れています', GACHIREAI_TEXT_DOMAIN ),
				'message'  => __( 'ガチレビュー.AIは期限切れのためBASICとして動作しています。', GACHIREAI_TEXT_DOMAIN ),
				'url'      => self::RESUBSCRIBE_URL,
				'label'    => __( 'サブスク再開', GACHIREAI_TEXT_DOMAIN ),
				'tone'     => 'warning',
			);
		}
		return null;
	}
	private static function model(): ?array {
		$offer = self::offer();
		if ( null === $offer ) {
			return null;
		}
		return self::build( $offer['message'], $offer['url'], $offer['label'], $offer['tone'] );
	}
	private static function build( string $message, string $url, string $label, string $type ): array {
		return array(
			'plan_message'        => esc_html( $message ),
			'plan_url'            => esc_url( $url ),
			'plan_link_label'     => esc_html( $label ),
			'plan_dismiss_label'  => esc_html__( '×しばらく表示しない', GACHIREAI_TEXT_DOMAIN ),
			'plan_notice_type'    => 'warning' === $type ? 'warning' : 'info',
		);
	}
}
