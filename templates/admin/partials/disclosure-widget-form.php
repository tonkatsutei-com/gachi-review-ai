<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><p class="gachireai-widget-form">
	<label for="<?php echo wp_kses_post( $model['field_id'] ?? '' ); ?>"><?php echo wp_kses_post( $model['title_label'] ?? '' ); ?></label>
	<input class="widefat" id="<?php echo wp_kses_post( $model['field_id'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['field_name'] ?? '' ); ?>" type="text" value="<?php echo wp_kses_post( $model['title_value'] ?? '' ); ?>">
</p>
<p class="description"><?php echo wp_kses_post( $model['title_note'] ?? '' ); ?></p>
