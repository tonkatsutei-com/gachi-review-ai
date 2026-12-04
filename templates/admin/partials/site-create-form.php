<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><form method="post" action="<?php echo wp_kses_post( $model['site_create_form_action'] ?? '' ); ?>">
	<?php if ( ! empty( $model['site_create_hidden_fields'] ) ) : ?>
		<?php foreach ( $model['site_create_hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<div class="gachireai-block">
		<div class="gachireai-block__main">
			<table class="form-table" role="presentation">
				<tr class="gachireai-field">
					<th scope="row">
						<label for="<?php echo wp_kses_post( $model['site_create_theme_name'] ?? '' ); ?>"><?php echo wp_kses_post( $model['site_create_theme_label'] ?? '' ); ?></label>
						<div class="gachireai-field__actions gachireai-field__actions--header">
							<button type="submit" name="<?php echo wp_kses_post( $model['site_create_propose_name'] ?? '' ); ?>" value="1" class="button"><span class="gachireai-icon gachireai-icon--robot"></span><?php echo wp_kses_post( $model['site_create_propose_label'] ?? '' ); ?></button>
						</div>
					</th>
					<td>
						<input type="text" id="<?php echo wp_kses_post( $model['site_create_theme_name'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['site_create_theme_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['site_create_theme_value'] ?? '' ); ?>" class="large-text">
						<p class="description gachireai-field__desc--preline"><?php echo wp_kses_post( $model['site_create_theme_desc'] ?? '' ); ?></p>
						<?php if ( ! empty( $model['site_create_theme_candidates'] ) ) : ?>
							<div class="gachireai-candidates">
								<p class="description"><?php echo wp_kses_post( $model['site_create_theme_candidates_label'] ?? '' ); ?></p>
								<?php foreach ( $model['site_create_theme_candidates'] as $cand ) : ?>
									<label class="gachireai-candidate"><input type="radio" name="gachireai_theme_pick" value="<?php echo wp_kses_post( $cand['cand_value'] ?? '' ); ?>" data-target="<?php echo wp_kses_post( $model['site_create_theme_name'] ?? '' ); ?>"><span><?php echo wp_kses_post( $cand['cand_value'] ?? '' ); ?></span></label>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</td>
				</tr>
				<tr class="gachireai-field">
					<th scope="row"><?php echo wp_kses_post( $model['site_create_ec_label'] ?? '' ); ?></th>
					<td>
						<div class="gachireai-choices" role="radiogroup" aria-label="<?php echo wp_kses_post( $model['site_create_ec_label'] ?? '' ); ?>">
							<?php if ( ! empty( $model['site_create_ec_options'] ) ) : ?>
								<?php foreach ( $model['site_create_ec_options'] as $option ) : ?>
									<label class="gachireai-choice"><input type="radio" name="<?php echo wp_kses_post( $model['site_create_ec_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $option['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['opt_selected'] ) ? ' checked' : '' ); ?><?php echo wp_kses_post( ! empty( $option['opt_disabled'] ) ? ' disabled' : '' ); ?> data-gachireai-site-ec="<?php echo wp_kses_post( $option['opt_type_mode'] ?? '' ); ?>"><span><?php echo wp_kses_post( $option['opt_label'] ?? '' ); ?></span></label>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</td>
				</tr>
				<tr class="gachireai-field">
					<th scope="row"><?php echo wp_kses_post( $model['site_create_type_label'] ?? '' ); ?></th>
					<td>
						<div class="gachireai-choices" role="radiogroup" aria-label="<?php echo wp_kses_post( $model['site_create_type_label'] ?? '' ); ?>">
							<?php if ( ! empty( $model['site_create_type_options'] ) ) : ?>
								<?php foreach ( $model['site_create_type_options'] as $option ) : ?>
									<label class="gachireai-choice" data-gachireai-type-option="<?php echo wp_kses_post( $option['opt_mode'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['opt_hidden'] ) ? ' hidden' : '' ); ?>><input type="radio" name="<?php echo wp_kses_post( $model['site_create_type_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $option['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['opt_selected'] ) ? ' checked' : '' ); ?>><span><?php echo wp_kses_post( $option['opt_label'] ?? '' ); ?></span></label>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</td>
				</tr>
				<tr class="gachireai-field">
					<th scope="row"><?php echo wp_kses_post( $model['site_create_article_label'] ?? '' ); ?></th>
					<td>
						<div class="gachireai-choices" role="radiogroup" aria-label="<?php echo wp_kses_post( $model['site_create_article_label'] ?? '' ); ?>">
							<?php if ( ! empty( $model['site_create_article_options'] ) ) : ?>
								<?php foreach ( $model['site_create_article_options'] as $option ) : ?>
									<label class="gachireai-choice"><input type="radio" name="<?php echo wp_kses_post( $model['site_create_article_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $option['opt_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['opt_selected'] ) ? ' checked' : '' ); ?>><span><?php echo wp_kses_post( $option['opt_label'] ?? '' ); ?></span></label>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</td>
				</tr>
				<tr class="gachireai-field">
					<th scope="row"><?php echo wp_kses_post( $model['site_create_plugins_label'] ?? '' ); ?></th>
					<td>
						<fieldset class="gachireai-site-create__checks">
							<?php if ( ! empty( $model['site_create_plugins'] ) ) : ?>
								<?php foreach ( $model['site_create_plugins'] as $plug ) : ?>
									<label class="gachireai-site-create__check"><input type="checkbox" name="<?php echo wp_kses_post( $model['site_create_plugins_name'] ?? '' ); ?>[]" value="<?php echo wp_kses_post( $plug['plug_slug'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $plug['plug_checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $plug['plug_name'] ?? '' ); ?></label>
								<?php endforeach; ?>
							<?php endif; ?>
						</fieldset>
					</td>
				</tr>
				<tr class="gachireai-field">
					<th scope="row"><?php echo wp_kses_post( $model['site_create_install_theme_label'] ?? '' ); ?></th>
					<td>
						<fieldset class="gachireai-site-create__checks">
							<label class="gachireai-site-create__check"><input type="checkbox" name="<?php echo wp_kses_post( $model['site_create_install_theme_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $model['site_create_install_theme_checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $model['site_create_install_theme_desc'] ?? '' ); ?></label>
							<label class="gachireai-site-create__check"><input type="checkbox" name="<?php echo wp_kses_post( $model['site_create_theme_settings_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $model['site_create_theme_settings_checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $model['site_create_theme_settings_desc'] ?? '' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr class="gachireai-field">
					<th scope="row"><?php echo wp_kses_post( $model['site_create_wp_settings_label'] ?? '' ); ?></th>
					<td>
						<fieldset class="gachireai-site-create__checks">
							<label class="gachireai-site-create__check"><input type="checkbox" name="<?php echo wp_kses_post( $model['site_create_wp_settings_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $model['site_create_wp_settings_checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $model['site_create_wp_settings_desc'] ?? '' ); ?></label>
						</fieldset>
					</td>
				</tr>
			</table>
		</div>
	</div>
	<div class="gachireai-section__footer">
		<div class="gachireai-section__actions">
			<button type="submit" class="button"<?php echo wp_kses_post( ! empty( $model['site_create_generate_action'] ) ? ' data-gachireai-site-generate="' . $model['site_create_generate_action'] . '"' : '' ); ?>><span class="gachireai-icon gachireai-icon--robot"></span><?php echo wp_kses_post( $model['site_create_submit_label'] ?? '' ); ?></button>
		</div>
		<div class="gachireai-section__messages">
			<?php if ( ! empty( $model['site_create_messages'] ) ) : ?>
				<?php foreach ( $model['site_create_messages'] as $msg ) : ?>
					<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p class="gachireai-notice--preline"><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( ! empty( $model['site_create_result_lines'] ) ) : ?>
		<div class="gachireai-block">
			<div class="gachireai-block__header">
				<h3 class="gachireai-block__title">生成結果</h3>
			</div>
			<div class="gachireai-block__main">
				<table class="form-table" role="presentation">
					<?php foreach ( $model['site_create_result_lines'] as $line ) : ?>
						<tr class="gachireai-field">
							<th scope="row"><?php echo wp_kses_post( $line['result_label'] ?? '' ); ?></th>
							<td>
								<?php if ( ! empty( $line['result_url'] ) ) : ?>
									<a href="<?php echo wp_kses_post( $line['result_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo wp_kses_post( $line['result_value'] ?? '' ); ?></a>
								<?php else : ?>
									<span><?php echo wp_kses_post( $line['result_value'] ?? '' ); ?></span>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			</div>
		</div>
	<?php endif; ?>
	<dialog class="gachireai-ai-overlay" data-gachireai-site-overlay data-gachireai-site-overlay-total="<?php echo wp_kses_post( $model['site_create_overlay_total'] ?? '' ); ?>">
		<div class="gachireai-ai-overlay__panel" role="status" aria-live="polite">
			<div class="gachireai-ai-overlay__robot"><span class="gachireai-icon gachireai-icon--robot"></span></div>
			<p class="gachireai-ai-overlay__title"><?php echo wp_kses_post( $model['site_create_overlay_title'] ?? '' ); ?></p>
			<div class="gachireai-ai-overlay__dots">
				<?php if ( ! empty( $model['site_create_overlay_dots'] ) ) : ?>
					<?php foreach ( $model['site_create_overlay_dots'] as $dot ) : ?>
						<span class="gachireai-ai-overlay__dot" data-gachireai-site-overlay-dot="<?php echo wp_kses_post( $dot['dot_index'] ?? '' ); ?>"></span>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
			<p class="gachireai-ai-overlay__fraction" data-gachireai-site-overlay-fraction><span data-gachireai-site-overlay-num><?php echo wp_kses_post( $model['site_create_overlay_initial_phase'] ?? '' ); ?></span><span class="gachireai-ai-overlay__slash">/</span><span data-gachireai-site-overlay-total><?php echo wp_kses_post( $model['site_create_overlay_total'] ?? '' ); ?></span></p>
			<p class="gachireai-ai-overlay__label" data-gachireai-site-overlay-label><?php echo wp_kses_post( $model['site_create_overlay_initial_label'] ?? '' ); ?></p>
			<p class="gachireai-ai-overlay__retry" data-gachireai-site-overlay-retry hidden><?php echo wp_kses_post( $model['site_create_overlay_retry_label'] ?? '' ); ?></p>
			<button type="button" class="button gachireai-ai-overlay__abort" data-gachireai-site-overlay-abort><?php echo wp_kses_post( $model['site_create_overlay_abort_label'] ?? '' ); ?></button>
		</div>
	</dialog>
</form>
