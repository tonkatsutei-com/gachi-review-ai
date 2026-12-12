<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Source_Clients;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Connection_Status;
use Tonkatsutei\Gachi_Review_AI\Article\Ai_Review;
use Tonkatsutei\Gachi_Review_AI\Article\Source_Settings;
use Tonkatsutei\Gachi_Review_AI\Common\Store as Common_Store;
use Tonkatsutei\Gachi_Review_AI\Ec\Ec_Review_Use;
use Tonkatsutei\Gachi_Review_AI\Policy\Features;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\Youtube\YouTube_Client;
use Tonkatsutei\Gachi_Review_AI\Youtube\YouTube_Collector;
final class Data_Setup extends Screen {
	public const AJAX_ACTION_SAVE = 'gachireai_save_data_setup';
	public const AJAX_ACTION_PROPOSE = 'gachireai_propose_data_setup';
	private const YOUTUBE_GROUP = 'youtube';
	private const COMMON_GROUP = Source_Settings::GROUP;
	private const PARTNER_GROUP = Source_Settings::PARTNER_GROUP;
	private const REWRITE_GROUP = Ec_Review_Use::GROUP;
	private const AI_REVIEW_GROUP = 'ai_review';
	private const ACTION = 'save_data_setup';
	private const NONCE_ACTION = 'gachireai_save_data_setup';
	private const ACTION_FIELD = 'gachireai_action';
	private const SAVED_ARG = 'gachireai_data_saved';
	private const ERROR_ARG = 'gachireai_data_error';
	private const PROPOSE_FIELD = 'gachireai_propose';
	private const SAVE_FIELD = 'gachireai_save';
	private array $save_errors = array();
	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$this->render_template( 'admin/data-setup', $this->model() );
	}
	public function maybe_save(): void {
		if ( wp_doing_ajax() ) {
			return;
		}
		if ( ! isset( $_POST[ self::ACTION_FIELD ] ) ) {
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
		if ( isset( $_POST[ self::COPY_FIELD ] ) ) {
			$copy = sanitize_key( wp_unslash( (string) $_POST[ self::COPY_FIELD ] ) );
			if ( is_multisite()
				&& in_array( $copy, Settings::COMMON_GROUPS, true )
				&& in_array( $copy, $this->groups(), true ) ) {
				$this->add_pending_copy( $copy );
				wp_safe_redirect( Tabs::url( Tabs::TAB_REVIEW ) );
				exit;
			}
		}
		$this->save();
		if ( array() !== $this->save_errors ) {
			wp_safe_redirect( Tabs::url( Tabs::TAB_REVIEW, array( self::ERROR_ARG => '1' ) ) );
			exit;
		}
		wp_safe_redirect( Tabs::url( Tabs::TAB_REVIEW, array( self::SAVED_ARG => '1' ) ) );
		exit;
	}
	public function ajax_save(): void {
		$this->guard_ajax( self::NONCE_ACTION );
		$saved = $this->save();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は guard_ajax で検証済み。
		$section = isset( $_POST[ self::SAVE_FIELD ] ) ? sanitize_key( wp_unslash( (string) $_POST[ self::SAVE_FIELD ] ) ) : '';
		if ( ! in_array( $section, $this->groups(), true ) ) {
			$section = self::AI_REVIEW_GROUP;
		}
		$ai_review_errors = $this->save_errors[ self::AI_REVIEW_GROUP ] ?? array();
		if ( array() !== $ai_review_errors ) {
			$error_messages = array();
			foreach ( $ai_review_errors as $error ) {
				$error_messages[] = $this->message( 'error', esc_html( $error ) );
			}
			$this->send_form_html(
				fn(): string => $this->render_template_string(
					'admin/data-setup-form',
					$this->form_fields( array( self::AI_REVIEW_GROUP => $error_messages ), $this->posted_values() )
				)
			);
			return;
		}
		$message = $saved
			? $this->message( 'success', esc_html__( '保存しました。', GACHIREAI_TEXT_DOMAIN ) )
			: $this->message( 'error', esc_html__( '保存できませんでした。画面を再読み込みしてから、もう一度お試しください。', GACHIREAI_TEXT_DOMAIN ) );
		$this->send_form_html(
			fn(): string => $this->render_template_string(
				'admin/data-setup-form',
				$this->form_fields( array( $section => array( $message ) ) )
			)
		);
	}
	public function ajax_propose(): void {
		$this->guard_ajax( self::NONCE_ACTION );
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は guard_ajax で検証済み。
		$section = isset( $_POST[ self::PROPOSE_FIELD ] ) ? sanitize_key( wp_unslash( (string) $_POST[ self::PROPOSE_FIELD ] ) ) : '';
		$values = $this->posted_values();
		if ( ! Source_Clients::data_setup_is_proposable( $section ) ) {
			$this->send_form_html(
				fn(): string => $this->render_template_string(
					'admin/data-setup-form',
					$this->form_fields(
						array(),
						$values,
						array(),
						array(),
						array( $this->message( 'error', esc_html__( 'AI 提案の対象を判別できませんでした。画面を再読み込みしてから、もう一度お試しください。', GACHIREAI_TEXT_DOMAIN ) ) )
					)
				)
			);
			return;
		}
		try {
			$pending = $this->propose( $section );
		} catch ( \Throwable $e ) {
			$this->send_form_html(
				fn(): string => $this->render_template_string(
					'admin/data-setup-form',
					$this->form_fields(
						array(),
						$values,
						array(),
						array( $section => array( $this->message( 'error', esc_html( $e->getMessage() ) ) ) )
					)
				)
			);
			return;
		}
		$this->send_form_html(
			fn(): string => $this->render_template_string(
				'admin/data-setup-form',
				$this->form_fields(
					array(),
					$values,
					array( $section => $pending ),
					array( $section => array( $this->message( 'success', esc_html__( "AI 提案を入力欄へ入れました。\n内容を確認して「保存」を押してください。", GACHIREAI_TEXT_DOMAIN ) ) ) )
				)
			)
		);
	}
	private function posted_values(): array {
		$settings = new Settings();
		$values   = array();
		foreach ( $this->groups() as $group ) {
			$current          = (array) $settings->get( $group, array() );
			$values[ $group ] = $this->sanitize( $this->posted( $group ), $current, $group );
		}
		return $values;
	}
	private function groups(): array {
		return array_merge(
			array(
				self::AI_REVIEW_GROUP,
				self::COMMON_GROUP,
				self::PARTNER_GROUP,
				self::REWRITE_GROUP,
				self::YOUTUBE_GROUP,
			),
			Source_Clients::data_setup_groups()
		);
	}
	private function propose( string $section ): array {
		return Source_Clients::data_setup_propose( $section );
	}
	private function save(): bool {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し元（maybe_save / guard_ajax）で検証済み。
		$section = isset( $_POST[ self::SAVE_FIELD ] ) ? sanitize_key( wp_unslash( (string) $_POST[ self::SAVE_FIELD ] ) ) : '';
		$groups = Features::capabilities()->is_free_distribution()
			? array( self::COMMON_GROUP, self::PARTNER_GROUP, self::YOUTUBE_GROUP )
			: $this->groups();
		foreach ( $groups as $group ) {
			$this->apply_common_switch( $group );
		}
		foreach ( $groups as $group ) {
			$this->clear_pending_copy( $group );
		}
		$settings = new Settings();
		foreach ( $groups as $group ) {
			if ( $settings->uses_common( $group ) ) {
				continue;
			}
			$posted  = $this->posted( $group );
			$current = (array) $settings->get( $group, array() );
			$clean   = $this->sanitize( $posted, $current, $group );
			if ( Features::capabilities()->is_free_distribution() && self::PARTNER_GROUP === $group ) {
				$clean[ Source_Settings::PARTNER_GACHI_KEY ] = 'youtube';
			}
			if ( self::AI_REVIEW_GROUP === $group ) {
				$min = (int) ( $clean[ Ai_Review::KEY_COUNT ] ?? Ai_Review::DEFAULT_COUNT );
				$max = (int) ( $clean[ Ai_Review::KEY_PUBLISHED_MAX ] ?? Ai_Review::DEFAULT_PUBLISHED_MAX );
				if ( $max < $min ) {
					$this->save_errors[ self::AI_REVIEW_GROUP ][] = Ai_Review::published_max_error();
					continue;
				}
			}
			$settings->set( $group, array_merge( $current, $clean ) );
			if ( '' === $section || $section === $group ) {
				$this->record_connection( $group, $settings );
			}
		}
		if ( array() === $this->save_errors ) {
			$this->record_setting_save( __( 'レビュー設定', GACHIREAI_TEXT_DOMAIN ) );
		}
		return array() === $this->save_errors;
	}
	private function record_connection( string $group, Settings $settings ): void {
		if ( self::YOUTUBE_GROUP === $group ) {
			$values = (array) $settings->get( $group, array() );
			$key    = trim( (string) ( $values['api_key'] ?? '' ) );
			if ( '' === $key ) {
				Connection_Status::mark_unverified( $group, $settings );
				return;
			}
			$this->apply_connection_result( $group, ( new YouTube_Client() )->test( $key ), $settings );
			return;
		}
		$test = Source_Clients::data_setup_test_connection( $group, (array) $settings->get( $group, array() ) );
		if ( null !== $test ) {
			$this->apply_connection_result( $group, $test, $settings );
		}
	}
	private function apply_connection_result( string $group, array $test, Settings $settings ): void {
		if ( ! empty( $test['connected'] ) ) {
			Connection_Status::mark_verified( $group, $settings );
		} else {
			Connection_Status::mark_unverified( $group, $settings );
		}
	}
	private function sanitize( array $raw, array $current, string $group = '' ): array {
		return ( new Form( $this->definitions( $group ) ) )->sanitize( $raw, $current );
	}
	private function posted( string $group = '' ): array {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し元（maybe_save / guard_ajax）で検証済み。
		return isset( $_POST[ $group ] ) && is_array( $_POST[ $group ] )
			? (array) wp_unslash( $_POST[ $group ] )
			: array();
	}
	private function model(): array {
		return array(
			'page_title' => esc_html__( 'レビュー設定', GACHIREAI_TEXT_DOMAIN ),
			'notices'    => $this->notices(),
			'tabs'       => $this->tab_nav(),
			'forms'      => array( $this->form_fields() ),
		);
	}
	private function notices(): array {
		$notices = array();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示のみのフラグ（state を変えない）。
		if ( isset( $_GET[ self::ERROR_ARG ] ) ) {
			$notices[] = $this->notice( 'error', esc_html( Ai_Review::published_max_error() ) );
		}
		foreach ( $this->status_notices() as $notice ) {
			$notices[] = $notice;
		}
		return $notices;
	}
	private function status_notices(): array {
		$notices  = array();
		$settings = new Settings();
		$missing  = array();
		$missing = Source_Clients::data_setup_missing();
		if ( array() !== $missing ) {
			$notices[] = $this->notice(
				'warning',
				esc_html(
					sprintf(
						/* translators: %s: 未入力の項目名（「・」区切り）。 */
						__( '%s を入力して「保存」を押してください（AI 提案も使えます）。', GACHIREAI_TEXT_DOMAIN ),
						implode( '・', $missing )
					)
				)
			);
		}
		return $notices;
	}
	private function form_fields( array $messages = array(), ?array $values = null, array $pending = array(), array $header_messages = array(), array $form_messages = array() ): array {
		$settings = new Settings();
		$groups   = $this->groups();
		if ( null === $values ) {
			$values = array();
			foreach ( $groups as $group ) {
				$values[ $group ] = (array) $settings->get( $group, array() );
			}
		}
		$common_store = new Common_Store();
		foreach ( $groups as $group ) {
			if ( $this->has_pending_copy( $group ) ) {
				$values[ $group ] = array_merge( (array) ( $values[ $group ] ?? array() ), (array) $common_store->get( $group, array() ) );
			}
		}
		foreach ( $groups as $group ) {
			$values[ $group ] = array_merge( (array) ( $values[ $group ] ?? array() ), (array) ( $pending[ $group ] ?? array() ) );
		}
		$sections = $this->sections( $values, $messages, $header_messages );
		if ( Features::capabilities()->is_free_distribution() ) {
			$free_groups = array( self::COMMON_GROUP, self::PARTNER_GROUP, self::YOUTUBE_GROUP );
			$sections    = array_values(
				array_filter(
					$sections,
					static fn( array $section ): bool => in_array( (string) ( $section['section_key'] ?? '' ), $free_groups, true )
				)
			);
		}
		return array(
			'form_action'    => esc_url( Tabs::url( Tabs::TAB_REVIEW ) ),
			'hidden_fields'  => array(
				array(
					'name'  => esc_attr( self::ACTION_FIELD ),
					'value' => esc_attr( self::ACTION ),
				),
				array(
					'name'  => esc_attr( '_wpnonce' ),
					'value' => esc_attr( wp_create_nonce( self::NONCE_ACTION ) ),
				),
			),
			'sections'       => $sections,
			'submit_label'   => '',
			'submit_action'  => '',
			'submit_testing' => false,
			'form_messages'  => $form_messages,
		);
	}
	private function sections( array $values, array $messages, array $header_messages ): array {
		$youtube    = (array) ( $values[ self::YOUTUBE_GROUP ] ?? array() );
		$ai_review  = (array) ( $values[ self::AI_REVIEW_GROUP ] ?? array() );
		$common     = (array) ( $values[ self::COMMON_GROUP ] ?? array() );
		$partner    = (array) ( $values[ self::PARTNER_GROUP ] ?? array() );
		$rewrite    = (array) ( $values[ self::REWRITE_GROUP ] ?? array() );
		if ( Features::capabilities()->is_free_distribution() ) {
			return array(
				$this->section(
					self::COMMON_GROUP,
					__( '表示と保持', GACHIREAI_TEXT_DOMAIN ),
					__( '収集したレビュー（生データ）を保持する期間と、記事へ出典を表示する条件を決めます。', GACHIREAI_TEXT_DOMAIN ),
					array(
						array(
							'block_title'    => '',
							'fields'         => $this->form( self::COMMON_GROUP )->build_list( $common, array( 'credit', 'retention' ), self::COMMON_GROUP ),
							'block_buttons'  => array(),
							'block_messages' => array(),
						),
					),
					$messages[ self::COMMON_GROUP ] ?? array(),
					$header_messages[ self::COMMON_GROUP ] ?? array()
				),
				$this->section(
					self::PARTNER_GROUP,
					__( 'レビュー取得元', GACHIREAI_TEXT_DOMAIN ),
					__( "どこからレビューを取得するかを決めます。\nチェックしたサイトだけが取得対象になります。", GACHIREAI_TEXT_DOMAIN ),
					array(
						array(
							'block_title'    => '',
							'fields'         => $this->form( self::PARTNER_GROUP )->build_list( array_merge( $partner, array( Source_Settings::PARTNER_GACHI_KEY => 'youtube' ) ), array( Source_Settings::PARTNER_GACHI_KEY ), self::PARTNER_GROUP ),
							'block_buttons'  => array(),
							'block_messages' => array(),
						),
					),
					$messages[ self::PARTNER_GROUP ] ?? array(),
					$header_messages[ self::PARTNER_GROUP ] ?? array()
				),
				$this->section(
					self::YOUTUBE_GROUP,
					__( 'YouTube', GACHIREAI_TEXT_DOMAIN ),
					__( "商品名で YouTube を検索し、レビュー・開封動画のコメント（実ユーザーの声）を集めます。\nAPI キーは Google Cloud で「YouTube Data API v3」を有効にして発行します。", GACHIREAI_TEXT_DOMAIN ),
					array(
						array(
							'block_title'    => __( '接続', GACHIREAI_TEXT_DOMAIN ),
							'fields'         => $this->form( self::YOUTUBE_GROUP )->build_list( $youtube, array( 'api_key' ), self::YOUTUBE_GROUP, array() ),
							'block_buttons'  => array(),
							'block_messages' => array(),
						),
						array(
							'block_title'    => __( '検索', GACHIREAI_TEXT_DOMAIN ),
							'fields'         => $this->form( self::YOUTUBE_GROUP )->build_list( $youtube, array( 'terms', 'limit', 'period' ), self::YOUTUBE_GROUP, array() ),
							'block_buttons'  => array(),
							'block_messages' => array(),
						),
					),
					$messages[ self::YOUTUBE_GROUP ] ?? array(),
					$header_messages[ self::YOUTUBE_GROUP ] ?? array()
				),
			);
		}
		$youtube_overrides = array();
		if ( is_multisite() ) {
			$settings = new Settings();
			$youtube_overrides['api_key'] = array_merge( (array) ( $youtube_overrides['api_key'] ?? array() ), array( 'common_target' => self::YOUTUBE_GROUP ) );
			if ( $settings->uses_common( self::YOUTUBE_GROUP ) && ! $this->has_pending_copy( self::YOUTUBE_GROUP ) ) {
				$youtube_overrides['api_key'] = array_merge( $youtube_overrides['api_key'], array( 'field_disabled' => true ) );
			}
		}
		$sections = array(
			$this->section(
				self::AI_REVIEW_GROUP,
				__( '掲載数とAIによるレビュー生成', GACHIREAI_TEXT_DOMAIN ),
				__( '記事に掲載するレビューの最低数・最大数と、AIによるレビュー生成を設定します。', GACHIREAI_TEXT_DOMAIN ),
				array(
					array(
						'block_title'    => '',
						'fields'         => $this->form( self::AI_REVIEW_GROUP )->build_list( $ai_review, array( 'count', 'published_max', 'mode' ), self::AI_REVIEW_GROUP ),
						'block_buttons'  => array(),
						'block_messages' => array(),
					),
				),
				$messages[ self::AI_REVIEW_GROUP ] ?? array(),
				$header_messages[ self::AI_REVIEW_GROUP ] ?? array()
			),
			$this->section(
				self::COMMON_GROUP,
				__( '表示と保持', GACHIREAI_TEXT_DOMAIN ),
				__( '収集したレビュー（生データ）を保持する期間と、記事へ出典を表示する条件を決めます。', GACHIREAI_TEXT_DOMAIN ),
				array(
					array(
						'block_title'    => '',
						'fields'         => $this->form( self::COMMON_GROUP )->build_list( $common, array( 'credit', 'retention' ), self::COMMON_GROUP ),
						'block_buttons'  => array(),
						'block_messages' => array(),
					),
				),
				$messages[ self::COMMON_GROUP ] ?? array(),
				$header_messages[ self::COMMON_GROUP ] ?? array()
			),
			$this->section(
				self::PARTNER_GROUP,
				__( 'レビュー取得元', GACHIREAI_TEXT_DOMAIN ),
				__( "どこからレビューを取得するかを決めます。\nチェックしたサイトだけが取得対象になります。", GACHIREAI_TEXT_DOMAIN ),
				array(
					array(
						'block_title'    => '',
						'fields'         => $this->form( self::PARTNER_GROUP )->build_list(
							$partner,
							array( Source_Settings::PARTNER_EC_KEY, Source_Settings::PARTNER_SNS_KEY, Source_Settings::PARTNER_GACHI_KEY ),
							self::PARTNER_GROUP
						),
						'block_buttons'  => array(),
						'block_messages' => array(),
					),
				),
				$messages[ self::PARTNER_GROUP ] ?? array(),
				$header_messages[ self::PARTNER_GROUP ] ?? array()
			),
			$this->section(
				self::REWRITE_GROUP,
				__( 'リライト', GACHIREAI_TEXT_DOMAIN ),
				__( 'EC公式サイトから取得したレビューを、記事の素材としてどのように使うかを決めます。', GACHIREAI_TEXT_DOMAIN ),
				array(
					array(
						'block_title'    => '',
						'fields'         => $this->form( self::REWRITE_GROUP )->build_list( $rewrite, array( Ec_Review_Use::KEY_MODE ), self::REWRITE_GROUP ),
						'block_buttons'  => array(),
						'block_messages' => array(),
					),
				),
				$messages[ self::REWRITE_GROUP ] ?? array(),
				$header_messages[ self::REWRITE_GROUP ] ?? array()
			),
			$this->section(
				self::YOUTUBE_GROUP,
				__( 'YouTube', GACHIREAI_TEXT_DOMAIN ),
				__( "商品名で YouTube を検索し、レビュー・開封動画のコメント（実ユーザーの声）を集めます。\nAPI キーは Google Cloud で「YouTube Data API v3」を有効にして発行します。", GACHIREAI_TEXT_DOMAIN ),
				array(
					array(
						'block_title'    => __( '接続', GACHIREAI_TEXT_DOMAIN ),
						'fields'         => $this->form( self::YOUTUBE_GROUP )->build_list( $youtube, array( 'api_key' ), self::YOUTUBE_GROUP, $youtube_overrides ),
						'block_buttons'  => array(),
						'block_messages' => array(),
					),
					array(
						'block_title'    => __( '検索', GACHIREAI_TEXT_DOMAIN ),
						'fields'         => $this->form( self::YOUTUBE_GROUP )->build_list( $youtube, array( 'terms', 'limit', 'period' ), self::YOUTUBE_GROUP ),
						'block_buttons'  => array(),
						'block_messages' => array(),
					),
				),
				$messages[ self::YOUTUBE_GROUP ] ?? array(),
				$header_messages[ self::YOUTUBE_GROUP ] ?? array()
			),
		);
		return array_merge( $sections, $this->extra_sections( $values, $messages, $header_messages ) );
	}
	private function extra_sections( array $values, array $messages, array $header_messages ): array {
		$sections = array();
		foreach ( Source_Clients::data_setup_section_specs( $values ) as $spec ) {
			$group = (string) ( $spec['group'] ?? '' );
			if ( '' === $group || ! in_array( $group, $this->groups(), true ) ) {
				continue;
			}
			$current = (array) ( $values[ $group ] ?? array() );
			$blocks  = array();
			foreach ( (array) ( $spec['blocks'] ?? array() ) as $block ) {
				$blocks[] = array(
					'block_title'    => (string) ( $block['title'] ?? '' ),
					'fields'         => $this->form( $group )->build_list(
						$current,
						(array) ( $block['fields'] ?? array() ),
						$group,
						(array) ( $block['overrides'] ?? array() )
					),
					'block_buttons'  => array(),
					'block_messages' => array(),
				);
			}
			$sections[] = $this->section(
				$group,
				(string) ( $spec['title'] ?? '' ),
				(string) ( $spec['description'] ?? '' ),
				$blocks,
				$messages[ $group ] ?? array(),
				$header_messages[ $group ] ?? array()
			);
		}
		return $sections;
	}
	private function section( string $group, string $title, string $description, array $blocks, array $messages, array $propose_messages ): array {
		$is_editable = true;
		$proposable  = Source_Clients::data_setup_is_proposable( $group );
		foreach ( $blocks as $index => $block ) {
			$blocks[ $index ] += array(
				'block_head_buttons'  => array(),
				'block_head_messages' => array(),
			);
		}
		if ( $is_editable && $proposable && isset( $blocks[0] ) ) {
			$button = Source_Clients::data_setup_propose_button( $group, self::PROPOSE_FIELD, self::AJAX_ACTION_PROPOSE );
			if ( array() !== $button ) {
				$blocks[0]['block_head_buttons']  = array( $button );
				$blocks[0]['block_head_messages'] = $propose_messages;
			}
		}
		if ( ( self::YOUTUBE_GROUP === $group || Source_Clients::data_setup_has_connection( $group ) )
			&& Connection_Status::is_revoked( $group ) ) {
			$messages[] = $this->message( 'warning', esc_html( Connection_Status::revocation_message() ) );
		}
		return array(
			'section_key'      => esc_attr( $group ),
			'section_switch'   => $this->common_switch_model( $group ),
			'title'            => esc_html( $title ),
			'description'      => esc_html( $description ),
			'blocks'           => $blocks,
			'section_buttons'  => $is_editable ? array( $this->save_button( $group ) ) : array(),
			'section_messages' => $messages,
		);
	}
	private function save_button( string $group ): array {
		return array(
			'btn_name'     => esc_attr( self::SAVE_FIELD ),
			'btn_value'    => esc_attr( $group ),
			'btn_label'    => esc_html__( '保存', GACHIREAI_TEXT_DOMAIN ),
			'btn_primary'  => true,
			'btn_disabled' => false,
			'btn_title'    => '',
			'btn_action'   => esc_attr( self::AJAX_ACTION_SAVE ),
			'btn_testing'  => false,
		);
	}
	private function definitions( string $group = '' ): array {
		if ( self::COMMON_GROUP === $group ) {
			return $this->common_definitions();
		}
		if ( self::PARTNER_GROUP === $group ) {
			return $this->review_sources_definitions();
		}
		if ( self::REWRITE_GROUP === $group ) {
			return $this->rewrite_definitions();
		}
		if ( self::YOUTUBE_GROUP === $group ) {
			return $this->youtube_definitions();
		}
		if ( self::AI_REVIEW_GROUP === $group ) {
			return $this->ai_review_definitions();
		}
		return Source_Clients::data_setup_definitions( $group );
	}
	private function form( string $group = '' ): Form {
		return new Form( $this->definitions( $group ) );
	}
	private function period_definition(): array {
		return array(
			'label'       => __( '取得期間', GACHIREAI_TEXT_DOMAIN ),
			'type'        => 'select',
			'options'     => Source_Settings::period_options(),
			'default'     => (string) Source_Settings::DEFAULT_PERIOD_DAYS,
			'description' => __( 'この期間に投稿されたレビューを集めます。', GACHIREAI_TEXT_DOMAIN ),
		);
	}
	private function common_definitions(): array {
		return array(
			'credit'    => $this->credit_definition(),
			'retention' => $this->retention_definition(),
		);
	}
	private function review_sources_definitions(): array {
		if ( Features::capabilities()->is_free_distribution() ) {
			return array(
				Source_Settings::PARTNER_GACHI_KEY => array(
					'label'       => 'その他',
					'type'        => 'checkbox_multi',
					'options'     => array( 'youtube' => Source_Settings::source_label( 'youtube' ) ),
					'locked'      => array( 'youtube' ),
					'default'     => 'youtube',
					'description' => __( "チェックしたサイトを商品名で検索し、投稿をレビューとして集めます。\n※YouTube のみのため、チェックは外せません。", GACHIREAI_TEXT_DOMAIN ),
				),
			);
		}
		return Source_Clients::partner_rows();
	}
	private function rewrite_definitions(): array {
		return array(
			Ec_Review_Use::KEY_MODE => array(
				'label'       => __( 'EC公式サイトのレビュー', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'radio',
				'options'     => Ec_Review_Use::mode_options(),
				'default'     => Ec_Review_Use::DEFAULT_MODE,
				'description' => __( "楽天市場・Amazon・Yahoo!ショッピングのレビューは、各社のアフィリエイト規約で公式サイトのレビューの転載が禁止されています。\n取得したレビューを記事の素材としてどう使うかを選びます。", GACHIREAI_TEXT_DOMAIN ),
			),
		);
	}
	private function retention_definition(): array {
		return array(
			'label'       => __( 'データ保持', GACHIREAI_TEXT_DOMAIN ),
			'type'        => 'radio',
			'options'     => Source_Settings::retention_options(),
			'default'     => (string) Source_Settings::DEFAULT_RETENTION_DAYS,
			'description' => __( "収集した生データ（元の投稿とコメント）をデータベースに保存しておく期間です。\n期間を過ぎても生成した記事内容は削除されず残ります。", GACHIREAI_TEXT_DOMAIN ),
		);
	}
	private function credit_definition(): array {
		return array(
			'label'       => __( '出典表示', GACHIREAI_TEXT_DOMAIN ),
			'type'        => 'radio',
			'options'     => Source_Settings::credit_options(),
			'default'     => Source_Settings::DEFAULT_CREDIT,
			'description' => Features::capabilities()->is_free_distribution()
				? __( "記事へ出典元を表示する条件です。\n「表示する」= 引用ブロックと段落・箇条書きの末尾に表示します。\n「引用ブロックのみ表示」= 引用ブロックだけに出典を表示します。\n「表示しない」= 出典を表示しません。", GACHIREAI_TEXT_DOMAIN )
				: __( "記事へ出典元を表示する条件です。\n「表示する」= 引用ブロックと段落・箇条書きの末尾に表示します。\n「引用ブロックのみ表示」= 引用ブロックだけに出典を表示します。\n「表示しない」= 出典を表示しません。\n※ただし、AIが生成したレビューを含む場合は、設定に関わらず出典を表示しません。", GACHIREAI_TEXT_DOMAIN ),
		);
	}
	private function ai_review_definitions(): array {
		return array(
			Ai_Review::KEY_COUNT => array(
				'label'       => __( '最低掲載数', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'number',
				'min'         => Ai_Review::MIN_COUNT,
				'max'         => Ai_Review::max_count(),
				'default'     => (string) Ai_Review::DEFAULT_COUNT,
				'description' => Features::capabilities()->is_free_distribution()
					? __( "記事に掲載するレビューの最低数です。\n「掲載最大数」はこの数以上にしてください。", GACHIREAI_TEXT_DOMAIN )
					: __( "記事に掲載するレビューの最低数です。\n使用できるレビューがこの数に満たない場合の挙動を、下の「AI生成」で選びます。\n「掲載最大数」はこの数以上にしてください。", GACHIREAI_TEXT_DOMAIN ),
			),
			Ai_Review::KEY_PUBLISHED_MAX => array(
				'label'       => __( '掲載最大数', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'number',
				'min'         => Ai_Review::MIN_PUBLISHED,
				'max'         => Ai_Review::max_published(),
				'default'     => (string) Ai_Review::DEFAULT_PUBLISHED_MAX,
				'description' => __( "記事に掲載するレビューの最大数です。\n使用できるレビューが多い場合でも、この数までを使用します。\n「最低掲載数」以上にしてください（それより小さい値は保存できません）。", GACHIREAI_TEXT_DOMAIN ),
			),
			Ai_Review::KEY_MODE  => array(
				'label'        => __( 'AI生成', GACHIREAI_TEXT_DOMAIN ),
				'type'         => 'radio',
				'options'      => Ai_Review::mode_options(),
				'options_html' => true,
				'plain_choices' => true,
				'default'      => Ai_Review::default_mode(),
				'disabled'     => Features::capabilities()->is_free()
					? array( Ai_Review::MODE_OFF, Ai_Review::MODE_FILL )
					: array(),
				'warning'      => Features::capabilities()->is_free()
					/* translators: %s: 配布版の呼称 */
					? sprintf( __( '%sでは「AI生成のみ」のみ選択できます。', GACHIREAI_TEXT_DOMAIN ), Features::capabilities()->distribution_label() )
					: '',
				'description'  => __( '使用できるレビューが最低掲載数に満たない時の挙動を選びます。', GACHIREAI_TEXT_DOMAIN ),
			),
		);
	}
	private function youtube_definitions(): array {
		return array(
			'api_key'   => array(
				'label'       => __( 'API キー', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'placeholder' => __( 'YouTube Data API v3 の API キー', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( 'Google Cloud で「YouTube Data API v3」を有効にして発行した API キーを貼り付けます。', GACHIREAI_TEXT_DOMAIN ),
			),
			'terms'     => array(
				'label'       => __( '検索時付加語', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'text',
				'max'         => 200,
				'placeholder' => __( '例: レビュー, 開封', GACHIREAI_TEXT_DOMAIN ),
				'description' => __( "検索時に商品名へ付加する語（カンマ区切り）。\n空なら「商品名のみ」で検索します。\n既定は「レビュー」「開封」", GACHIREAI_TEXT_DOMAIN ),
			),
			'limit'     => array(
				'label'       => __( '取得の上限', GACHIREAI_TEXT_DOMAIN ),
				'type'        => 'select',
				'options'     => array(
					'3'  => __( '3 本', GACHIREAI_TEXT_DOMAIN ),
					'5'  => __( '5 本', GACHIREAI_TEXT_DOMAIN ),
					'10' => __( '10 本（上限）', GACHIREAI_TEXT_DOMAIN ),
				),
				'default'     => (string) YouTube_Collector::DEFAULT_VIDEO_LIMIT,
				'description' => __( '検索語ごとに採用する動画数の上限です（各動画のコメントは現状 50 件まで）。', GACHIREAI_TEXT_DOMAIN ),
			),
			'period'    => $this->period_definition(),
		);
	}
}
