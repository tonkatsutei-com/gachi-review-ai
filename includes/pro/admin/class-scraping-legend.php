<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Service_Catalog;
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
final class Scraping_Legend {
	public static function model(): array {
		$items = array();
		foreach ( Service_Catalog::used_by_descriptions() as $tag ) {
			$items[] = array(
				'tag_key'         => esc_attr( $tag['key'] ),
				'tag_label'       => esc_html( $tag['label'] ),
				'tag_description' => esc_html( $tag['description'] ),
			);
		}
		return $items;
	}
	public static function render_common( array $model ): void {
		if ( empty( $model['tag_descriptions'] ) ) {
			return;
		}
		try {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートが HTML を出力し、値は PHP 側でエスケープ済み。
			echo ( new Php_Renderer() )->render( 'admin/partials/scraping-legend', $model );
		} catch ( \RuntimeException $e ) {
			return;
		}
	}
	public static function tags( string $service_id ): array {
		$items = array();
		foreach ( Service_Catalog::used_by_tags( $service_id ) as $tag ) {
			$items[] = array(
				'tag_key'   => esc_attr( $tag['key'] ),
				'tag_label' => esc_html( $tag['label'] ),
			);
		}
		return $items;
	}
}
