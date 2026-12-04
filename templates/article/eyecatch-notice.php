<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php  ?>
<?php if ( ! empty( $model['notice_text'] ) ) : ?>
<p class="gachireai-eyecatch-notice"><?php echo wp_kses_post( $model['notice_text'] ); ?></p>
<?php endif; ?>
