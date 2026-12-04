<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="notice notice-<?php echo wp_kses_post( $model['type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $model['text'] ?? '' ); ?></p></div>
