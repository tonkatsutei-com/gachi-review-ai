<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><tr class="gachireai-field<?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' gachireai-field--disabled' : '' ); ?>"<?php echo wp_kses_post( ! empty( $model['row_depends_on'] ) ? ' data-gachireai-depends="' . $model['row_depends_on'] . '" data-gachireai-value="' . ( $model['row_depends_values'] ?? '' ) . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['disabled_by'] ) ? ' data-gachireai-disabled-by="' . $model['disabled_by'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['common_target'] ) ? ' data-gachireai-common-target="' . $model['common_target'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['field_locked'] ) ? ' data-gachireai-locked="1"' : '' ); ?>>
	<?php if ( empty( $model['is_headless'] ) ) : ?>
		<?php if ( ! empty( $model['is_choice'] ) ) : ?>
			<th scope="row"><?php echo wp_kses_post( $model['label'] ?? '' ); ?></th>
		<?php elseif ( ! empty( $model['is_readonly'] ) ) : ?>
			<th scope="row"><?php echo wp_kses_post( $model['label'] ?? '' ); ?></th>
		<?php else : ?>
			<th scope="row">
				<label for="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>"><?php echo wp_kses_post( $model['label'] ?? '' ); ?></label>
				<?php if ( ! empty( $model['field_header_buttons'] ) ) : ?>
					<div class="gachireai-field__actions gachireai-field__actions--header">
						<?php foreach ( $model['field_header_buttons'] as $button ) : ?>
							<button type="submit"<?php echo wp_kses_post( ! empty( $button['btn_name'] ) ? ' name="' . $button['btn_name'] . '" value="' . ( $button['btn_value'] ?? '' ) . '"' : '' ); ?> class="button<?php echo wp_kses_post( ! empty( $button['btn_primary'] ) ? ' button-primary' : '' ); ?>"<?php echo wp_kses_post( ! empty( $button['btn_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_title'] ) ? ' title="' . $button['btn_title'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_action'] ) ? ' data-gachireai-ajax="' . $button['btn_action'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_testing'] ) ? ' data-gachireai-testing="1"' : '' ); ?>><?php echo gachireai_render( 'admin/partials/button-icon', $button ); ?><?php echo wp_kses_post( $button['btn_label'] ?? '' ); ?></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</th>
		<?php endif; ?>
	<?php endif; ?>
	<?php if ( ! empty( $model['is_headless'] ) ) : ?>
		<td colspan="2">
	<?php else : ?>
		<td>
	<?php endif; ?>
		<?php if ( ! empty( $model['is_readonly'] ) ) : ?>
			<span class="gachireai-readonly__value"><?php echo wp_kses_post( $model['value'] ?? '' ); ?></span>
			<?php if ( ! empty( $model['note'] ) ) : ?>
				　<?php echo wp_kses_post( $model['note'] ); ?>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_radio'] ) ) : ?>
			<div class="gachireai-choices<?php echo wp_kses_post( ! empty( $model['is_choices_plain'] ) ? ' gachireai-choices--plain' : '' ); ?>" role="radiogroup" aria-label="<?php echo wp_kses_post( $model['label'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $model['option_depends'] ) ? ' data-gachireai-depends="' . $model['option_depends'] . '"' : '' ); ?>>
				<?php if ( ! empty( $model['radios'] ) ) : ?>
					<?php foreach ( $model['radios'] as $radio ) : ?>
						<label class="<?php echo wp_kses_post( $radio['choice_class'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $radio['opt_ec'] ) ? ' data-gachireai-value="' . $radio['opt_ec'] . '"' : '' ); ?>><input type="radio" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $radio['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $radio['opt_checked'] ) ? ' checked' : '' ); ?><?php echo wp_kses_post( ! empty( $radio['opt_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $radio['opt_driver'] ) ? ' data-gachireai-driver="' . $radio['opt_driver'] . '"' : '' ); ?>><span><?php echo wp_kses_post( $radio['opt_label'] ?? '' ); ?></span></label>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_checkbox'] ) ) : ?>
			<?php if ( ! empty( $model['checkboxes'] ) ) : ?>
				<?php foreach ( $model['checkboxes'] as $checkbox ) : ?>
					<label<?php echo wp_kses_post( ! empty( $checkbox['opt_disabled'] ) ? ' class="gachireai-checkbox--disabled"' : '' ); ?>><input type="checkbox" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $checkbox['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $checkbox['opt_checked'] ) ? ' checked' : '' ); ?><?php echo wp_kses_post( ! empty( $checkbox['opt_locked'] ) ? ' onclick="return false;"' : '' ); ?><?php echo wp_kses_post( ! empty( $checkbox['opt_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $checkbox['master_key'] ) ? ' data-gachireai-master="' . $checkbox['master_key'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['is_exclusive'] ) ? ' data-gachireai-exclusive="' . ( $model['exclusive_group'] ?? '' ) . '"' : '' ); ?>> <?php echo wp_kses_post( $checkbox['opt_label'] ?? '' ); ?></label>
				<?php endforeach; ?>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_checkbox_multi'] ) ) : ?>
			<?php if ( ! empty( $model['checkboxes'] ) ) : ?>
				<?php foreach ( $model['checkboxes'] as $checkbox ) : ?>
					<label<?php echo wp_kses_post( ! empty( $checkbox['opt_disabled'] ) ? ' class="gachireai-checkbox--disabled"' : '' ); ?>><input type="checkbox" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>[]" value="<?php echo wp_kses_post( $checkbox['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $checkbox['opt_checked'] ) ? ' checked' : '' ); ?><?php echo wp_kses_post( ! empty( $checkbox['opt_locked'] ) ? ' onclick="return false;"' : '' ); ?><?php echo wp_kses_post( ! empty( $checkbox['opt_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?>> <?php echo wp_kses_post( $checkbox['opt_label'] ?? '' ); ?></label>
				<?php endforeach; ?>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_textarea'] ) ) : ?>
			<textarea id="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" rows="<?php echo wp_kses_post( $model['rows'] ?? '' ); ?>" class="large-text"<?php echo wp_kses_post( ! empty( $model['placeholder'] ) ? ' placeholder="' . $model['placeholder'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?>><?php echo wp_kses_post( $model['value'] ?? '' ); ?></textarea>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_category'] ) ) : ?>
			<p class="gachireai-category__actions">
				<button type="button" class="button button-primary"<?php echo wp_kses_post( ! empty( $model['picker_action'] ) ? ' data-gachireai-category-open="' . $model['picker_action'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['picker_target'] ) ? ' data-gachireai-category-target="' . $model['picker_target'] . '"' : '' ); ?>><?php echo wp_kses_post( $model['picker_label'] ?? '' ); ?></button>
				<?php if ( ! empty( $model['picker_clear_label'] ) ) : ?>
					<button type="button" class="button-link gachireai-category__clear" data-gachireai-category-clear="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>"><span class="gachireai-icon gachireai-icon--trash"></span><?php echo wp_kses_post( $model['picker_clear_label'] ); ?></button>
				<?php endif; ?>
			</p>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_select'] ) ) : ?>
			<select id="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $model['driver'] ) ? ' data-gachireai-driver="' . $model['driver'] . '"' : '' ); ?>>
				<?php if ( ! empty( $model['options'] ) ) : ?>
					<?php foreach ( $model['options'] as $option ) : ?>
						<option value="<?php echo wp_kses_post( $option['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['opt_selected'] ) ? ' selected' : '' ); ?><?php echo wp_kses_post( ! empty( $option['opt_disabled'] ) ? ' disabled' : '' ); ?>><?php echo wp_kses_post( $option['opt_label'] ?? '' ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_datalist'] ) ) : ?>
			<input type="text" id="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['value'] ?? '' ); ?>" class="regular-text"<?php echo wp_kses_post( ! empty( $model['placeholder'] ) ? ' placeholder="' . $model['placeholder'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $model['datalist_id'] ) ? ' list="' . $model['datalist_id'] . '"' : '' ); ?>>
			<datalist id="<?php echo wp_kses_post( $model['datalist_id'] ?? '' ); ?>">
				<?php if ( ! empty( $model['options'] ) ) : ?>
					<?php foreach ( $model['options'] as $option ) : ?>
						<option value="<?php echo wp_kses_post( $option['opt_value'] ?? '' ); ?>"></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</datalist>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_color'] ) ) : ?>
			<?php echo gachireai_render( 'admin/partials/color', $model ); ?>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_image'] ) ) : ?>
			<div class="gachireai-image" data-gachireai-image>
				<input type="hidden" id="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['image_id'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?> data-gachireai-image-input>
				<?php if ( empty( $model['image_hide_preview'] ) ) : ?>
					<div class="gachireai-image__preview" data-gachireai-image-preview-box>
						<?php if ( ! empty( $model['image_url'] ) ) : ?>
							<img src="<?php echo wp_kses_post( $model['image_url'] ); ?>" alt="" data-gachireai-image-preview>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<p class="gachireai-image__actions">
					<?php if ( ! empty( $model['image_generate_label'] ) ) : ?>
						<span class="gachireai-image__generate">
							<button type="submit" class="button" name="<?php echo wp_kses_post( $model['image_generate_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $model['image_generate_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $model['image_generate_action'] ) ? ' data-gachireai-ajax="' . $model['image_generate_action'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['image_generate_title'] ) ? ' title="' . $model['image_generate_title'] . '"' : '' ); ?>><?php echo gachireai_render( 'admin/partials/button-icon', $model ); ?><?php echo wp_kses_post( $model['image_generate_label'] ); ?></button>
						</span>
					<?php endif; ?>
					<button type="button" class="button"<?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?> data-gachireai-image-picker><?php echo wp_kses_post( $model['image_pick_label'] ?? '' ); ?></button>
					<button type="button" class="button-link gachireai-image__clear"<?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?> data-gachireai-image-clear><?php echo wp_kses_post( $model['image_clear_label'] ?? '' ); ?></button>
				</p>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_cron'] ) ) : ?>
			<span class="gachireai-cron">
				<label class="gachireai-cron__item"><span class="gachireai-cron__label">分</span><input type="text" name="<?php echo wp_kses_post( $model['cron_minute_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['cron_minute'] ?? '' ); ?>" class="gachireai-cron__input gachireai-cron__minute"></label>
				<label class="gachireai-cron__item"><span class="gachireai-cron__label">時</span><input type="text" name="<?php echo wp_kses_post( $model['cron_hour_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['cron_hour'] ?? '' ); ?>" class="gachireai-cron__input gachireai-cron__hour"></label>
				<span class="gachireai-cron__item"><span class="gachireai-cron__label">日</span><input type="text" value="*" class="gachireai-cron__input gachireai-cron__fixed" readonly tabindex="-1" aria-readonly="true"></span>
				<span class="gachireai-cron__item"><span class="gachireai-cron__label">月</span><input type="text" value="*" class="gachireai-cron__input gachireai-cron__fixed" readonly tabindex="-1" aria-readonly="true"></span>
				<span class="gachireai-cron__item"><span class="gachireai-cron__label">曜</span><input type="text" value="*" class="gachireai-cron__input gachireai-cron__fixed" readonly tabindex="-1" aria-readonly="true"></span>
			</span>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_input'] ) ) : ?>
			<input type="text" id="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['value'] ?? '' ); ?>" class="regular-text"<?php echo wp_kses_post( ! empty( $model['placeholder'] ) ? ' placeholder="' . $model['placeholder'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?>>
		<?php endif; ?>
		<?php if ( ! empty( $model['is_number'] ) ) : ?>
			<input type="number" id="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['value'] ?? '' ); ?>" class="small-text" min="<?php echo wp_kses_post( $model['number_min'] ?? '' ); ?>" max="<?php echo wp_kses_post( $model['number_max'] ?? '' ); ?>" step="<?php echo wp_kses_post( $model['number_step'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $model['placeholder'] ) ? ' placeholder="' . $model['placeholder'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['field_disabled'] ) ? ' disabled' : '' ); ?>>
		<?php endif; ?>
		<?php if ( ! empty( $model['field_messages'] ) ) : ?>
			<div class="gachireai-field__messages">
				<?php foreach ( $model['field_messages'] as $msg ) : ?>
					<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $model['description'] ) ) : ?>
			<p class="description"><?php echo wp_kses_post( $model['description'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $model['warning'] ) ) : ?>
			<p class="gachireai-field__warning"><?php echo wp_kses_post( $model['warning'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $model['ec_descriptions'] ) ) : ?>
			<?php foreach ( $model['ec_descriptions'] as $desc ) : ?>
				<p class="description<?php echo wp_kses_post( ! empty( $desc['class'] ) ? ' ' . $desc['class'] : '' ); ?>"<?php echo wp_kses_post( ! empty( $desc['depends'] ) ? ' data-gachireai-depends="' . $desc['depends'] . '"' : '' ); ?> data-gachireai-value="<?php echo wp_kses_post( $desc['ec'] ?? '' ); ?>"><?php echo wp_kses_post( $desc['text'] ?? '' ); ?></p>
			<?php endforeach; ?>
		<?php endif; ?>
	</td>
</tr>
