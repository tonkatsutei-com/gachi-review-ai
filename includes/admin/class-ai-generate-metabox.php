<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Article\Batch_Generator;
use Tonkatsutei\Gachi_Review_AI\Article\Generate_Progress;
use Tonkatsutei\Gachi_Review_AI\Setup_Progress;
use Tonkatsutei\Gachi_Review_AI\Time_Limit;
final class Ai_Generate_Metabox extends Screen {
	public const AJAX_ACTION = 'gachireai_generate_from_editor';
	private const NONCE_ACTION = 'gachireai_generate_from_editor';
	private const BOX_ID = 'gachireai-ai-generate';
	private const DEFAULT_TIME_LIMIT = 300;
	private static function time_limit(): int {
		$seconds = (int) apply_filters( 'gachireai_generate_time_limit', self::DEFAULT_TIME_LIMIT );
		return $seconds > 0 ? $seconds : self::DEFAULT_TIME_LIMIT;
	}
	public static function create_nonce(): string {
		return wp_create_nonce( self::NONCE_ACTION );
	}
	public function add(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen instanceof \WP_Screen && 'post' !== (string) $screen->post_type ) {
			return;
		}
		if ( self::is_block_editor() ) {
			return;
		}
		add_meta_box(
			self::BOX_ID,
			esc_html__( 'ガチレビュー', GACHIREAI_TEXT_DOMAIN ),
			array( $this, 'render' ),
			'post',
			'side',
			'default'
		);
	}
	private static function is_block_editor(): bool {
		return function_exists( 'use_block_editor_for_post_type' ) && (bool) use_block_editor_for_post_type( 'post' );
	}
	public function render_sidebar_injection(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! self::is_block_editor() ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen instanceof \WP_Screen && 'post' !== (string) $screen->post_type ) {
			return;
		}
		$this->render_template(
			'admin/ai-generate-sidebar',
			array(
				'source_html' => $this->render_template_string( 'admin/ai-generate-metabox', $this->model() ),
			)
		);
	}
	public function render( \WP_Post $post ): void {
		$this->render_template( 'admin/ai-generate-metabox', $this->model() );
	}
	public function ajax_generate(): void {
		$this->guard_ajax( self::NONCE_ACTION );
		Time_Limit::begin( self::time_limit() );
		$progress = new Setup_Progress();
		if ( ! $progress->all_complete() ) {
			Time_Limit::end();
			$this->send_form_html(
				fn(): string => $this->render_template_string( 'admin/ai-generate-metabox', $this->model() ),
				array(
					'error' => __( '設定が完了していないため、AI生成を実行できません。「設定の進捗」をすべて「完了」にしてください。', GACHIREAI_TEXT_DOMAIN ),
				)
			);
			return;
		}
		$outcome = ( new Batch_Generator() )->run(
			get_current_user_id(),
			false,
			__( '公開は行わず、下書きのまま保存しました。', GACHIREAI_TEXT_DOMAIN )
		);
		$extra   = array();
		$failure = is_array( $outcome['failure'] ?? null ) ? $outcome['failure'] : null;
		if ( 0 < (int) ( $outcome['post_id'] ?? 0 ) && '' !== (string) ( $outcome['edit_url'] ?? '' ) ) {
			$extra['post_id'] = (int) $outcome['post_id'];
			$extra['edit_url'] = esc_url_raw( (string) $outcome['edit_url'] );
		} elseif ( null !== $failure ) {
			$extra['open_result'] = true;
		}
		Time_Limit::end();
		$this->send_form_html(
			fn(): string => $this->render_template_string( 'admin/ai-generate-metabox', $this->model( $failure ) ),
			$extra
		);
	}
	private function model( ?array $failure = null ): array {
		$total = Generate_Progress::STEP_TOTAL;
		$ready = ( new Setup_Progress() )->all_complete();
		$result_title                   = esc_html__( '記事を生成できませんでした', GACHIREAI_TEXT_DOMAIN );
		$result_reasons_heading         = esc_html__( '理由', GACHIREAI_TEXT_DOMAIN );
		$result_countermeasures_heading = esc_html__( '対策', GACHIREAI_TEXT_DOMAIN );
		$result_close_label             = esc_html__( '閉じる', GACHIREAI_TEXT_DOMAIN );
		$result_summary                 = '';
		$result_reasons                 = array();
		$result_countermeasures         = array();
		if ( null !== $failure ) {
			$result_summary = esc_html( (string) ( $failure['summary'] ?? '' ) );
			foreach ( (array) ( $failure['reasons'] ?? array() ) as $reason ) {
				$result_reasons[] = array(
					'name' => esc_html( (string) ( $reason['name'] ?? '' ) ),
					'text' => esc_html( (string) ( $reason['text'] ?? '' ) ),
				);
			}
			foreach ( (array) ( $failure['countermeasures'] ?? array() ) as $measure ) {
				$result_countermeasures[] = esc_html( (string) $measure );
			}
		}
		$dots = array();
		for ( $i = 1; $i <= $total; $i++ ) {
			$dots[] = array( 'dot_index' => (string) $i );
		}
		return array(
			'ai_generate_label'          => esc_html__( 'AIで記事を生成', GACHIREAI_TEXT_DOMAIN ),
			'ai_generate_label_short'    => esc_html__( 'AI生成', GACHIREAI_TEXT_DOMAIN ),
			'ai_generate_icon'           => esc_attr( 'robot' ),
			'ai_generate_is_disabled'    => ! $ready,
			'ai_generate_blocked_reason' => esc_attr__( '設定が完了していないため、AI生成を実行できません。「設定の進捗」をすべて「完了」にしてください。', GACHIREAI_TEXT_DOMAIN ),
			'ai_generate_total'          => (string) $total,
			'ai_generate_initial_phase'  => '1',
			'ai_generate_overlay_title'  => esc_html__( 'AIが記事を生成しています', GACHIREAI_TEXT_DOMAIN ),
			'ai_generate_initial_label'  => esc_html__( 'AI生成を開始...', GACHIREAI_TEXT_DOMAIN ),
			'ai_generate_retry_label'    => esc_html__( 'リトライ中', GACHIREAI_TEXT_DOMAIN ),
			'ai_generate_abort_label'    => esc_html__( '中断', GACHIREAI_TEXT_DOMAIN ),
			'ai_generate_dots'           => $dots,
			'ai_generate_result_title'               => $result_title,
			'ai_generate_result_summary'             => $result_summary,
			'ai_generate_result_reasons_heading'     => $result_reasons_heading,
			'ai_generate_result_reasons'             => $result_reasons,
			'ai_generate_result_countermeasures_heading' => $result_countermeasures_heading,
			'ai_generate_result_countermeasures'     => $result_countermeasures,
			'ai_generate_result_close_label'         => $result_close_label,
		);
	}
	}
