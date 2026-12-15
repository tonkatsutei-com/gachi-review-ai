<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Admin\Form;
use Tonkatsutei\Gachi_Review_AI\Admin\Screen;
use Tonkatsutei\Gachi_Review_AI\Admin\Tabs;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Pro\Auto_Post\Auto_Post_Scheduler;
use Tonkatsutei\Gachi_Review_AI\Pro\Auto_Post\Cron_Schedule;
use Tonkatsutei\Gachi_Review_AI\Settings;
final class Auto_Post_Settings extends Screen {
	private const ACTION_FIELD = 'gachireai_action';
	private const ACTION = 'save_auto_post_settings';
	private const NONCE_ACTION = 'gachireai_save_auto_post_settings';
	public const AJAX_ACTION = 'gachireai_save_auto_post_settings';
	private const SAVED_ARG = 'gachireai_auto_post_saved';
	private const ERROR_ARG = 'gachireai_auto_post_error';
	private const ERROR_TRANSIENT_PREFIX = 'gachireai_auto_post_error_';
	private const GROUP = 'article';
	public static function register_hooks(): void {
		$instance = new self();
		add_action( 'admin_init', array( $instance, 'maybe_save' ) );
		add_action( 'wp_ajax_' . self::AJAX_ACTION, array( $instance, 'ajax_save' ) );
	}
	public static function section_html( array $model = array() ): string {
		unset( $model );
		$instance = new self();
		return $instance->render_template_string( 'admin/partials/auto-post-settings', $instance->model() );
	}
	public function maybe_save(): void {
		if ( wp_doing_ajax() || ! isset( $_POST[ self::ACTION_FIELD ] ) ) {
			return;
		}
		if ( self::ACTION !== sanitize_key( wp_unslash( (string) $_POST[ self::ACTION_FIELD ] ) ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die(
				esc_html__( 'この操作を行う権限がありません。', GACHIREAI_TEXT_DOMAIN ),
				esc_html__( 'gachi-review-ai', GACHIREAI_TEXT_DOMAIN ),
				array( 'response' => 403 )
			);
		}
		check_admin_referer( self::NONCE_ACTION );
		$errors = $this->save();
		if ( array() !== $errors ) {
			set_transient( $this->error_transient_key(), $errors, 60 );
			wp_safe_redirect( Tabs::url( Tabs::TAB_ARTICLE, array( self::ERROR_ARG => '1' ) ) );
			exit;
		}
		wp_safe_redirect( Tabs::url( Tabs::TAB_ARTICLE, array( self::SAVED_ARG => '1' ) ) );
		exit;
	}
	public function ajax_save(): void {
		$this->guard_ajax( self::NONCE_ACTION );
		$errors = $this->save();
		if ( array() !== $errors ) {
			$messages = array();
			foreach ( $errors as $error ) {
				$messages[] = $this->message( 'error', esc_html( $error ) );
			}
			$this->send_form_html(
				fn(): string => $this->render_form( $messages, $this->display_values() )
			);
			return;
		}
		$this->send_form_html(
			fn(): string => $this->render_form(
				array( $this->message( 'success', esc_html__( '保存しました。', GACHIREAI_TEXT_DOMAIN ) ) )
			)
		);
	}
	public function render_form( array $messages = array(), ?array $values = null ): string {
		$model                       = $this->model();
		$model['auto_post_messages'] = $messages;
		if ( null !== $values ) {
			$model['auto_post_fields'] = $this->form()->build_list(
				$values,
				array_keys( $this->definitions() ),
				self::GROUP
			);
		}
		return $this->render_template_string( 'admin/article-setup-auto-post-form', $model );
	}
	private function save(): array {
		$settings = new Settings();
		$current  = (array) $settings->get( self::GROUP, array() );
		$posted   = $this->posted();
		$parsed = Cron_Schedule::parse( $posted[ Cron_Schedule::KEY ] ?? array() );
		if ( array() !== $parsed['errors'] ) {
			return $parsed['errors'];
		}
		$sanitized = $this->form()->sanitize( $posted, $current );
		$clean = array(
			Cron_Schedule::KEY                  => (string) $parsed['schedule'],
			Auto_Post_Scheduler::KEY_ENABLED    => (string) ( $sanitized[ Auto_Post_Scheduler::KEY_ENABLED ] ?? '' ),
			Auto_Post_Scheduler::KEY_CRON_MODE  => (string) ( $sanitized[ Auto_Post_Scheduler::KEY_CRON_MODE ] ?? Auto_Post_Scheduler::MODE_WP ),
		);
		$settings->set( self::GROUP, array_merge( $current, $clean ) );
		Auto_Post_Scheduler::sync();
		$this->record_setting_save( __( '自動投稿設定', GACHIREAI_TEXT_DOMAIN ) );
		return array();
	}
	private function posted(): array {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し側で検証済み。
		if ( ! isset( $_POST[ self::GROUP ] ) || ! is_array( $_POST[ self::GROUP ] ) ) {
			return array();
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し側で検証済み。
		return (array) wp_unslash( $_POST[ self::GROUP ] );
	}
	private function values(): array {
		return (array) ( new Settings() )->get( self::GROUP, array() );
	}
	private function display_values(): array {
		$values = $this->values();
		$posted = $this->posted();
		if ( isset( $posted[ Cron_Schedule::KEY ] ) ) {
			$posted_cron = $posted[ Cron_Schedule::KEY ];
			$parts       = array(
				'minute' => '',
				'hour'   => '',
			);
			if ( is_array( $posted_cron ) ) {
				$parts = array(
					'minute' => isset( $posted_cron['minute'] ) && is_scalar( $posted_cron['minute'] ) ? sanitize_text_field( (string) $posted_cron['minute'] ) : '',
					'hour'   => isset( $posted_cron['hour'] ) && is_scalar( $posted_cron['hour'] ) ? sanitize_text_field( (string) $posted_cron['hour'] ) : '',
				);
			} elseif ( is_scalar( $posted_cron ) ) {
				$parts = Cron_Schedule::parts( sanitize_text_field( (string) $posted_cron ) );
			}
			$values[ Cron_Schedule::KEY ] = Cron_Schedule::display_value( $parts['minute'], $parts['hour'] );
		}
		$enabled = isset( $posted[ Auto_Post_Scheduler::KEY_ENABLED ] ) && is_scalar( $posted[ Auto_Post_Scheduler::KEY_ENABLED ] )
			? (string) $posted[ Auto_Post_Scheduler::KEY_ENABLED ]
			: '';
		$values[ Auto_Post_Scheduler::KEY_ENABLED ] = ( '1' === $enabled ) ? '1' : '';
		$clean_mode = $this->form()->sanitize(
			array( Auto_Post_Scheduler::KEY_CRON_MODE => $posted[ Auto_Post_Scheduler::KEY_CRON_MODE ] ?? '' ),
			array()
		);
		if ( isset( $clean_mode[ Auto_Post_Scheduler::KEY_CRON_MODE ] ) ) {
			$values[ Auto_Post_Scheduler::KEY_CRON_MODE ] = $clean_mode[ Auto_Post_Scheduler::KEY_CRON_MODE ];
		}
		return $values;
	}
	private function error_transient_key(): string {
		return self::ERROR_TRANSIENT_PREFIX . get_current_user_id();
	}
	private function form(): Form {
		return new Form( $this->definitions() );
	}
	private function definitions(): array {
		return array(
			Auto_Post_Scheduler::KEY_ENABLED  => array(
				'label'       => __( '自動投稿', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'checkbox',
				'options'     => array(
					'1' => __( '自動投稿を有効にする', GACHIREAI_TEXT_DOMAIN ),
				),
				'disabled'    => Status::capabilities()->can_use_cron() ? array() : array( '1' ),
				'description' => __( '指定時刻に自動生成された記事を投稿（公開）します。', GACHIREAI_TEXT_DOMAIN ),
			),
			Cron_Schedule::KEY                 => array(
				'label'       => __( '投稿時刻', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'cron',
				'description' => __( "設定した時間に記事を生成します。\n最低間隔は1時間です。\n<strong>分</strong>\n0〜59 の整数を 1 つ入力します。\n範囲・間隔・カンマ区切りは使えません。\n<strong>時</strong>\ncrontab 形式で指定できます。\n0〜23 で、数値（例: 9,12,18）・範囲（例: 9-18）・間隔（例: */2）・カンマ区切りが使えます。\n<strong>日・月・曜日</strong>\n「*」固定（毎日実行）。", GACHIREAI_TEXT_DOMAIN ),
			),
			Auto_Post_Scheduler::KEY_CRON_MODE => array(
				'label'       => __( '実行方式', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'radio',
				'options'     => array(
					Auto_Post_Scheduler::MODE_WP     => __( 'WP-Cron', GACHIREAI_TEXT_DOMAIN ),
					Auto_Post_Scheduler::MODE_SERVER => __( 'サーバーcron', GACHIREAI_TEXT_DOMAIN ),
				),
				'default'     => Auto_Post_Scheduler::MODE_WP,
				'description' => __( "自動投稿を実行する仕組みを選択してください。\n<strong>WP-Cron</strong>\nWordPressの標準タイマー機能です。\n疑似タイマー機能であり、サイトへの訪問をきっかけに実行されます。\n<strong>＜メリット＞</strong>\n特に設定しなくても動作します。\n<strong>＜デメリット＞</strong>\n訪問が無いと動きません（投稿されません）。\n訪問時に動作するので表示が重くなります。\n<strong>サーバーcron（推奨）</strong>\nサーバーの crontab（タイマー機能）を利用します。\n<strong>＜メリット＞</strong>\n訪問が無くても動作します（投稿されます）。\n定期的に処理を済ませていくので、訪問した際の表示が軽いです。\n<strong>＜デメリット＞</strong>\nサーバー側の設定が必要です。\nただし、設定ファイルは自動生成しますので、サーバーのコントロールパネルでマニュアルに従って簡単な設定をするだけです。", GACHIREAI_TEXT_DOMAIN ),
			),
		);
	}
	private function model(): array {
		return array(
			'auto_post_form_action'   => esc_url( Tabs::url( Tabs::TAB_ARTICLE ) ),
			'auto_post_hidden_fields' => array(
				array(
					'name'  => esc_attr( self::ACTION_FIELD ),
					'value' => esc_attr( self::ACTION ),
				),
				array(
					'name'  => esc_attr( '_wpnonce' ),
					'value' => esc_attr( wp_create_nonce( self::NONCE_ACTION ) ),
				),
			),
			'auto_post_title'         => esc_html__( '自動投稿設定', GACHIREAI_TEXT_DOMAIN ),
			'auto_post_anchor'        => esc_attr( 'auto_post_settings' ),
			'auto_post_intro'         => Status::capabilities()->can_use_cron()
				? ''
				: esc_html__( '自動投稿機能はPROライセンスのみご利用いただけます。', GACHIREAI_TEXT_DOMAIN ),
			'auto_post_fields'        => $this->form()->build_list( $this->values(), array_keys( $this->definitions() ), self::GROUP ),
			'auto_post_messages'      => array(),
			'auto_post_submit_label'  => esc_html__( '保存', GACHIREAI_TEXT_DOMAIN ),
			'auto_post_submit_action' => esc_attr( self::AJAX_ACTION ),
		);
	}
	public static function progress_sections(): array {
		$article = ( new Settings() )->get( self::GROUP, array() );
		$article = is_array( $article ) ? $article : array();
		return array(
			array(
				'section_label'  => __( '自動投稿設定', GACHIREAI_TEXT_DOMAIN ),
				'section_mark'   => '',
				'section_saved'  => '' !== trim( (string) ( $article[ Cron_Schedule::KEY ] ?? '' ) ),
				'section_note'   => '',
				'section_span'   => 1,
				'section_anchor' => 'auto_post_settings',
			),
		);
	}
}
