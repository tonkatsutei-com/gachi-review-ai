<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><tr class="gachireai-eyecatch-group">
	<th scope="row"><?php echo wp_kses_post( $model['el_label'] ?? '' ); ?></th>
	<td>
		<div class="gachireai-font__preview" data-gachireai-font-preview-box>
			<img class="gachireai-font__preview-image" data-gachireai-font-preview-image alt=""<?php echo wp_kses_post( ! empty( $model['font_preview_image_url'] ) ? ' src="' . $model['font_preview_image_url'] . '"' : '' ); ?>>
			<span class="gachireai-font__preview-loading"><?php echo wp_kses_post( $model['font_preview_loading'] ?? '' ); ?></span>
		</div>
		<table class="form-table gachireai-eyecatch-group__table" role="presentation">
			<?php if ( ! empty( $model['group_items'] ) ) : ?>
				<?php foreach ( $model['group_items'] as $group_item ) : ?>
					<?php if ( ! empty( $group_item['el_is_font'] ) ) : ?>
						<?php echo gachireai_render( 'admin/partials/font-field', $group_item ); ?>
					<?php endif; ?>
					<?php if ( ! empty( $group_item['el_is_image'] ) ) : ?>
						<?php echo gachireai_render( 'admin/partials/field', $group_item ); ?>
					<?php endif; ?>
					<?php if ( ! empty( $group_item['el_is_field'] ) ) : ?>
						<?php echo gachireai_render( 'admin/partials/field', $group_item ); ?>
					<?php endif; ?>
				<?php endforeach; ?>
			<?php endif; ?>
		</table>
	</td>
</tr>
