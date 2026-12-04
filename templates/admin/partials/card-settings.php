<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><form method="post" action="<?php echo wp_kses_post( $model['card_form_action'] ?? '' ); ?>" data-gachireai-card-form="1"<?php echo wp_kses_post( ! empty( $model['card_preview_classes'] ) ? ' class="' . $model['card_preview_classes'] . '"' : '' ); ?>>
	<?php if ( ! empty( $model['card_hidden_fields'] ) ) : ?>
		<?php foreach ( $model['card_hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<section class="gachireai-section"<?php echo wp_kses_post( ! empty( $model['card_anchor'] ) ? ' id="gachireai-section-' . $model['card_anchor'] . '"' : '' ); ?>>
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['card_title'] ?? '' ); ?></h2>
			<?php if ( ! empty( $model['card_intro'] ) ) : ?>
				<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['card_intro'] ); ?></p>
			<?php endif; ?>
		</header>
		<div class="gachireai-section__main">
			<div class="gachireai-block">
				<h3 class="gachireai-block__title"><?php echo wp_kses_post( $model['card_style_title'] ?? '' ); ?></h3>
				<div class="gachireai-block__main">
					<details class="gachireai-cardgroup">
						<summary class="gachireai-cardgroup__title"><?php echo wp_kses_post( $model['card_style_summary'] ?? '' ); ?></summary>
						<div class="gachireai-cardgroup__body">
							<?php if ( ! empty( $model['card_style_note'] ) ) : ?>
								<p class="gachireai-cardgroup__note"><?php echo wp_kses_post( $model['card_style_note'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $model['card_styles'] ) ) : ?>
								<div class="gachireai-cardgroup__styles">
									<?php foreach ( $model['card_styles'] as $style ) : ?>
										<div class="gachireai-cardstyle<?php echo wp_kses_post( ! empty( $style['style_disabled'] ) ? ' gachireai-cardstyle--disabled' : '' ); ?>">
											<div class="gachireai-cardstyle__head">
												<input type="radio" id="<?php echo wp_kses_post( $style['style_id'] ?? '' ); ?>" name="<?php echo wp_kses_post( $model['card_pattern_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $style['style_value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $style['style_checked'] ) ? ' checked' : '' ); ?><?php echo wp_kses_post( ! empty( $style['style_disabled'] ) ? ' disabled' : '' ); ?>>
												<label class="gachireai-cardstyle__name" for="<?php echo wp_kses_post( $style['style_id'] ?? '' ); ?>"><?php echo wp_kses_post( $style['style_label'] ?? '' ); ?></label>
											</div>
											<div class="gachireai-cardstyle__preview"><?php echo wp_kses_post( $style['style_preview'] ?? '' ); ?></div>
										</div>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</details>
					<?php if ( ! empty( $model['card_current_preview'] ) ) : ?>
						<div class="gachireai-cardgroup__current">
							<p class="gachireai-cardgroup__current-label"><?php echo wp_kses_post( $model['card_current_label'] ?? '' ); ?></p>
							<div class="gachireai-cardstyle__preview"><?php echo wp_kses_post( $model['card_current_preview'] ); ?></div>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<div class="gachireai-block">
				<div class="gachireai-block__main">
					<?php echo gachireai_render( 'admin/partials/card-toggle-grid', $model ); ?>
					<?php if ( ! empty( $model['card_color_note'] ) ) : ?>
						<p class="description"><?php echo wp_kses_post( $model['card_color_note'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<div class="gachireai-block">
				<div class="gachireai-block__main">
					<table class="form-table" role="presentation">
						<?php if ( ! empty( $model['card_positions'] ) ) : ?>
							<?php foreach ( $model['card_positions'] as $position ) : ?>
								<?php echo gachireai_render( 'admin/partials/field', $position ); ?>
							<?php endforeach; ?>
						<?php endif; ?>
					</table>
				</div>
			</div>
		</div>
		<footer class="gachireai-section__footer">
			<div class="gachireai-section__actions">
				<button type="submit" class="button button-primary"<?php echo wp_kses_post( ! empty( $model['card_submit_action'] ) ? ' data-gachireai-ajax="' . $model['card_submit_action'] . '"' : '' ); ?>><?php echo wp_kses_post( $model['card_submit_label'] ?? '' ); ?></button>
			</div>
			<div class="gachireai-section__messages">
				<?php if ( ! empty( $model['card_messages'] ) ) : ?>
					<?php foreach ( $model['card_messages'] as $msg ) : ?>
						<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</footer>
	</section>
</form>
