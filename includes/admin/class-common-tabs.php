<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Common_Tabs {
	public const PAGE_SLUG = 'gachi-review-ai-common';
	public const TAB_DASHBOARD = 'dashboard';
	public const TAB_ASP = 'asp';
	public const TAB_LLM = 'llm';
	public const TAB_SCRAPING = 'scraping';
	public const TAB_REVIEW = 'review';
	public const TAB_MAINTENANCE = 'maintenance';
	public static function slugs(): array {
		$slugs = array(
			self::TAB_DASHBOARD,
			self::TAB_ASP,
			self::TAB_LLM,
			self::TAB_REVIEW,
			self::TAB_MAINTENANCE,
		);
		return array_values( array_filter( (array) apply_filters( 'gachireai_common_admin_tabs', $slugs ) ) );
	}
	public static function label( string $tab ): string {
		$labels = (array) apply_filters(
			'gachireai_common_admin_tab_labels',
			array(
				self::TAB_ASP         => __( 'ASP設定', GACHIREAI_TEXT_DOMAIN ),
				self::TAB_LLM         => __( 'AI設定', GACHIREAI_TEXT_DOMAIN ),
				self::TAB_REVIEW      => __( 'レビュー設定', GACHIREAI_TEXT_DOMAIN ),
				self::TAB_MAINTENANCE => __( 'メンテナンス', GACHIREAI_TEXT_DOMAIN ),
			)
		);
		return (string) ( $labels[ $tab ] ?? __( 'ダッシュボード', GACHIREAI_TEXT_DOMAIN ) );
	}
	public static function heading( string $tab ): string {
		/* translators: %s: タブ名（例: ダッシュボード / AI設定） */
		return sprintf( __( '（共通）%s', GACHIREAI_TEXT_DOMAIN ), self::label( $tab ) );
	}
	public static function current(): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示の切替のみ（state を変えない）。
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( (string) $_GET['tab'] ) ) : '';
		return in_array( $tab, self::slugs(), true ) ? $tab : self::TAB_DASHBOARD;
	}
	public static function url( string $tab, array $args = array() ): string {
		$url = add_query_arg( 'tab', $tab, network_admin_url( 'admin.php?page=' . self::PAGE_SLUG ) );
		return array() === $args ? $url : add_query_arg( $args, $url );
	}
	public static function models( string $current ): array {
		$tabs = array();
		foreach ( self::slugs() as $tab ) {
			$tabs[] = array(
				'tab_label'  => esc_html( self::label( $tab ) ),
				'tab_url'    => esc_url( self::url( $tab ) ),
				'tab_active' => ( $tab === $current ),
			);
		}
		return $tabs;
	}
}
