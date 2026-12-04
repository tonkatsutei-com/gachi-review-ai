<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?>/* 商品カードのスタイル（③サイト設定の「商品ボックス設定」。サイト全体の設定）。
   表示切り替え（価格・商品名）とカラー（商品名・枠・ボタン・装飾の 4 色。ボタンは塗りつぶしの文字色も）を持つ。
   値は PHP 側（Affiliate\Card_Settings）で検証済みのものだけが入る。 */
<?php if ( ! empty( $model['card_hide_price'] ) ) : ?>
.gachireai-affiliate .gachireai-affiliate__price,
.gachireai-affiliate .gachireai-affiliate__offer-price {
	display: none;
}
<?php endif; ?>
<?php if ( ! empty( $model['card_hide_name'] ) ) : ?>
.gachireai-affiliate .gachireai-affiliate__name {
	display: none;
}
<?php endif; ?>
<?php if ( ! empty( $model['card_hide_disclosure'] ) ) : ?>
.gachireai-affiliate .gachireai-affiliate__disclosure {
	display: none;
}
<?php endif; ?>
<?php if ( ! empty( $model['card_color_name'] ) ) : ?>
.gachireai-affiliate {
	--gachireai-name: <?php echo wp_kses_post( $model['card_color_name'] ); ?>;
}
<?php endif; ?>
<?php if ( ! empty( $model['card_color_frame'] ) ) : ?>
.gachireai-affiliate {
	--gachireai-border: <?php echo wp_kses_post( $model['card_color_frame'] ); ?>;
}
<?php endif; ?>
<?php if ( ! empty( $model['card_color_button'] ) ) : ?>
.gachireai-affiliate {
	--gachireai-button: <?php echo wp_kses_post( $model['card_color_button'] ); ?>;
}
<?php endif; ?>
<?php if ( ! empty( $model['card_color_button_text'] ) ) : ?>
.gachireai-affiliate {
	--gachireai-button-text: <?php echo wp_kses_post( $model['card_color_button_text'] ); ?>;
}
<?php endif; ?>
<?php if ( ! empty( $model['card_color_decoration'] ) ) : ?>
.gachireai-affiliate {
	--gachireai-accent: <?php echo wp_kses_post( $model['card_color_decoration'] ); ?>;
}
<?php endif; ?>
