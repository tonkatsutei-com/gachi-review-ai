<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Admin\Common_Settings;
use Tonkatsutei\Gachi_Review_AI\Admin\Form;
use Tonkatsutei\Gachi_Review_AI\Admin\Screen;
use Tonkatsutei\Gachi_Review_AI\Admin\Tabs;
use Tonkatsutei\Gachi_Review_AI\Common\Store as Common_Store;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Connection_Tester;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Overrides;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Service_Catalog;
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Store;
use Tonkatsutei\Gachi_Review_AI\Settings;
final class Scraping_Settings extends Screen {
	public const ACTION_SAVE = 'gachireai_scraping_save';
	private const NONCE_SAVE = 'gachireai_scraping_settings';
	public const RESULT_ARG = 'gachireai_scraping_result';
	public const SERVICE_ARG = 'gachireai_scraping_service';
	private const FIELD = 'api_key';
	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$this->render_template( 'admin/scraping', $this->model() );
	}
	public function handle_save(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die(
				esc_html__( 'この操作を行う権限がありません。', GACHIREAI_TEXT_DOMAIN ),
				esc_html__( 'gachi-review-ai', GACHIREAI_TEXT_DOMAIN ),
				array( 'response' => 403 )
			);
		}
		check_admin_referer( self::NONCE_SAVE );
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- nonce は check_admin_referer で検証済み。
		$service = isset( $_POST['service'] ) ? sanitize_key( wp_unslash( (string) $_POST['service'] ) ) : '';
		$posted  = isset( $_POST[ self::FIELD ] ) ? (string) wp_unslash( $_POST[ self::FIELD ] ) : '';
		$copy    = isset( $_POST[ self::COPY_FIELD ] ) ? sanitize_key( wp_unslash( (string) $_POST[ self::COPY_FIELD ] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Missing
		if ( ! Service_Catalog::exists( $service ) ) {
			wp_safe_redirect( Tabs::url( Tabs::TAB_SCRAPING ) );
			exit;
		}
		$copy_key = 'scraping_' . $service;
		if ( '' !== $copy && $copy_key === $copy ) {
			if ( is_multisite() ) {
				$this->add_pending_copy( $copy_key );
			}
			$this->redirect( $service, '' );
		}
		$use_common = $this->apply_scraping_switch( $service );
		if ( $use_common ) {
			$this->clear_pending_copy( $copy_key );
			$this->redirect( $service, '' );
		}
		$posted = trim( $posted );
		$key = Store::sanitize_api_key( $posted );
		Store::save_service( $service, array( 'api_key' => $key ) );
		$this->clear_pending_copy( $copy_key );
		if ( '' === $key ) {
			$this->redirect( $service, 'empty' );
		}
		$result = Connection_Tester::test( $service, $key );
		Store::save_service(
			$service,
			array(
				'status'    => $result['ok'] ? 'ok' : 'error',
				'message'   => $result['message'],
				'tested_at' => (string) current_time( 'mysql' ),
			)
		);
		$this->record_setting_save( __( 'スクレイピング', GACHIREAI_TEXT_DOMAIN ) );
		$this->redirect( $service, $result['ok'] ? '1' : '0' );
	}
	private function apply_scraping_switch( string $service_id ): bool {
		$services = (array) apply_filters( 'gachireai_scraping_service_ids', array() );
		if ( ! is_multisite() || ! in_array( $service_id, $services, true ) ) {
			return false;
		}
		$key = 'scraping_' . $service_id;
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し元（各画面の保存処理）で検証済み。
		$common = isset( $_POST['common'] ) && is_array( $_POST['common'] ) ? (array) wp_unslash( $_POST['common'] ) : array();
		Overrides::set_override( $service_id, empty( $common[ $key ] ) );
		return Overrides::uses_common( $service_id );
	}
	private function redirect( string $service, string $result ): void {
		$url = Tabs::url(
			Tabs::TAB_SCRAPING,
			array(
				self::RESULT_ARG  => $result,
				self::SERVICE_ARG => $service,
			)
		);
		wp_safe_redirect( $url . '#gachireai-section-scraping-' . rawurlencode( $service ) );
		exit;
	}
	private function model(): array {
		return array(
			'page_title'       => esc_html__( 'スクレイピング', GACHIREAI_TEXT_DOMAIN ),
			'notices'          => array(),
			'tabs'             => $this->tab_nav(),
			'tag_descriptions' => Scraping_Legend::model(),
			'sections'         => $this->sections_model(),
		);
	}
	private function sections_model(): array {
		$site   = new Settings();
		$common = is_multisite() ? new Common_Store() : null;
		$site_rows   = (array) $site->get( 'scraping.services', array() );
		$common_rows = null !== $common ? (array) $common->get( 'scraping.services', array() ) : array();
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$result         = isset( $_GET[ self::RESULT_ARG ] ) ? (string) $_GET[ self::RESULT_ARG ] : '';
		$result_service = isset( $_GET[ self::SERVICE_ARG ] ) ? sanitize_key( (string) $_GET[ self::SERVICE_ARG ] ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		$sections = array();
		foreach ( Service_Catalog::all() as $id => $definition ) {
			$copy_key   = 'scraping_' . $id;
			$use_common = is_multisite() && Overrides::uses_common( $id );
			$pending    = $this->has_pending_copy( $copy_key );
			$source = ( $use_common || $pending ) ? $common_rows : $site_rows;
			$row    = isset( $source[ $id ] ) && is_array( $source[ $id ] ) ? $source[ $id ] : array();
			$row    = array_merge(
				array(
					'api_key' => '',
					'status'  => '',
					'message' => '',
				),
				$row
			);
			$status_text = $this->status_text( $row );
			$messages = array();
			if ( $result_service === $id && '' !== $result ) {
				$message = $this->result_message( $result, $row );
				if ( null !== $message ) {
					$messages[] = $message;
				}
			}
			$used_by = Scraping_Legend::tags( $id );
			$switch_use_common = $use_common && ! $pending;
			$sections[] = array(
				'section_key'   => esc_attr( 'scraping-' . $id ),
				'title'         => esc_html( $definition['label'] ),
				'used_by'       => $used_by,
				'url'           => esc_url( $definition['url'] ),
				'url_label'     => esc_html__( '公式サイト', GACHIREAI_TEXT_DOMAIN ),
				'description'   => esc_html( $definition['features'] ),
				'form_action'   => esc_url( admin_url( 'admin-post.php' ) ),
				'hidden_fields' => array(
					array(
						'name'  => 'action',
						'value' => self::ACTION_SAVE,
					),
					array(
						'name'  => '_wpnonce',
						'value' => wp_create_nonce( self::NONCE_SAVE ),
					),
					array(
						'name'  => 'service',
						'value' => $id,
					),
				),
				'field_id'      => esc_attr( 'gachireai-scraping-' . $id ),
				'field_name'    => esc_attr( self::FIELD ),
				'field_label'   => esc_html__( 'APIキー', GACHIREAI_TEXT_DOMAIN ),
				'field_value'   => esc_attr( (string) ( $row['api_key'] ?? '' ) ),
				'placeholder'   => '',
				'save_label'    => esc_html__( '保存', GACHIREAI_TEXT_DOMAIN ),
				'switch'        => $this->scraping_switch_model( $id, $switch_use_common ),
				'common_target' => is_multisite() ? esc_attr( $copy_key ) : '',
				'status_text'   => esc_html( $status_text ),
				'messages'      => $messages,
			);
		}
		return $sections;
	}
	private function status_text( array $row ): string {
		if ( '' === $row['api_key'] ) {
			return '';
		}
		if ( 'ok' === $row['status'] ) {
			$text = __( '接続OK', GACHIREAI_TEXT_DOMAIN );
		} elseif ( 'error' === $row['status'] ) {
			$text = __( '接続エラー', GACHIREAI_TEXT_DOMAIN );
		} else {
			$text = __( '未テスト', GACHIREAI_TEXT_DOMAIN );
		}
		if ( '' !== $row['message'] ) {
			$text .= '：' . $row['message'];
		}
		return $text;
	}
	private function result_message( string $result, array $row ): ?array {
		if ( '1' === $result ) {
			return null;
		}
		if ( 'empty' === $result ) {
			return $this->message( 'info', esc_html__( 'APIキーが未入力のため、接続テストは行いませんでした。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$detail = '' !== $row['message']
			? sprintf(
				/* translators: %s: test message */
				__( 'APIキーを保存しましたが、接続テストに失敗しました: %s', GACHIREAI_TEXT_DOMAIN ),
				$row['message']
			)
			: __( 'APIキーを保存しましたが、接続テストに失敗しました。', GACHIREAI_TEXT_DOMAIN );
		return $this->message( 'warning', esc_html( $detail ) );
	}
	public static function tab_label(): string {
		return __( 'スクレイピング設定', GACHIREAI_TEXT_DOMAIN );
	}
	public static function common_sections(): array {
		$store    = new Common_Store();
		$saved    = (array) $store->get( 'scraping.services', array() );
		$sections = array();
		foreach ( Service_Catalog::all() as $id => $definition ) {
			$section = 'scraping_' . $id;
			$row     = (array) ( $saved[ $id ] ?? array() );
			$current = array( 'api_key' => (string) ( $row['api_key'] ?? '' ) );
			$form = new Form(
				array(
					'api_key' => array(
						'label'       => __( 'APIキー', GACHIREAI_TEXT_DOMAIN ),
						'type'        => 'text',
						'max'         => 500,
						'description' => __( '連携サービスの API キーです。', GACHIREAI_TEXT_DOMAIN ),
					),
				)
			);
			$sections[] = array(
				'section_key'   => esc_attr( 'common-' . $section ),
				'title'         => esc_html( $definition['label'] ),
				'description'   => esc_html( $definition['features'] ),
				'form_action'   => esc_url( admin_url( 'admin-post.php' ) ),
				'hidden_fields' => array(
					array(
						'name'  => 'action',
						'value' => esc_attr( Common_Settings::ACTION_SAVE ),
					),
					array(
						'name'  => '_wpnonce',
						'value' => esc_attr( wp_create_nonce( Common_Settings::NONCE_SAVE ) ),
					),
					array(
						'name'  => 'section',
						'value' => esc_attr( $section ),
					),
				),
				'fields'        => $form->build_list( $current, array( 'api_key' ), '', array() ),
				'save_label'    => esc_html__( '保存', GACHIREAI_TEXT_DOMAIN ),
				'status_text'   => esc_html( self::common_status( $section ) ),
				'messages'      => self::common_result_messages( $section ),
				'used_by'       => Scraping_Legend::tags( $id ),
				'url'           => esc_url( $definition['url'] ),
				'url_label'     => esc_html__( '公式サイト', GACHIREAI_TEXT_DOMAIN ),
			);
		}
		return $sections;
	}
	public static function common_status( string $section ): string {
		$service = self::service_from_common_section( $section );
		if ( '' === $service ) {
			return '';
		}
		$row = Store::get( $service );
		return 'error' === (string) ( $row['status'] ?? '' ) ? (string) ( $row['message'] ?? '' ) : '';
	}
	public static function common_save( string $section ): ?array {
		$service = self::service_from_common_section( $section );
		if ( '' === $service ) {
			return null;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し元（Common_Settings）で検証済み。
		$posted = isset( $_POST['api_key'] ) ? (string) wp_unslash( $_POST['api_key'] ) : '';
		$store   = new Common_Store();
		$rows    = (array) $store->get( 'scraping.services', array() );
		$current = array( 'api_key' => (string) ( $rows[ $service ]['api_key'] ?? '' ) );
		$clean = ( new Form( array( 'api_key' => array( 'type' => 'text', 'max' => 500 ) ) ) )->sanitize(
			array( 'api_key' => $posted ),
			$current
		);
		$key = trim( (string) ( $clean['api_key'] ?? '' ) );
		if ( '' === $key ) {
			return array(
				'type' => 'error',
				'note' => __( 'APIキーが未入力のため、接続テストは行いませんでした。', GACHIREAI_TEXT_DOMAIN ),
			);
		}
		$result = Connection_Tester::test( $service, $key );
		$type   = ! empty( $result['ok'] ) ? 'success' : 'error';
		$note   = (string) ( $result['message'] ?? '' );
		if ( 'error' !== $type ) {
			$rows[ $service ] = array_replace(
				(array) ( $rows[ $service ] ?? array() ),
				$clean,
				array(
					'status'    => 'ok',
					'message'   => mb_substr( trim( $note ), 0, 300 ),
					'tested_at' => (string) current_time( 'mysql' ),
				)
			);
			$store->set( 'scraping.services', $rows );
		}
		return array(
			'type' => $type,
			'note' => $note,
		);
	}
	public static function progress_sections(): array {
		$sections = array();
		foreach ( Service_Catalog::ids() as $id ) {
			$row = Store::get( $id );
			$sections[] = array(
				'section_label'  => Service_Catalog::label( $id ),
				'section_mark'   => '',
				'section_saved'  => Store::is_verified( $id ),
				'section_note'   => 'error' === (string) ( $row['status'] ?? '' ) ? (string) ( $row['message'] ?? '' ) : '',
				'section_span'   => 1,
				'section_anchor' => 'scraping-' . $id,
			);
		}
		return $sections;
	}
	private static function service_from_common_section( string $section ): string {
		if ( ! str_starts_with( $section, 'scraping_' ) ) {
			return '';
		}
		$service = substr( $section, strlen( 'scraping_' ) );
		return Service_Catalog::exists( $service ) ? $service : '';
	}
	private static function common_result_messages( string $section ): array {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- 表示のみのフラグ（state を変えない）。
		$saved  = isset( $_GET[ Common_Settings::SAVED_ARG ] ) ? sanitize_key( wp_unslash( (string) $_GET[ Common_Settings::SAVED_ARG ] ) ) : '';
		$tested = isset( $_GET[ Common_Settings::TESTED_ARG ] ) ? sanitize_key( wp_unslash( (string) $_GET[ Common_Settings::TESTED_ARG ] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		if ( $saved !== $section ) {
			return array();
		}
		switch ( $tested ) {
			case 'success':
				$type = 'success';
				$text = __( '保存し、接続テストに成功しました。', GACHIREAI_TEXT_DOMAIN );
				break;
			case 'warning':
				$type = 'warning';
				$text = __( '保存しました。接続テストで警告が出ました。', GACHIREAI_TEXT_DOMAIN );
				break;
			case 'error':
				$type = 'error';
				$text = __( '接続テストに失敗したため、保存しませんでした。', GACHIREAI_TEXT_DOMAIN );
				break;
			default:
				$type = 'success';
				$text = __( '保存しました。', GACHIREAI_TEXT_DOMAIN );
				break;
		}
		$key    = Common_Settings::TEST_TRANSIENT_PREFIX_PUBLIC . get_current_user_id();
		$detail = get_transient( $key );
		if ( false !== $detail ) {
			delete_transient( $key );
			$text .= ' ' . ( is_scalar( $detail ) ? (string) $detail : '' );
		}
		return array(
			array(
				'msg_type' => $type,
				'msg_text' => esc_html( $text ),
			),
		);
	}
}
