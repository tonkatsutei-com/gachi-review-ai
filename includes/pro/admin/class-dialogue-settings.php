<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;
use Tonkatsutei\Gachi_Review_AI\Admin\Article_Settings;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Pro\Article\Dialogue_Character;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Profile;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Dialogue_Settings {
	public const AJAX_ACTION = 'gachireai_generate_dialogue_mentee';
	private const NONCE_ACTION = 'gachireai_save_article_settings';
	private const GROUP = 'article';
	public static function register(): void {
		add_action( 'wp_ajax_' . self::AJAX_ACTION, array( self::class, 'ajax_generate_mentee' ) );
		add_filter( 'gachireai_article_settings_model', array( self::class, 'model' ), 10, 2 );
		add_filter( 'gachireai_article_settings_save', array( self::class, 'save' ), 10, 3 );
	}
	public static function model( array $model, array $extra = array() ): array {
		$model['article_extra_html'] = gachireai_render( 'pro/admin/dialogue-settings', self::form_fields( $extra ) );
		return $model;
	}
	public static function save( array $clean, array $posted, array $current ): array {
		$clean['dialogue'] = array_key_exists( 'dialogue', $posted )
			? self::sanitize_dialogue( $posted['dialogue'] )
			: (array) ( $current['dialogue'] ?? array() );
		return $clean;
	}
	public static function ajax_generate_mentee(): void {
		self::guard();
		$article = new Article_Settings();
		if ( ! Status::capabilities()->can_use_dialogue() ) {
			self::send_form(
				$article,
				array( self::message( 'error', esc_html__( 'この機能は利用できません。', GACHIREAI_TEXT_DOMAIN ) ) )
			);
			return;
		}
		$errors = $article->save_article_settings();
		if ( array() !== $errors ) {
			$messages = array();
			foreach ( $errors as $error ) {
				$messages[] = self::message( 'error', esc_html( $error ) );
			}
			self::send_form( $article, $messages );
			return;
		}
		$messages = array();
		try {
			$result = ( new Dialogue_Character() )->generate_mentee();
			self::update_dialogue(
				array(
					'name'   => (string) ( $result['name'] ?? '' ),
					'gender' => (string) ( $result['gender'] ?? '' ),
					'age'    => (string) ( $result['age'] ?? '' ),
					'tone'   => (string) ( $result['tone'] ?? '' ),
					'image'  => (int) ( $result['attachment_id'] ?? 0 ),
				)
			);
			$messages[] = self::message( 'success', esc_html( (string) ( $result['message'] ?? '' ) ) );
			if ( '' !== (string) ( $result['image_error'] ?? '' ) ) {
				$messages[] = self::message(
					'warning',
					esc_html(
						sprintf(
							/* translators: %s: エラーメッセージ */
							__( '画像の生成に失敗しました: %s', GACHIREAI_TEXT_DOMAIN ),
							mb_substr( (string) $result['image_error'], 0, 300 )
						)
					)
				);
			}
		} catch ( \Throwable $e ) {
			$messages[] = self::message( 'error', esc_html( mb_substr( trim( $e->getMessage() ), 0, 300 ) ) );
		}
		self::send_form( $article, $messages );
	}
	private static function form_fields( array $extra = array() ): array {
		$article  = (array) ( new Settings() )->get( self::GROUP, array() );
		$dialogue = is_array( $article['dialogue'] ?? null ) ? (array) $article['dialogue'] : array();
		$mentee   = is_array( $dialogue['mentee'] ?? null ) ? (array) $dialogue['mentee'] : array();
		$my        = ( new Site_Profile() )->get_my_persona();
		$mentor_id = absint( $my['photo'] ?? 0 );
		$mentee_id = absint( $mentee['image'] ?? 0 );
		$caps      = Status::capabilities();
		return array(
			'dialogue_note'                   => $caps->can_use_dialogue()
				? esc_html__( 'メンターはプロフィール画像をそのまま使い、メンティーはターゲットペルソナを元に生成します。', GACHIREAI_TEXT_DOMAIN )
				: esc_html( $caps->dialogue_unavailable_note() ),
			'dialogue_mentor_image_url'       => $mentor_id > 0 ? esc_url( (string) wp_get_attachment_image_url( $mentor_id, 'medium' ) ) : '',
			'dialogue_mentee_name'            => esc_attr( (string) ( $mentee['name'] ?? '' ) ),
			'dialogue_mentee_gender'          => esc_attr( (string) ( $mentee['gender'] ?? '' ) ),
			'dialogue_mentee_age'             => esc_attr( (string) ( $mentee['age'] ?? '' ) ),
			'dialogue_mentee_tone'            => esc_attr( (string) ( $mentee['tone'] ?? '' ) ),
			'dialogue_mentee_image_id'        => $mentee_id,
			'dialogue_mentee_image_url'       => $mentee_id > 0 ? esc_url( (string) wp_get_attachment_image_url( $mentee_id, 'medium' ) ) : '',
			'dialogue_generate_mentee_action' => esc_attr( self::AJAX_ACTION ),
			'dialogue_generate_mentee_label'  => esc_html__( 'AI生成', GACHIREAI_TEXT_DOMAIN ),
			'button_icon'                     => 'robot',
			'dialogue_messages'               => is_array( $extra['messages'] ?? null ) ? (array) $extra['messages'] : array(),
		);
	}
	private static function sanitize_dialogue( $raw ): array {
		$raw    = is_array( $raw ) ? $raw : array();
		$mentee = is_array( $raw['mentee'] ?? null ) ? $raw['mentee'] : array();
		return array(
			'mentee' => array(
				'name'   => sanitize_text_field( (string) ( $mentee['name'] ?? '' ) ),
				'gender' => sanitize_text_field( (string) ( $mentee['gender'] ?? '' ) ),
				'age'    => sanitize_text_field( (string) ( $mentee['age'] ?? '' ) ),
				'tone'   => sanitize_text_field( (string) ( $mentee['tone'] ?? '' ) ),
				'image'  => absint( $mentee['image'] ?? 0 ),
			),
		);
	}
	private static function update_dialogue( array $mentee = array() ): void {
		$settings = new Settings();
		$current  = (array) $settings->get( self::GROUP, array() );
		$dialogue = is_array( $current['dialogue'] ?? null ) ? (array) $current['dialogue'] : array();
		if ( array() !== $mentee ) {
			$existing           = is_array( $dialogue['mentee'] ?? null ) ? (array) $dialogue['mentee'] : array();
			$dialogue['mentee'] = array_merge( $existing, $mentee );
		}
		$current['dialogue'] = $dialogue;
		$settings->set( self::GROUP, $current );
	}
	private static function send_form( Article_Settings $article, array $messages ): void {
		try {
			$html = $article->render_article_form( array(), null, array( 'messages' => $messages ) );
		} catch ( \Throwable $e ) {
			wp_send_json_error(
				array(
					'message' => sprintf(
						/* translators: %s: エラーメッセージ */
						__( '画面の再描画に失敗しました: %s', GACHIREAI_TEXT_DOMAIN ),
						mb_substr( trim( $e->getMessage() ), 0, 300 )
					),
				),
				500
			);
		}
		wp_send_json_success( array( 'html' => $html ) );
	}
	private static function guard(): void {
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
	}
	private static function message( string $type, string $text ): array {
		$allowed = array( 'info', 'success', 'warning', 'error' );
		return array(
			'msg_type' => in_array( $type, $allowed, true ) ? $type : 'info',
			'msg_text' => $text,
		);
	}
}
