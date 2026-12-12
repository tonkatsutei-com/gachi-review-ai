<?php
declare(strict_types=1);
if (!defined('ABSPATH')) {
	exit;
}
if ( ! function_exists( 'gachireai_render' ) ) {
	function gachireai_render( string $template, array $model = array() ): string {
		static $renderer = null;
		if ( null === $renderer ) {
			$renderer = new \Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer();
		}
		return $renderer->render( $template, $model );
	}
}
spl_autoload_register(
	static function ( string $class ): void {
		$prefix = 'Tonkatsutei\\Gachi_Review_AI\\';
		if ( 0 !== strncmp( $class, $prefix, strlen( $prefix ) ) ) {
			return;
		}
		$relative = substr( $class, strlen( $prefix ) );
		$parts    = explode( '\\', $relative );
		$name     = array_pop( $parts );
		$dirs     = array_map( 'strtolower', $parts );
		$base = GACHIREAI_PLUGIN_DIR . 'includes/';
		if ( ! empty( $dirs ) ) {
			$base .= implode( '/', $dirs ) . '/';
		}
		$name_slug  = strtolower( str_replace( '_', '-', $name ) );
		$candidates = array(
			$base . 'class-' . $name_slug . '.php',
			$base . 'interface-' . $name_slug . '.php',
		);
		foreach ( $candidates as $file ) {
			if ( is_readable( $file ) ) {
				require_once $file;
				return;
			}
		}
	}
);
