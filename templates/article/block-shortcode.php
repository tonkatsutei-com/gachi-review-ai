<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><!-- wp:shortcode -->
<?php echo wp_kses_post( $model['block_shortcode'] ?? '' ); ?>
<!-- /wp:shortcode -->
