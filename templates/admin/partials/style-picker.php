<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><tr class="gachireai-field" data-gachireai-style-picker>
	<th scope="row"><?php echo wp_kses_post( $model['label'] ?? '' ); ?></th>
	<td>
		<div class="gachireai-style-picker">
			<select name="<?php echo wp_kses_post( $model['family_name'] ?? '' ); ?>" class="gachireai-style-picker__family" data-gachireai-style-family data-gachireai-driver="style_family">
				<?php if ( ! empty( $model['family_options'] ) ) : ?>
					<?php foreach ( $model['family_options'] as $option ) : ?>
						<option value="<?php echo wp_kses_post( $option['value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['selected'] ) ? ' selected' : '' ); ?><?php echo wp_kses_post( ! empty( $option['disabled'] ) ? ' disabled' : '' ); ?>><?php echo wp_kses_post( $option['label'] ?? '' ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
			<?php
			$style_options = (array) ( $model['style_options'] ?? array() );
			$has_category  = false;
			foreach ( $style_options as $opt ) {
				if ( ! empty( $opt['category'] ) ) {
					$has_category = true;
					break;
				}
			}
			?>
			<select name="<?php echo wp_kses_post( $model['style_name'] ?? '' ); ?>" class="gachireai-style-picker__style" data-gachireai-style-sub<?php echo wp_kses_post( empty( $style_options ) ? ' hidden' : '' ); ?>>
				<?php if ( $has_category ) : ?>
					<?php
					$groups = array();
					$order  = array();
					foreach ( $style_options as $opt ) {
						$cat = (string) ( $opt['category'] ?? '' );
						if ( ! isset( $groups[ $cat ] ) ) {
							$groups[ $cat ] = array( 'label' => (string) ( $opt['category_label'] ?? '' ), 'items' => array() );
							$order[]        = $cat;
						}
						$groups[ $cat ]['items'][] = $opt;
					}
					?>
					<?php foreach ( $order as $cat ) : ?>
						<?php if ( '' !== $cat ) : ?>
							<optgroup label="<?php echo wp_kses_post( $groups[ $cat ]['label'] ); ?>">
						<?php endif; ?>
						<?php foreach ( $groups[ $cat ]['items'] as $option ) : ?>
							<option value="<?php echo wp_kses_post( $option['value'] ?? '' ); ?>" data-family="<?php echo wp_kses_post( $option['family'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['selected'] ) ? ' selected' : '' ); ?>><?php echo wp_kses_post( $option['label'] ?? '' ); ?></option>
						<?php endforeach; ?>
						<?php if ( '' !== $cat ) : ?>
							</optgroup>
						<?php endif; ?>
					<?php endforeach; ?>
				<?php elseif ( ! empty( $style_options ) ) : ?>
					<?php foreach ( $style_options as $option ) : ?>
						<option value="<?php echo wp_kses_post( $option['value'] ?? '' ); ?>" data-family="<?php echo wp_kses_post( $option['family'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['selected'] ) ? ' selected' : '' ); ?>><?php echo wp_kses_post( $option['label'] ?? '' ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>
		<?php ?>
		<template data-gachireai-style-sub-template>
			<?php if ( ! empty( $model['style_template'] ) ) : ?>
				<?php foreach ( $model['style_template'] as $option ) : ?>
					<option value="<?php echo wp_kses_post( $option['value'] ?? '' ); ?>" data-family="<?php echo wp_kses_post( $option['family'] ?? '' ); ?>" data-category="<?php echo wp_kses_post( $option['category'] ?? '' ); ?>" data-category-label="<?php echo wp_kses_post( $option['category_label'] ?? '' ); ?>"><?php echo wp_kses_post( $option['label'] ?? '' ); ?></option>
				<?php endforeach; ?>
			<?php endif; ?>
		</template>
		<?php if ( ! empty( $model['description'] ) ) : ?>
			<p class="description"><?php echo wp_kses_post( $model['description'] ); ?></p>
		<?php endif; ?>
	</td>
</tr>
