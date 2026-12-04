<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><form method="post" action="<?php echo wp_kses_post( $model['site_images_form_action'] ?? '' ); ?>" enctype="multipart/form-data">
	<?php if ( ! empty( $model['site_images_hidden_fields'] ) ) : ?>
		<?php foreach ( $model['site_images_hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<fieldset class="gachireai-fieldset-reset"<?php echo wp_kses_post( ! empty( $model['site_images_disabled'] ) ? ' disabled' : '' ); ?>>
		<section class="gachireai-section"<?php echo wp_kses_post( ! empty( $model['site_images_anchor'] ) ? ' id="gachireai-section-' . $model['site_images_anchor'] . '"' : '' ); ?>>
			<header class="gachireai-section__header">
				<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['site_images_title'] ?? '' ); ?></h2>
				<?php if ( ! empty( $model['site_images_intro'] ) ) : ?>
					<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['site_images_intro'] ); ?></p>
				<?php endif; ?>
			</header>
			<div class="gachireai-section__main">
				<table class="form-table" role="presentation">
					<?php if ( ! empty( $model['site_images_items'] ) ) : ?>
						<?php foreach ( $model['site_images_items'] as $item ) : ?>
							<?php if ( ! empty( $item['el_is_eyecatch_group'] ) ) : ?>
								<?php echo gachireai_render( 'admin/partials/eyecatch-group', $item ); ?>
							<?php endif; ?>
							<?php if ( ! empty( $item['el_is_favicon'] ) ) : ?>
								<tr class="gachireai-field">
									<th scope="row"><?php echo wp_kses_post( $item['el_label'] ?? '' ); ?></th>
									<td>
										<div class="gachireai-image" data-gachireai-image>
											<input type="hidden" name="site_images[favicon]" value="<?php echo wp_kses_post( $item['favicon_id'] ?? '' ); ?>">
											<div class="gachireai-image__preview" data-gachireai-image-preview-box>
												<?php if ( ! empty( $item['favicon_has_image'] ) ) : ?>
													<img src="<?php echo wp_kses_post( $item['favicon_url'] ?? '' ); ?>" alt="">
												<?php endif; ?>
											</div>
											<p class="gachireai-image__actions">
												<button type="submit" class="button" name="<?php echo wp_kses_post( $item['favicon_button_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $item['favicon_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $item['favicon_button_action'] ) ? ' data-gachireai-ajax="' . $item['favicon_button_action'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $item['favicon_button_title'] ) ? ' title="' . $item['favicon_button_title'] . '"' : '' ); ?>><?php echo gachireai_render( 'admin/partials/button-icon', $item ); ?><?php echo wp_kses_post( $item['favicon_button_label'] ?? '' ); ?></button>
											</p>
										</div>
										<?php if ( ! empty( $item['favicon_messages'] ) ) : ?>
											<div class="gachireai-image__messages">
												<?php foreach ( $item['favicon_messages'] as $msg ) : ?>
													<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
												<?php endforeach; ?>
											</div>
										<?php endif; ?>
										<p class="description"><?php echo wp_kses_post( $item['el_description'] ?? '' ); ?></p>
									</td>
								</tr>
							<?php endif; ?>
							<?php if ( ! empty( $item['el_is_style_picker'] ) ) : ?>
								<?php echo gachireai_render( 'admin/partials/style-picker', $item ); ?>
							<?php endif; ?>
							<?php if ( ! empty( $item['el_is_field'] ) ) : ?>
								<?php echo gachireai_render( 'admin/partials/field', $item ); ?>
							<?php endif; ?>
							<?php if ( ! empty( $item['el_is_image'] ) ) : ?>
								<?php echo gachireai_render( 'admin/partials/field', $item ); ?>
							<?php endif; ?>
							<?php if ( ! empty( $item['el_is_font'] ) ) : ?>
								<?php echo gachireai_render( 'admin/partials/font-field', $item ); ?>
							<?php endif; ?>
						<?php endforeach; ?>
					<?php endif; ?>
				</table>
			</div>
			<footer class="gachireai-section__footer">
				<div class="gachireai-section__actions">
					<button type="submit" class="button button-primary" data-gachireai-save-images="1"<?php echo wp_kses_post( ! empty( $model['site_images_submit_action'] ) ? ' data-gachireai-ajax="' . $model['site_images_submit_action'] . '"' : '' ); ?>><?php echo wp_kses_post( $model['site_images_submit_label'] ?? '' ); ?></button>
					<?php if ( ! empty( $model['site_images_note'] ) ) : ?>
						<span class="gachireai-section__note"><?php echo wp_kses_post( $model['site_images_note'] ); ?></span>
					<?php endif; ?>
				</div>
				<div class="gachireai-section__messages">
					<?php if ( ! empty( $model['site_images_messages'] ) ) : ?>
						<?php foreach ( $model['site_images_messages'] as $msg ) : ?>
							<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</footer>
		</section>
	</fieldset>
</form>
