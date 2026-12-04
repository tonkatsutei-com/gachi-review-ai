<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><tr class="gachireai-field gachireai-font" data-gachireai-font-row>
	<th scope="row"><?php echo wp_kses_post( $model['el_label'] ?? '' ); ?></th>
	<td>
		<p class="gachireai-font__select">
			<select id="gachireai-font-family" name="<?php echo wp_kses_post( $model['font_name'] ?? '' ); ?>" aria-label="<?php echo wp_kses_post( $model['el_label'] ?? '' ); ?>" data-gachireai-font>
				<?php if ( ! empty( $model['font_options'] ) ) : ?>
					<?php foreach ( $model['font_options'] as $option ) : ?>
						<option value="<?php echo wp_kses_post( $option['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['opt_selected'] ) ? ' selected' : '' ); ?> data-gachireai-font-weights="<?php echo wp_kses_post( $option['opt_weights'] ?? '' ); ?>" data-gachireai-font-default-weight="<?php echo wp_kses_post( $option['opt_default_weight'] ?? '' ); ?>"><?php echo wp_kses_post( $option['opt_label'] ?? '' ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</p>
		<p class="gachireai-font__upload">
			<label class="gachireai-font__upload-title" for="gachireai-font-file"><?php echo wp_kses_post( $model['font_upload_title'] ?? '' ); ?></label>
			<input id="gachireai-font-file" type="file" name="<?php echo wp_kses_post( $model['font_file_name'] ?? '' ); ?>" accept="<?php echo wp_kses_post( $model['font_file_accept'] ?? '' ); ?>" data-gachireai-font-file>
			<button type="submit" class="button" name="<?php echo wp_kses_post( $model['font_upload_button'] ?? '' ); ?>" value="1" data-gachireai-ajax="<?php echo wp_kses_post( $model['font_upload_action'] ?? '' ); ?>"><?php echo wp_kses_post( $model['font_upload_label'] ?? '' ); ?></button>
		</p>
		<?php if ( ! empty( $model['font_messages'] ) ) : ?>
			<div class="gachireai-font__messages">
				<?php foreach ( $model['font_messages'] as $msg ) : ?>
					<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<p class="gachireai-font__weight">
			<label for="gachireai-font-weight"><?php echo wp_kses_post( $model['font_weight_label'] ?? '' ); ?></label>
			<select id="gachireai-font-weight" name="<?php echo wp_kses_post( $model['font_weight_name'] ?? '' ); ?>" data-gachireai-font-weight>
				<?php if ( ! empty( $model['font_weight_options'] ) ) : ?>
					<?php foreach ( $model['font_weight_options'] as $weight ) : ?>
						<option value="<?php echo wp_kses_post( $weight['weight_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $weight['weight_selected'] ) ? ' selected' : '' ); ?>><?php echo wp_kses_post( $weight['weight_label'] ?? '' ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</p>
		<?php if ( ! empty( $model['el_description'] ) ) : ?>
			<p class="description"><?php echo wp_kses_post( $model['el_description'] ); ?></p>
		<?php endif; ?>
	</td>
</tr>
