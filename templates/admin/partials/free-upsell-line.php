<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><p class="gachireai-free-upsell-line"><?php echo wp_kses_post( $model['message'] ?? '' ); ?> <a href="<?php echo esc_url( $model['url'] ?? '' ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $model['label'] ?? '' ); ?></a></p>
