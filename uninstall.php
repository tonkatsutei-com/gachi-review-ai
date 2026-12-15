<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if (!defined('WP_UNINSTALL_PLUGIN')) {
	exit;
}
global $wpdb;
$options = array(
	'gachireai_site_profile',
	'gachireai_db_version',
	'gachireai_settings',
	'gachireai_migrated_ec_to_scope',
	'gachireai_font_custom',
	'gachireai_policy_page_seeded',
	'gachireai_policy_page_id',
	'gachireai_policy_page_created',
	'gachireai_image_levels',
	'gachi_site_profile',
	'gachi_db_version',
);
$table_suffixes = array(
	'gachireai_threads',
	'gachireai_comments',
	'gachireai_events',
	'gachireai_candidates',
	'gachireai_genres',
	'gachireai_products',
	'gachireai_prices',
	'gachi_threads',
	'gachi_comments',
	'gachi_events',
	'gachi_candidates',
);
$gachireai_cleanup_site = static function () use ( $wpdb, $options, $table_suffixes ): void {
	foreach ( $options as $option ) {
		delete_option( $option );
	}
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- アンインストール時の一括削除（1 回だけ実行し、キャッシュは不要）。
	$gachireai_option_names = $wpdb->get_col(
		$wpdb->prepare(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- テーブル名は WordPress の固定プロパティ。
			"SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s",
			$wpdb->esc_like( 'gachireai_' ) . '%'
		)
	);
	foreach ( (array) $gachireai_option_names as $gachireai_option_name ) {
		delete_option( (string) $gachireai_option_name );
	}
	$gachireai_cron = _get_cron_array();
	if ( is_array( $gachireai_cron ) ) {
		foreach ( $gachireai_cron as $gachireai_hooks ) {
			if ( ! is_array( $gachireai_hooks ) ) {
				continue;
			}
			foreach ( array_keys( $gachireai_hooks ) as $gachireai_hook ) {
				if ( 0 === strpos( (string) $gachireai_hook, 'gachireai_' ) ) {
					wp_unschedule_hook( (string) $gachireai_hook );
				}
			}
		}
	}
	foreach ( $table_suffixes as $suffix ) {
		$table = $wpdb->prefix . $suffix;
		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- テーブル名は固定文字列。
		$wpdb->query( "DROP TABLE IF EXISTS {$table}" );
	}
};
if ( is_multisite() ) {
	$sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $sites as $blog_id ) {
		$blog_id  = (int) $blog_id;
		$switched = false;
		if ( get_current_blog_id() !== $blog_id ) {
			switch_to_blog( $blog_id );
			$switched = true;
		}
		$gachireai_cleanup_site();
		if ( $switched ) {
			restore_current_blog();
		}
	}
} else {
	$gachireai_cleanup_site();
}
delete_site_option( 'gachireai_common_settings' );
