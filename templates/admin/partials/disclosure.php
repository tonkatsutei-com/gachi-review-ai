<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><form method="post" action="<?php echo wp_kses_post( $model['disclosure_form_action'] ?? '' ); ?>">
	<?php if ( ! empty( $model['disclosure_hidden_fields'] ) ) : ?>
		<?php foreach ( $model['disclosure_hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<section class="gachireai-section"<?php echo wp_kses_post( ! empty( $model['disclosure_anchor'] ) ? ' id="gachireai-section-' . $model['disclosure_anchor'] . '"' : '' ); ?>>
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['disclosure_title'] ?? '' ); ?></h2>
			<?php if ( ! empty( $model['disclosure_intro'] ) ) : ?>
				<p class="gachireai-section__desc gachireai-section__desc--preline"><?php echo wp_kses_post( $model['disclosure_intro'] ); ?></p>
			<?php endif; ?>
		</header>
		<div class="gachireai-section__main">
			<?php if ( ! empty( $model['disclosure_blocks'] ) ) : ?>
				<?php foreach ( $model['disclosure_blocks'] as $block ) : ?>
					<div class="gachireai-block">
						<?php if ( ! empty( $block['block_title'] ) ) : ?>
							<h3 class="gachireai-block__title"><?php echo wp_kses_post( $block['block_title'] ); ?></h3>
						<?php endif; ?>
						<div class="gachireai-block__main">
							<table class="form-table gachireai-disclosure-table" role="presentation">
								<?php if ( ! empty( $block['rows'] ) ) : ?>
									<?php foreach ( $block['rows'] as $row ) : ?>
										<tr>
											<?php if ( ! empty( $row['has_th'] ) ) : ?>
												<th scope="row"><?php echo wp_kses_post( $row['th_label'] ?? '' ); ?></th>
											<?php endif; ?>
											<td>
												<?php if ( ! empty( $row['is_input'] ) ) : ?>
													<input type="text" name="<?php echo wp_kses_post( $row['input_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $row['input_value'] ?? '' ); ?>" class="regular-text" placeholder="<?php echo wp_kses_post( $row['placeholder'] ?? '' ); ?>">
												<?php endif; ?>
												<?php if ( ! empty( $row['is_item'] ) ) : ?>
													<label class="gachireai-disclosure-check"><input type="checkbox" name="<?php echo wp_kses_post( $row['checkbox_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $row['checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $row['checkbox_label'] ?? '' ); ?></label>
													<br>
													<textarea name="<?php echo wp_kses_post( $row['text_name'] ?? '' ); ?>" rows="2" class="large-text" placeholder="<?php echo wp_kses_post( $row['placeholder'] ?? '' ); ?>"><?php echo wp_kses_post( $row['text_value'] ?? '' ); ?></textarea>
												<?php endif; ?>
											</td>
										</tr>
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
				<button type="submit" class="button button-primary"><?php echo wp_kses_post( $model['disclosure_submit_label'] ?? '' ); ?></button>
			</div>
			<div class="gachireai-section__messages">
				<?php if ( ! empty( $model['disclosure_messages'] ) ) : ?>
					<?php foreach ( $model['disclosure_messages'] as $msg ) : ?>
						<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</footer>
	</section>
</form>
