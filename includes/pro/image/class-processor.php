<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Image;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Processor {
	public static function square( string $binary, int $size = 512 ): array {
		return self::cover( $binary, $size, $size, 'image/png' );
	}
	public static function cover( string $binary, int $width, int $height, string $mime = 'image/jpeg' ): array {
		if ( '' === $binary ) {
			throw new \RuntimeException( esc_html__( '加工する画像がありません。', GACHIREAI_TEXT_DOMAIN ) );
		}
		if ( ! function_exists( 'wp_tempnam' ) || ! function_exists( 'wp_get_image_editor' ) ) {
			foreach ( array( 'file.php', 'image.php' ) as $include ) {
				$path = ABSPATH . 'wp-admin/includes/' . $include;
				if ( is_readable( $path ) ) {
					require_once $path;
				}
			}
		}
		if ( ! function_exists( 'wp_tempnam' ) || ! function_exists( 'wp_get_image_editor' ) ) {
			throw new \RuntimeException( esc_html__( '画像加工に必要な WordPress の機能がありません。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$input = wp_tempnam( 'gachireai-in-' );
		if ( ! is_string( $input ) || '' === $input || false === file_put_contents( $input, $binary ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			@unlink( $input ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			throw new \RuntimeException( esc_html__( '画像の一時ファイルを作成できませんでした。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$editor = wp_get_image_editor( $input );
		if ( is_wp_error( $editor ) ) {
			@unlink( $input ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			throw new \RuntimeException( sprintf(
				/* translators: %s: エラーメッセージ */
				esc_html__( '画像を読み込めませんでした: %s', GACHIREAI_TEXT_DOMAIN ),
				$editor->get_error_message()
			) );
		}
		$editor->set_quality( 88 );
		$resized = $editor->resize( max( 1, $width ), max( 1, $height ), true );
		if ( is_wp_error( $resized ) ) {
			@unlink( $input ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			throw new \RuntimeException( sprintf(
				/* translators: %s: エラーメッセージ */
				esc_html__( '画像を加工できませんでした: %s', GACHIREAI_TEXT_DOMAIN ),
				$resized->get_error_message()
			) );
		}
		$output = wp_tempnam( 'gachireai-out-' );
		$saved  = $editor->save( $output, $mime );
		@unlink( $input ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
		if ( is_wp_error( $saved ) ) {
			@unlink( $output ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			throw new \RuntimeException( sprintf(
				/* translators: %s: エラーメッセージ */
				esc_html__( '加工した画像を保存できませんでした: %s', GACHIREAI_TEXT_DOMAIN ),
				$saved->get_error_message()
			) );
		}
		$path = (string) ( $saved['path'] ?? $output );
		$data = is_readable( $path ) ? (string) file_get_contents( $path ) : '';
		if ( $path !== $output ) {
			@unlink( $output ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
		}
		@unlink( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
		if ( '' === $data ) {
			throw new \RuntimeException( esc_html__( '加工した画像を読み出せませんでした。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$info = Validator::image( $data );
		return array(
			'data'   => $data,
			'mime'   => (string) ( $saved['mime-type'] ?? $info['mime'] ),
			'width'  => (int) ( $saved['width'] ?? $info['width'] ),
			'height' => (int) ( $saved['height'] ?? $info['height'] ),
		);
	}
}
