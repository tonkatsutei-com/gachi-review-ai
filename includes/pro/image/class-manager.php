<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Image;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Affiliate\Connection_Status;
use Tonkatsutei\Gachi_Review_AI\Image\Provider;
use Tonkatsutei\Gachi_Review_AI\Image\Provider_Exception;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Providers\Cloudflare_Provider;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Providers\Google_Provider;
use Tonkatsutei\Gachi_Review_AI\Pro\Image\Providers\Openai_Provider;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\Policy\Features;
final class Manager {
	private const MAX_RETRIES = 1;
	private static array $retry_delays = array( 2 );
	public static function is_available( array $image, Settings $settings ): bool {
		$provider = (string) ( $image['provider'] ?? '' );
		$model    = Catalog::normalize_model( $provider, (string) ( $image['model'] ?? '' ) );
		if ( ! Catalog::has( $provider ) || '' === $model || '' === $settings->image_api_key( $image ) ) {
			return false;
		}
		if ( ! Connection_Status::is_verified( 'image', $settings ) ) {
			return false;
		}
		if ( Catalog::CLOUDFLARE === $provider ) {
			return 1 === preg_match( '/^[a-f0-9]{32}$/i', trim( (string) ( $image['account_id'] ?? '' ) ) );
		}
		return true;
	}
	public static function provider( array $image, string $api_key ): Provider {
		$provider = (string) ( $image['provider'] ?? Catalog::CLOUDFLARE );
		$model    = Catalog::normalize_model( $provider, (string) ( $image['model'] ?? '' ) );
		self::assert_ready( $api_key, $model );
		$instance = match ( $provider ) {
			Catalog::CLOUDFLARE => new Cloudflare_Provider(
				(string) ( $image['account_id'] ?? '' ),
				$api_key,
				$model,
				(int) ( $image['steps'] ?? 4 )
			),
			Catalog::GOOGLE     => new Google_Provider( $api_key, $model ),
			Catalog::OPENAI     => new Openai_Provider( $api_key, $model ),
			default             => null,
		};
		if ( null === $instance ) {
			throw new \RuntimeException( esc_html__( '未対応の画像生成AIが選択されています。', GACHIREAI_TEXT_DOMAIN ) );
		}
		return $instance;
	}
	public static function provider_for( array $image, string $api_key ): Provider {
		if ( self::gateway_enabled() ) {
			$provider = (string) ( $image['provider'] ?? Catalog::CLOUDFLARE );
			$model    = Catalog::normalize_model( $provider, (string) ( $image['model'] ?? '' ) );
			self::assert_ready( $api_key, $model );
			$gateway = new Gateway_Provider( $image, $api_key );
			return $gateway;
		}
		return self::provider( $image, $api_key );
	}
	public static function gateway_enabled(): bool {
		if ( ! Gateway_Client::is_configured() ) {
			return false;
		}
		return Features::capabilities()->can_generate_image();
	}
	private static function assert_ready( string $api_key, string $model ): void {
		if ( '' === trim( $api_key ) ) {
			throw new \RuntimeException( esc_html__( '画像生成AIの API キーが未設定です。「AI設定」タブで保存してください。', GACHIREAI_TEXT_DOMAIN ) );
		}
		if ( '' === $model ) {
			throw new \RuntimeException( esc_html__( '画像生成AIのモデル名を解決できませんでした。モデル名を確認してください。', GACHIREAI_TEXT_DOMAIN ) );
		}
	}
	public static function generate( Provider $provider, string $prompt, array $opts = array() ): array {
		$attempt = 0;
		while ( true ) {
			try {
				return $provider->generate( $prompt, $opts );
			} catch ( Provider_Exception $e ) {
				if ( ! $e->is_retryable() || $attempt >= self::MAX_RETRIES ) {
					throw $e;
				}
				++$attempt;
				sleep( self::$retry_delays[ $attempt - 1 ] ?? 2 );
			}
		}
	}
	public static function test( Provider $provider ): array {
		try {
			return $provider->test();
		} catch ( \Throwable $e ) {
			return array(
				'type'    => 'error',
				'message' => Validator::scrub( $e->getMessage(), '' ),
			);
		}
	}
}
