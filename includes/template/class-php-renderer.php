<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Template;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Php_Renderer {
	public const EXTENSION = '.php';
	private const TEMPLATE_DIR = 'templates';
	public function render( string $template, array $model = array() ): string {
		$path = $this->locate( $template );
		if ( null !== $path ) {
			return $this->render_file( $path, $model );
		}
		throw new \RuntimeException(
			esc_html( sprintf( 'テンプレートが見つかりません: %s%s', $template, self::EXTENSION ) )
		);
	}
	public function exists( string $template ): bool {
		return null !== $this->locate( $template );
	}
	public function locate( string $template ): ?string {
		$relative = trim( str_replace( '\\', '/', $template ) );
		if (
			'' === $relative
			|| false !== strpos( $relative, "\0" )
			|| false !== strpos( $relative, '..' )
			|| str_starts_with( $relative, '/' )
			|| false !== strpos( $relative, ':' )
		) {
			return null;
		}
		$file = GACHIREAI_PLUGIN_DIR . self::TEMPLATE_DIR . '/' . $relative . self::EXTENSION;
		return is_readable( $file ) ? $file : null;
	}
	private function render_file( string $path, array $model ): string {
		$level = ob_get_level();
		ob_start();
		try {
			include $path;
		} catch ( \Throwable $e ) {
			while ( ob_get_level() > $level ) {
				ob_end_clean();
			}
			throw new \RuntimeException(
				esc_html( sprintf( 'テンプレートの描画に失敗しました: %s', $path ) ),
				0,
				$e
			);
		}
		return (string) ob_get_clean();
	}
}
