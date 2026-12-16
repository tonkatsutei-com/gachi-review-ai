<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Multisite {
	public static function is_enabled_on_current_blog(): bool {
		if ( ! is_multisite() ) {
			return true;
		}
		if ( self::allows_multisite() ) {
			return true;
		}
		return self::main_site_id() === get_current_blog_id();
	}
	private static function allows_multisite(): bool {
		return (bool) apply_filters( 'gachireai_multisite_allowed', false );
	}
	public static function is_main_site(): bool {
		return is_multisite() && self::main_site_id() === get_current_blog_id();
	}
	private static function main_site_id(): int {
		if ( function_exists( 'get_main_site_id' ) ) {
			return (int) get_main_site_id();
		}
		if ( function_exists( 'get_current_site' ) ) {
			$site = get_current_site();
			if ( is_object( $site ) && isset( $site->blog_id ) ) {
				return (int) $site->blog_id;
			}
		}
		return 1;
	}
}
