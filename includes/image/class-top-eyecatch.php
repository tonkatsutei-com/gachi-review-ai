<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Image;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Event_Logger;
use Tonkatsutei\Gachi_Review_AI\Policy\Features;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Profile;
final class Top_Eyecatch {
	private const WIDTH  = 1200;
	private const HEIGHT = 630;
	private Settings $settings;
	private Site_Profile $profile;
	public function __construct( ?Settings $settings = null, ?Site_Profile $profile = null ) {
		$this->settings = $settings ?? new Settings();
		$this->profile  = $profile ?? new Site_Profile();
	}
	public function is_available(): bool {
		$image = $this->settings->image();
		if ( Image_Catalog::is_simple_style( Features::capabilities()->effective_image_style( (string) ( $image['style'] ?? '' ) ) ) ) {
			return Simple_Image::is_available();
		}
		return Image_Clients::manager_available( $image, $this->settings );
	}
	public function generate( ?string $site_name = null, ?string $description = null ): array {
		$image   = $this->settings->image();
		if ( Image_Catalog::is_simple_style( Features::capabilities()->effective_image_style( (string) ( $image['style'] ?? '' ) ) ) ) {
			return $this->generate_simple( $image, $site_name, $description );
		}
		$result = Image_Clients::renderer(
			'top_eyecatch',
			array( $this->settings, $this->profile, $site_name, $description, self::WIDTH, self::HEIGHT ),
			null
		);
		if ( is_array( $result ) ) {
			return $result;
		}
		throw new \RuntimeException( esc_html__( '画像を生成できませんでした。', GACHIREAI_TEXT_DOMAIN ) );
	}
	private function generate_simple( array $image, ?string $site_name, ?string $description ): array {
		$elements    = $this->profile->get_site_elements();
		$site_name   = null !== $site_name ? $site_name : (string) ( $elements['site_name'] ?? '' );
		$description = null !== $description ? $description : (string) ( $elements['description'] ?? '' );
		if ( '' === trim( $site_name ) ) {
			$site_name = (string) get_bloginfo( 'name' );
		}
		$style = Features::capabilities()->effective_image_style( (string) ( $image['style'] ?? '' ) );
		$pattern    = Image_Catalog::pattern_for_category( (string) ( $image['pattern'] ?? '' ), $style );
		$param_seed = (string) ( $image['pattern_params'] ?? '' );
		$processed = Simple_Image::eyecatch( $pattern, $param_seed );
		$title = '' !== trim( $site_name )
			? sprintf(
				/* translators: %s: サイト名 */
				__( '%s のトップページ用アイキャッチ', GACHIREAI_TEXT_DOMAIN ),
				$site_name
			)
			: __( 'トップページ用アイキャッチ', GACHIREAI_TEXT_DOMAIN );
		$warnings = array();
		$data     = $processed;
		$base_id  = 0;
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
				'width'  => self::WIDTH,
				'height' => self::HEIGHT,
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
				'_gachireai_image_provider'           => 'simple',
				'_gachireai_image_model'              => 'gd',
				'_gachireai_image_generated_at'       => time(),
				'_gachireai_image_base_attachment_id' => $base_id,
				'_gachireai_image_text_warning'       => implode( ' / ', $warnings ),
			)
		);
		Event_Logger::record(
			Event_Logger::TYPE_SYSTEM,
			Event_Logger::LEVEL_INFO,
			__( 'シンプルなトップページ用アイキャッチを生成しました。', GACHIREAI_TEXT_DOMAIN ),
			array(
				'provider' => 'simple',
				'size'     => self::WIDTH . 'x' . self::HEIGHT,
			)
		);
		$message = __( 'シンプルなトップページ用アイキャッチを生成しました。［保存］でトップページに反映されます。', GACHIREAI_TEXT_DOMAIN );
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
}
