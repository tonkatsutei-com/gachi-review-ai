<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks;
use Tonkatsutei\Gachi_Review_AI\Activator;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Site_Activator {
	public static function activate_new_site( \WP_Site $new_site ): void {
		if ( ! self::is_network_active() ) {
			return;
		}
		$blog_id = isset( $new_site->blog_id ) ? (int) $new_site->blog_id : 0;
		if ( $blog_id <= 0 ) {
			return;
		}
		$switched = false;
		if ( get_current_blog_id() !== $blog_id ) {
			switch_to_blog( $blog_id );
			$switched = true;
		}
		try {
			Activator::install_site();
		} finally {
			if ( $switched ) {
				restore_current_blog();
			}
		}
	}
	private static function is_network_active(): bool {
		if ( ! is_multisite() ) {
			return false;
		}
		$plugin = plugin_basename( GACHIREAI_PLUGIN_FILE );
		if ( function_exists( 'is_plugin_active_for_network' ) ) {
			return is_plugin_active_for_network( $plugin );
		}
		$active = get_site_option( 'active_sitewide_plugins', array() );
		return is_array( $active ) && isset( $active[ $plugin ] );
	}
}