<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Affiliate;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
final class Box_Renderer {
	public const DEFAULT_PATTERN = 'p01';
	public const DISCLOSURE = '本記事にはアフィリエイトリンクが含まれます。商品の購入により、当サイトが報酬を受け取ることがあります。';
	public static function patterns(): array {
		$labels = array();
		foreach ( self::pattern_keys() as $key ) {
			$labels[ $key ] = substr( $key, 1 );
		}
		$allowed  = array_values( (array) apply_filters( 'gachireai_card_patterns', array( self::DEFAULT_PATTERN ) ) );
		$filtered = array_intersect_key( $labels, array_flip( $allowed ) );
		return array() === $filtered ? $labels : $filtered;
	}
	public static function pattern_keys(): array {
		$keys = array();
		for ( $i = 1; $i <= 10; $i++ ) {
			$keys[] = sprintf( 'p%02d', $i );
		}
		return $keys;
	}
	public static function all_patterns(): array {
		return self::patterns();
	}
	public static function normalize_pattern( string $pattern ): string {
		return array_key_exists( $pattern, self::patterns() ) ? $pattern : self::DEFAULT_PATTERN;
	}
	public static function product_link( array $item, bool $plain = false, string $class = '', array $settings = array() ): string {
		$item_url = trim( (string) ( $item['item_url'] ?? '' ) );
		if ( $plain ) {
			return $item_url;
		}
		if ( '' !== $item_url && '' !== $class && method_exists( $class, 'page_affiliate_url' ) ) {
			$affiliate = (string) ( new $class() )->page_affiliate_url( $item_url, $settings );
			if ( '' !== $affiliate ) {
				return $affiliate;
			}
		}
		return $item_url;
	}
	public function render( array $item, array $searches, bool $is_cta, string $product_name, string $pattern = self::DEFAULT_PATTERN, bool $plain_links = false, string $provider_class = '', array $provider_settings = array() ): string {
		$matched = trim( (string) ( $item['item_name'] ?? '' ) );
		$name    = '' !== $matched ? $matched : trim( $product_name );
		$price   = (int) ( $item['item_price'] ?? 0 );
		$image   = trim( (string) ( $item['image_url'] ?? '' ) );
		$fetched_at = trim( (string) ( $item['price_fetched_at'] ?? '' ) );
		$note_date  = '';
		if ( '' !== $fetched_at ) {
			$formatted = mysql2date( 'Y年n月j日 H:i', $fetched_at, false );
			if ( is_string( $formatted ) && '' !== $formatted ) {
				$note_date = sprintf(
					/* translators: %s: 価格を取得した日時（例: 2026年10月18日 18:14） */
					__( '価格は %s現在です。', GACHIREAI_TEXT_DOMAIN ),
					$formatted
				);
			}
		}
		$link = self::product_link( $item, $plain_links, $provider_class, $provider_settings );
		$buttons = array();
		foreach ( $searches as $search ) {
			$url = trim( (string) ( $search['url'] ?? '' ) );
			if ( '' === $url ) {
				continue;
			}
			$icon  = trim( (string) ( $search['icon'] ?? '' ) );
			$label = (string) ( $search['label'] ?? '' );
			if ( '' === $icon ) {
				/* translators: %s: EC の表示名（例: 楽天市場） */
				$label = sprintf( __( '%sで検索', GACHIREAI_TEXT_DOMAIN ), $label );
			}
			$buttons[] = array(
				'search_ec'       => esc_attr( (string) ( $search['slug'] ?? '' ) ),
				'search_url'      => esc_url( $url ),
				'search_label'    => esc_html( $label ),
				'search_icon'     => esc_url( $icon ),
				'search_has_icon' => '' !== $icon,
			);
		}
		$model = array(
			'affiliate_pattern'        => esc_attr( self::normalize_pattern( $pattern ) ),
			'affiliate_cta'            => $is_cta,
			'affiliate_title'          => $is_cta
				? esc_html__( 'この商品をチェックする', GACHIREAI_TEXT_DOMAIN )
				: '',
			'affiliate_has_image'      => '' !== $image,
			'affiliate_image_url'      => esc_url( $image ),
			'affiliate_has_image_link' => '' !== $link,
			'affiliate_image_link'     => esc_url( $link ),
			'affiliate_product_name'   => esc_html( $name ),
			'affiliate_has_link'       => '' !== $link,
			'affiliate_link'           => esc_url( $link ),
			'affiliate_has_price'      => 0 < $price,
			'affiliate_price'          => 0 < $price ? esc_html( number_format_i18n( $price ) . '円' ) : '',
			'affiliate_has_price_note'        => 0 < $price,
			'affiliate_has_price_note_date'   => '' !== $note_date,
			'affiliate_price_note_date'       => esc_html( $note_date ),
			'affiliate_price_note_disclaimer' => esc_html__( 'ご購入時は販売サイトで最新価格をご確認ください。', GACHIREAI_TEXT_DOMAIN ),
			'affiliate_searches'       => $buttons,
			'affiliate_disclosure'     => esc_html( self::DISCLOSURE ),
		);
		return ( new Php_Renderer() )->render( 'article/affiliate-box', $model );
	}
}
