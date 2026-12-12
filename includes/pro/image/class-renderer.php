<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Image;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Event_Logger;
use Tonkatsutei\Gachi_Review_AI\Image\Font_Catalog;
use Tonkatsutei\Gachi_Review_AI\Image\Font_Manager;
use Tonkatsutei\Gachi_Review_AI\Image\Media;
use Tonkatsutei\Gachi_Review_AI\Image\Text_Overlay;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Profile;
final class Renderer {
	public static function eyecatch( int $post_id, string $title, array $product, Site_Profile $profile, bool $force, Settings $settings, int $width, int $height ): array {
		$image = $settings->image();
		$api_key = $settings->image_api_key( $image );
		if ( '' === $api_key ) {
			return array(
				'status'        => 'skipped',
				'message'       => __( '画像生成の設定が未設定のため、アイキャッチ画像を生成していません。「AI設定」タブで設定してください。', GACHIREAI_TEXT_DOMAIN ),
				'attachment_id' => 0,
				'url'           => '',
				'warnings'      => array(),
			);
		}
		if ( ! $force && function_exists( 'has_post_thumbnail' ) && has_post_thumbnail( $post_id ) ) {
			return array(
				'status'        => 'skipped',
				'message'       => __( 'アイキャッチ画像が既に設定されているため、生成しませんでした。', GACHIREAI_TEXT_DOMAIN ),
				'attachment_id' => 0,
				'url'           => '',
				'warnings'      => array(),
			);
		}
		$provider = Manager::provider_for( $image, $api_key );
		$builder  = new Prompt_Builder( $settings, $profile );
		$prompt   = $builder->eyecatch_prompt( $title, $product );
		$generated = Manager::generate(
			$provider,
			$prompt,
			array(
				'steps'           => (int) $image['steps'],
				'aspect_ratio'    => '16:9',
				'size'            => '1536x1024',
				'quality'         => 'low',
				'output_format'   => 'jpeg',
				'fallback_prompt' => $builder->safe_eyecatch_prompt(),
			)
		);
		$processed = Processor::cover( $generated['data'], $width, $height, 'image/jpeg' );
		$warnings  = array();
		$data      = $processed;
		if ( '1' === $image['text_overlay'] ) {
			$font_path = Font_Manager::resolve(
				(string) ( $image['font'] ?? Font_Catalog::DEFAULT_FONT ),
				(string) ( $image['font_weight'] ?? Font_Catalog::DEFAULT_WEIGHT )
			);
			$overlay = Text_Overlay::apply(
				$processed['data'],
				array(
					'site_name'    => (string) ( $profile->get_site_elements()['site_name'] ?? '' ),
					'title'        => $title,
					'product_name' => (string) ( $product['product_name'] ?? '' ),
				),
				(string) $image['text_side'],
				$font_path
			);
			if ( '' !== $overlay['warning'] ) {
				$warnings[] = (string) $overlay['warning'];
			}
			$data = array(
				'data'   => $overlay['data'],
				'mime'   => $overlay['mime'],
				'width'  => $width,
				'height' => $height,
			);
		}
		$filename = 'gachireai-eyecatch-' . $post_id . '-' . gmdate( 'Ymd-His' ) . '-' . wp_generate_password( 6, false, false ) . '.jpg';
		$alt      = sprintf(
			/* translators: %s: 記事タイトル */
			__( '記事「%s」のアイキャッチ画像', GACHIREAI_TEXT_DOMAIN ),
			mb_substr( wp_strip_all_tags( $title ), 0, 60 )
		);
		$attachment_id = Media::store(
			$data,
			$filename,
			wp_strip_all_tags( $title ),
			$alt,
			array(
				'_gachireai_image_kind'         => 'eyecatch',
				'_gachireai_image_prompt'       => $prompt,
				'_gachireai_image_provider'     => (string) $image['provider'],
				'_gachireai_image_model'        => $generated['model'],
				'_gachireai_image_generated_at' => time(),
			),
			$post_id
		);
		if ( ! set_post_thumbnail( $post_id, $attachment_id ) ) {
			throw new \RuntimeException( esc_html__( '画像は保存できましたが、アイキャッチに設定できませんでした（テーマがアイキャッチに対応しているか確認してください）。', GACHIREAI_TEXT_DOMAIN ) );
		}
		if ( (int) get_post_thumbnail_id( $post_id ) !== $attachment_id ) {
			throw new \RuntimeException(
				sprintf(
					/* translators: %d: 添付 ID */
					esc_html__( '画像は保存できましたが、アイキャッチに設定されませんでした（添付 ID: %d）。メディアの画像を確認してください。', GACHIREAI_TEXT_DOMAIN ),
					$attachment_id
				)
			);
		}
		update_post_meta( $post_id, 'gachireai_eyecatch_attachment_id', $attachment_id );
		update_post_meta( $post_id, 'gachireai_eyecatch_prompt', $prompt );
		update_post_meta( $post_id, 'gachireai_eyecatch_provider', (string) $image['provider'] );
		update_post_meta( $post_id, 'gachireai_eyecatch_model', $generated['model'] );
		update_post_meta( $post_id, 'gachireai_eyecatch_generated_at', time() );
		update_post_meta( $post_id, 'gachireai_eyecatch_text_warning', implode( ' / ', $warnings ) );
		return array(
			'status'        => 'generated',
			'message'       => __( 'アイキャッチ画像を生成し、記事に設定しました。', GACHIREAI_TEXT_DOMAIN ),
			'attachment_id' => $attachment_id,
			'url'           => (string) wp_get_attachment_image_url( $attachment_id, 'full' ),
			'warnings'      => $warnings,
		);
	}
	public static function favicon( Settings $settings, Site_Profile $profile, int $size ): array {
		$image   = $settings->image();
		$api_key = $settings->image_api_key( $image );
		if ( '' === $api_key ) {
			throw new \RuntimeException( esc_html__( '画像生成の API キーが未設定です。「AI設定」タブで保存してください。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$provider  = Manager::provider_for( $image, $api_key );
		$builder   = new Prompt_Builder( $settings, $profile );
		$prompt    = $builder->favicon_prompt();
		$started   = microtime( true );
		$generated = Manager::generate(
			$provider,
			$prompt,
			array(
				'steps'           => (int) $image['steps'],
				'aspect_ratio'    => '1:1',
				'size'            => '1024x1024',
				'quality'         => 'low',
				'output_format'   => 'png',
				'fallback_prompt' => $builder->safe_favicon_prompt(),
			)
		);
		$processed = Processor::square( $generated['data'], $size );
		$site_name = (string) ( $profile->get_site_elements()['site_name'] ?? '' );
		$title     = '' !== $site_name
			? sprintf(
				/* translators: %s: サイト名 */
				__( '%s のファビコン', GACHIREAI_TEXT_DOMAIN ),
				$site_name
			)
			: __( 'サイトのファビコン', GACHIREAI_TEXT_DOMAIN );
		$filename = 'gachireai-favicon-' . gmdate( 'Ymd-His' ) . '-' . wp_generate_password( 6, false, false ) . '.png';
		$attachment_id = Media::store(
			$processed,
			$filename,
			$title,
			__( 'サイトのアイコン', GACHIREAI_TEXT_DOMAIN ),
			array(
				'_gachireai_image_kind'         => 'favicon',
				'_gachireai_image_prompt'       => $prompt,
				'_gachireai_image_provider'     => (string) $image['provider'],
				'_gachireai_image_model'        => $generated['model'],
				'_gachireai_image_generated_at' => time(),
			)
		);
		Event_Logger::record(
			Event_Logger::TYPE_SYSTEM,
			Event_Logger::LEVEL_INFO,
			__( 'ファビコンを生成しました。', GACHIREAI_TEXT_DOMAIN ),
			array(
				'provider' => (string) $image['provider'],
				'model'    => $generated['model'],
				'size'     => $size,
			),
			0,
			(int) round( ( microtime( true ) - $started ) * 1000 )
		);
		return array(
			'attachment_id' => $attachment_id,
			'url'           => (string) wp_get_attachment_image_url( $attachment_id, 'full' ),
			'message'       => __( 'ファビコンを生成しました。［保存］でサイトアイコンに反映されます。', GACHIREAI_TEXT_DOMAIN ),
		);
	}
	public static function profile( Settings $settings, Site_Profile $profile, int $size ): array {
		$image   = $settings->image();
		$api_key = $settings->image_api_key( $image );
		if ( '' === $api_key ) {
			throw new \RuntimeException( esc_html__( '画像生成の API キーが未設定です。「AI設定」タブで保存してください。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$provider = Manager::provider_for( $image, $api_key );
		$builder  = new Prompt_Builder( $settings, $profile );
		$prompt   = $builder->profile_prompt();
		$started  = microtime( true );
		$generated = Manager::generate(
			$provider,
			$prompt,
			array(
				'steps'           => (int) $image['steps'],
				'aspect_ratio'    => '1:1',
				'size'            => '1024x1024',
				'quality'         => 'low',
				'output_format'   => 'png',
				'fallback_prompt' => $builder->safe_profile_prompt(),
			)
		);
		$processed = Processor::square( $generated['data'], $size );
		$persona   = $profile->get_my_persona();
		$name      = wp_strip_all_tags( (string) ( $persona['name'] ?? '' ) );
		$title = '' !== trim( $name )
			? sprintf(
				/* translators: %s: マイペルソナの名前 */
				__( '%s のプロフィール画像', GACHIREAI_TEXT_DOMAIN ),
				$name
			)
			: __( 'プロフィール画像', GACHIREAI_TEXT_DOMAIN );
		$filename = 'gachireai-profile-' . gmdate( 'Ymd-His' ) . '-' . wp_generate_password( 6, false, false ) . '.png';
		$attachment_id = Media::store(
			$processed,
			$filename,
			$title,
			$title,
			array(
				'_gachireai_image_kind'         => 'profile',
				'_gachireai_image_prompt'       => $prompt,
				'_gachireai_image_provider'     => (string) $image['provider'],
				'_gachireai_image_model'        => $generated['model'],
				'_gachireai_image_generated_at' => time(),
			)
		);
		Event_Logger::record(
			Event_Logger::TYPE_SYSTEM,
			Event_Logger::LEVEL_INFO,
			__( 'プロフィール画像を生成しました。', GACHIREAI_TEXT_DOMAIN ),
			array(
				'provider' => (string) $image['provider'],
				'model'    => $generated['model'],
				'size'     => $size,
			),
			0,
			(int) round( ( microtime( true ) - $started ) * 1000 )
		);
		return array(
			'attachment_id' => $attachment_id,
			'url'           => (string) wp_get_attachment_image_url( $attachment_id, 'full' ),
			'message'       => __( 'プロフィール画像を生成しました。［保存］でプロフィール画像に反映されます。', GACHIREAI_TEXT_DOMAIN ),
		);
	}
	public static function top_eyecatch( Settings $settings, Site_Profile $profile, ?string $site_name, ?string $description, int $width, int $height ): array {
		$image   = $settings->image();
		$api_key = $settings->image_api_key( $image );
		if ( '' === $api_key ) {
			throw new \RuntimeException( esc_html__( '画像生成の API キーが未設定です。「AI設定」タブで保存してください。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$provider = Manager::provider_for( $image, $api_key );
		$builder  = new Prompt_Builder( $settings, $profile );
		$prompt   = $builder->top_eyecatch_prompt();
		$started  = microtime( true );
		$generated = Manager::generate(
			$provider,
			$prompt,
			array(
				'steps'           => (int) $image['steps'],
				'aspect_ratio'    => '16:9',
				'size'            => '1536x1024',
				'quality'         => 'low',
				'output_format'   => 'jpeg',
				'fallback_prompt' => $builder->safe_top_eyecatch_prompt(),
			)
		);
		$processed = Processor::cover( $generated['data'], $width, $height, 'image/jpeg' );
		$elements  = $profile->get_site_elements();
		$site_name   = null !== $site_name ? $site_name : (string) ( $elements['site_name'] ?? '' );
		$description = null !== $description ? $description : (string) ( $elements['description'] ?? '' );
		if ( '' === trim( $site_name ) ) {
			$site_name = (string) get_bloginfo( 'name' );
		}
		$warnings = array();
		$data     = $processed;
		$base_id  = 0;
		$title = '' !== $site_name
			? sprintf(
				/* translators: %s: サイト名 */
				__( '%s のトップページ用アイキャッチ', GACHIREAI_TEXT_DOMAIN ),
				$site_name
			)
			: __( 'トップページ用アイキャッチ', GACHIREAI_TEXT_DOMAIN );
		if ( '1' === $image['text_overlay'] && '' !== trim( $site_name ) ) {
			try {
				$base_id = Media::store(
					$processed,
					'gachireai-top-eyecatch-base-' . gmdate( 'Ymd-His' ) . '-' . wp_generate_password( 6, false, false ) . '.jpg',
					$title . '（背景）',
					'',
					array( '_gachireai_image_kind' => 'top_eyecatch_base' )
				);
			} catch ( \Throwable $e ) {
				$base_id = 0;
			}
			$font_path = Font_Manager::resolve(
				(string) ( $image['font'] ?? Font_Catalog::DEFAULT_FONT ),
				(string) ( $image['font_weight'] ?? Font_Catalog::DEFAULT_WEIGHT )
			);
			$overlay = Text_Overlay::apply(
				$processed['data'],
				array(
					'site_name'    => '',
					'title'        => $site_name,
					'product_name' => self::subtitle( $description ),
				),
				(string) $image['text_side'],
				$font_path
			);
			if ( '' !== (string) $overlay['warning'] ) {
				$warnings[] = (string) $overlay['warning'];
			}
			$data = array(
				'data'   => $overlay['data'],
				'mime'   => $overlay['mime'],
				'width'  => $width,
				'height' => $height,
			);
		}
		$filename = 'gachireai-top-eyecatch-' . gmdate( 'Ymd-His' ) . '-' . wp_generate_password( 6, false, false ) . '.jpg';
		$attachment_id = Media::store(
			$data,
			$filename,
			$title,
			$title,
			array(
				'_gachireai_image_kind'               => 'top_eyecatch',
				'_gachireai_image_prompt'             => $prompt,
				'_gachireai_image_provider'           => (string) $image['provider'],
				'_gachireai_image_model'              => $generated['model'],
				'_gachireai_image_generated_at'       => time(),
				'_gachireai_image_base_attachment_id' => $base_id,
				'_gachireai_image_text_warning'       => implode( ' / ', $warnings ),
			)
		);
		Event_Logger::record(
			Event_Logger::TYPE_SYSTEM,
			Event_Logger::LEVEL_INFO,
			__( 'トップページ用アイキャッチを生成しました。', GACHIREAI_TEXT_DOMAIN ),
			array(
				'provider' => (string) $image['provider'],
				'model'    => $generated['model'],
				'size'     => $width . 'x' . $height,
			),
			0,
			(int) round( ( microtime( true ) - $started ) * 1000 )
		);
		$message = __( 'トップページ用アイキャッチを生成しました。［保存］でトップページに反映されます。', GACHIREAI_TEXT_DOMAIN );
		if ( array() !== $warnings ) {
			$message .= ' ' . implode( ' / ', $warnings );
		}
		return array(
			'attachment_id' => $attachment_id,
			'url'           => (string) wp_get_attachment_image_url( $attachment_id, 'full' ),
			'message'       => $message,
		);
	}
	private static function subtitle( string $description ): string {
		$description = trim( (string) preg_replace( '/\s+/u', ' ', $description ) );
		if ( '' === $description ) {
			return '';
		}
		return 60 < mb_strlen( $description )
			? mb_substr( $description, 0, 60 ) . '…'
			: $description;
	}
	public static function dialogue_mentee( Settings $settings, Site_Profile $profile, array $character, int $size ): array {
		$image   = $settings->image();
		$api_key = $settings->image_api_key( $image );
		$builder = new Prompt_Builder( $settings, $profile );
		$prompt  = $builder->dialogue_mentee_prompt( $character );
		$provider = Manager::provider_for( $image, $api_key );
		$started  = microtime( true );
		$generated = Manager::generate(
			$provider,
			$prompt,
			array(
				'steps'           => (int) $image['steps'],
				'aspect_ratio'    => '1:1',
				'size'            => '1024x1024',
				'quality'         => 'low',
				'output_format'   => 'png',
				'fallback_prompt' => $builder->safe_dialogue_mentee_prompt(),
			)
		);
		$processed = Processor::square( $generated['data'], $size );
		$name  = (string) ( $character['name'] ?? '' );
		$title = '' !== $name
			? sprintf(
				/* translators: %s: メンティーの名前 */
				__( '%s（メンティー）の画像', GACHIREAI_TEXT_DOMAIN ),
				$name
			)
			: __( 'メンティーの画像', GACHIREAI_TEXT_DOMAIN );
		$attachment_id = Media::store(
			$processed,
			'gachireai-dialogue-mentee-' . gmdate( 'Ymd-His' ) . '-' . wp_generate_password( 6, false, false ) . '.png',
			$title,
			$title,
			array(
				'_gachireai_image_kind'         => 'dialogue_mentee',
				'_gachireai_image_prompt'       => $prompt,
				'_gachireai_image_provider'     => (string) ( $image['provider'] ?? '' ),
				'_gachireai_image_model'        => (string) ( $generated['model'] ?? '' ),
				'_gachireai_image_generated_at' => time(),
			)
		);
		Event_Logger::record(
			Event_Logger::TYPE_SYSTEM,
			Event_Logger::LEVEL_INFO,
			__( '対話形式のメンティーを生成しました。', GACHIREAI_TEXT_DOMAIN ),
			array(
				'provider' => (string) ( $image['provider'] ?? '' ),
				'model'    => (string) ( $generated['model'] ?? '' ),
				'kind'     => 'dialogue_mentee',
			),
			0,
			(int) round( ( microtime( true ) - $started ) * 1000 )
		);
		return array(
			'attachment_id' => $attachment_id,
			'url'           => (string) wp_get_attachment_image_url( $attachment_id, 'full' ),
			'message'       => __( 'メンティーを生成しました。', GACHIREAI_TEXT_DOMAIN ),
		);
	}
}
