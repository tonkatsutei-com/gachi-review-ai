<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php  ?>
<div class="gachireai-color">
	<input type="text" id="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['value'] ?? '' ); ?>" class="gachireai-color__text regular-text"<?php echo wp_kses_post( ! empty( $model['placeholder'] ) ? ' placeholder="' . $model['placeholder'] . '"' : '' ); ?>>
	<button type="button" class="gachireai-color__toggle" aria-haspopup="listbox" aria-expanded="false" aria-label="<?php echo wp_kses_post( $model['label'] ?? '' ); ?>">▼</button>
	<input type="color" class="gachireai-color__picker" value="<?php echo wp_kses_post( $model['color_value'] ?? '' ); ?>" aria-label="<?php echo wp_kses_post( $model['label'] ?? '' ); ?>">
	<ul class="gachireai-color__list" role="listbox" aria-label="<?php echo wp_kses_post( $model['label'] ?? '' ); ?>" hidden>
		<?php if ( ! empty( $model['color_options'] ) ) : ?>
			<?php foreach ( $model['color_options'] as $option ) : ?>
				<li class="gachireai-color__option" role="option" data-gachireai-color-value="<?php echo wp_kses_post( $option['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['opt_hex'] ) ? ' data-gachireai-color-hex="' . $option['opt_hex'] . '"' : '' ); ?>>
					<?php if ( ! empty( $option['opt_hex'] ) ) : ?>
						<span class="gachireai-color__swatch" style="background:<?php echo wp_kses_post( $option['opt_hex'] ); ?>;" aria-hidden="true"></span>
					<?php endif; ?>
					<span class="gachireai-color__label"><?php echo wp_kses_post( $option['opt_label'] ?? '' ); ?></span>
				</li>
			<?php endforeach; ?>
		<?php endif; ?>
	</ul>
</div>
