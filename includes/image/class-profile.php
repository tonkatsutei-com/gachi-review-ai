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
final class Profile {
	private const SIZE = 512;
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
	public function generate(): array {
		$image   = $this->settings->image();
		if ( Image_Catalog::is_simple_style( Features::capabilities()->effective_image_style( (string) ( $image['style'] ?? '' ) ) ) ) {
			return $this->generate_simple( $image );
		}
		$result = Image_Clients::renderer( 'profile', array( $this->settings, $this->profile, self::SIZE ), null );
		if ( is_array( $result ) ) {
			return $result;
		}
		throw new \RuntimeException( esc_html__( '画像を生成できませんでした。', GACHIREAI_TEXT_DOMAIN ) );
	}
	private function generate_simple( array $image ): array {
		$style = Features::capabilities()->effective_image_style( (string) ( $image['style'] ?? '' ) );
		$pattern    = Image_Catalog::pattern_for_category( (string) ( $image['pattern'] ?? '' ), $style );
		$param_seed = (string) ( $image['pattern_params'] ?? '' );
		$avoid_icon = (string) get_option( 'gachireai_last_profile_icon', '' );
		$generated = Simple_Image::profile( $pattern, $param_seed, $avoid_icon );
		update_option( 'gachireai_last_profile_icon', (string) ( $generated['icon'] ?? '' ), false );
		$persona   = $this->profile->get_my_persona();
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
			$generated,
			$filename,
			$title,
			$title,
			array(
				'_gachireai_image_kind'         => 'profile',
				'_gachireai_image_provider'     => 'simple',
				'_gachireai_image_model'        => 'gd',
				'_gachireai_image_generated_at' => time(),
			)
		);
		Event_Logger::record(
			Event_Logger::TYPE_SYSTEM,
			Event_Logger::LEVEL_INFO,
			__( 'シンプルなプロフィール画像を生成しました。', GACHIREAI_TEXT_DOMAIN ),
			array(
				'provider' => 'simple',
				'size'     => 512,
			)
		);
		return array(
			'attachment_id' => $attachment_id,
			'url'           => (string) wp_get_attachment_image_url( $attachment_id, 'full' ),
			'message'       => __( 'シンプルなプロフィール画像を生成しました。［保存］でプロフィール画像に反映されます。', GACHIREAI_TEXT_DOMAIN ),
		);
	}
}
