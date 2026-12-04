<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php  ?>
<?php if ( ! empty( $model['has_title'] ) ) : ?>
<div class="gachireai-disclosure-widget__title" role="heading" aria-level="2"><?php echo wp_kses_post( $model['title'] ?? '' ); ?></div>
<?php endif; ?>
<?php if ( ! empty( $model['disclosure_items'] ) ) : ?>
<div class="gachireai-disclosure">
	<?php foreach ( $model['disclosure_items'] as $item ) : ?>
	<p class="gachireai-disclosure__item"><?php echo wp_kses_post( $item['text'] ?? '' ); ?></p>
	<?php endforeach; ?>
</div>
<?php endif; ?>
