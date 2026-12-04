<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><form method="post" action="<?php echo wp_kses_post( $model['elements_form_action'] ?? '' ); ?>">
	<?php if ( ! empty( $model['elements_hidden_fields'] ) ) : ?>
		<?php foreach ( $model['elements_hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<section class="gachireai-section"<?php echo wp_kses_post( ! empty( $model['elements_anchor'] ) ? ' id="gachireai-section-' . $model['elements_anchor'] . '"' : '' ); ?>>
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['elements_title'] ?? '' ); ?></h2>
			<?php if ( ! empty( $model['elements_intro'] ) ) : ?>
				<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['elements_intro'] ); ?></p>
			<?php endif; ?>
		</header>
		<div class="gachireai-section__main">
			<div class="gachireai-section__actions gachireai-section__actions--header">
				<?php if ( ! empty( $model['elements_buttons'] ) ) : ?>
					<?php foreach ( $model['elements_buttons'] as $button ) : ?>
						<button type="submit" name="<?php echo wp_kses_post( $button['btn_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $button['btn_value'] ?? '' ); ?>" class="button<?php echo wp_kses_post( ! empty( $button['btn_primary'] ) ? ' button-primary' : '' ); ?>"<?php echo wp_kses_post( ! empty( $button['btn_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_title'] ) ? ' title="' . $button['btn_title'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_action'] ) ? ' data-gachireai-ajax="' . $button['btn_action'] . '"' : '' ); ?>><?php echo gachireai_render( 'admin/partials/button-icon', $button ); ?><?php echo wp_kses_post( $button['btn_label'] ?? '' ); ?></button>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $model['elements_generate_messages'] ) ) : ?>
				<div class="gachireai-section__messages gachireai-section__messages--generate">
					<?php foreach ( $model['elements_generate_messages'] as $msg ) : ?>
						<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $model['elements_blocks'] ) ) : ?>
				<?php foreach ( $model['elements_blocks'] as $block ) : ?>
					<div class="gachireai-block">
						<?php echo gachireai_render( 'admin/partials/block-head', $block ); ?>
						<div class="gachireai-block__main">
							<table class="form-table" role="presentation">
								<?php if ( ! empty( $block['block_items'] ) ) : ?>
									<?php foreach ( $block['block_items'] as $el ) : ?>
										<?php if ( ! empty( $el['el_is_readonly_display'] ) ) : ?>
											<tr class="gachireai-field">
												<th scope="row"><?php echo wp_kses_post( $el['el_label'] ?? '' ); ?></th>
												<td>
													<span class="gachireai-readonly__value"><?php echo wp_kses_post( $el['el_readonly_value'] ?? '' ); ?></span>
													<?php if ( ! empty( $el['el_description'] ) ) : ?>
														<p class="description"><?php echo wp_kses_post( $el['el_description'] ); ?></p>
													<?php endif; ?>
												</td>
											</tr>
										<?php endif; ?>
										<?php if ( ! empty( $el['el_is_field'] ) ) : ?>
											<tr class="gachireai-field">
												<?php if ( empty( $el['el_is_headless'] ) ) : ?>
													<th scope="row"><label for="<?php echo wp_kses_post( $el['el_field_name'] ?? '' ); ?>"><?php echo wp_kses_post( $el['el_label'] ?? '' ); ?></label></th>
												<?php endif; ?>
												<?php if ( ! empty( $el['el_is_headless'] ) ) : ?>
													<td colspan="2">
												<?php else : ?>
													<td>
												<?php endif; ?>
													<?php if ( ! empty( $el['el_is_textarea'] ) ) : ?>
														<textarea id="<?php echo wp_kses_post( $el['el_field_name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $el['el_field_name'] ?? '' ); ?>" rows="<?php echo wp_kses_post( $el['el_rows'] ?? '' ); ?>" class="large-text"<?php echo wp_kses_post( ! empty( $el['el_is_readonly_field'] ) ? ' readonly' : '' ); ?>><?php echo wp_kses_post( $el['el_value'] ?? '' ); ?></textarea>
													<?php else : ?>
														<input type="text" id="<?php echo wp_kses_post( $el['el_field_name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $el['el_field_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $el['el_value'] ?? '' ); ?>" class="regular-text"<?php echo wp_kses_post( ! empty( $el['el_is_readonly_field'] ) ? ' readonly' : '' ); ?>>
													<?php endif; ?>
													<?php if ( ! empty( $el['el_description'] ) ) : ?>
														<p class="description"><?php echo wp_kses_post( $el['el_description'] ); ?></p>
													<?php endif; ?>
													<?php if ( ! empty( $el['el_candidates'] ) ) : ?>
														<div class="gachireai-candidates">
															<p class="description"><?php echo wp_kses_post( $el['el_candidates_label'] ?? '' ); ?></p>
															<?php foreach ( $el['el_candidates'] as $cand ) : ?>
																<label class="gachireai-candidate"><input type="radio" name="<?php echo wp_kses_post( $el['el_pick_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $cand['cand_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $cand['cand_checked'] ) ? ' checked' : '' ); ?> data-target="<?php echo wp_kses_post( $el['el_field_name'] ?? '' ); ?>"><span><?php echo wp_kses_post( $cand['cand_label'] ?? '' ); ?></span></label>
															<?php endforeach; ?>
														</div>
													<?php endif; ?>
												</td>
											</tr>
										<?php endif; ?>
									<?php endforeach; ?>
								<?php endif; ?>
							</table>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
		<footer class="gachireai-section__footer">
			<div class="gachireai-section__actions">
				<button type="submit" class="button button-primary"<?php echo wp_kses_post( ! empty( $model['elements_submit_action'] ) ? ' data-gachireai-ajax="' . $model['elements_submit_action'] . '"' : '' ); ?>><?php echo wp_kses_post( $model['elements_submit_label'] ?? '' ); ?></button>
			</div>
			<div class="gachireai-section__messages">
				<?php if ( ! empty( $model['elements_messages'] ) ) : ?>
					<?php foreach ( $model['elements_messages'] as $msg ) : ?>
						<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</footer>
	</section>
</form>
