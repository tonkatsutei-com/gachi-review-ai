<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php  ?>
<?php if ( ! empty( $model['checkboxes'] ) ) : ?>
	<?php foreach ( $model['checkboxes'] as $option ) : ?>
		<label<?php echo wp_kses_post( ! empty( $option['opt_disabled'] ) ? ' class="gachireai-checkbox--disabled"' : '' ); ?>><input type="checkbox" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $option['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['opt_checked'] ) ? ' checked' : '' ); ?><?php echo wp_kses_post( ! empty( $option['opt_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $option['common_switch'] ) ? ' data-gachireai-common-switch="' . $option['common_switch'] . '"' : '' ); ?>> <?php echo wp_kses_post( $option['opt_label'] ?? '' ); ?></label>
	<?php endforeach; ?>
<?php endif; ?>
<?php if ( ! empty( $model['description'] ) ) : ?>
	<p class="description"><?php echo wp_kses_post( $model['description'] ); ?></p>
<?php endif; ?>
<?php if ( ! empty( $model['copy_visible'] ) ) : ?>
	<div class="gachireai-copy-common">
		<button type="submit" class="button" name="<?php echo wp_kses_post( $model['copy_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['copy_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $model['copy_disabled'] ) ? ' disabled' : '' ); ?> data-gachireai-copy-switch="<?php echo wp_kses_post( $model['copy_switch'] ?? '' ); ?>"><?php echo wp_kses_post( $model['copy_label'] ?? '' ); ?></button>
		<?php if ( ! empty( $model['copy_description'] ) ) : ?>
			<p class="description"><?php echo wp_kses_post( $model['copy_description'] ); ?></p>
		<?php endif; ?>
	</div>
<?php endif; ?>
