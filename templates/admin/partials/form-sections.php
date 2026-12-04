<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><form method="post" action="<?php echo wp_kses_post( $model['form_action'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $model['form_id'] ) ? ' id="' . $model['form_id'] . '"' : '' ); ?>>
	<?php if ( ! empty( $model['hidden_fields'] ) ) : ?>
		<?php foreach ( $model['hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<?php if ( ! empty( $model['sections'] ) ) : ?>
		<?php foreach ( $model['sections'] as $section ) : ?>
			<section class="gachireai-section"<?php echo wp_kses_post( ! empty( $section['section_key'] ) ? ' id="gachireai-section-' . $section['section_key'] . '"' : '' ); ?>>
				<?php echo gachireai_render( 'admin/partials/section-head', $section ); ?>
				<div class="gachireai-section__main">
					<?php if ( ! empty( $section['section_switch'] ) ) : ?>
						<div class="gachireai-section__switch">
							<?php foreach ( $section['section_switch'] as $switch ) : ?>
								<?php echo gachireai_render( 'admin/partials/field-inline', $switch ); ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $section['blocks'] ) ) : ?>
						<?php foreach ( $section['blocks'] as $block ) : ?>
							<div class="gachireai-block">
								<?php echo gachireai_render( 'admin/partials/block-head', $block ); ?>
								<div class="gachireai-block__main">
									<table class="form-table" role="presentation">
										<?php if ( ! empty( $block['fields'] ) ) : ?>
											<?php foreach ( $block['fields'] as $field ) : ?>
												<?php echo gachireai_render( 'admin/partials/field', $field ); ?>
											<?php endforeach; ?>
										<?php endif; ?>
									</table>
								</div>
								<div class="gachireai-block__footer">
									<div class="gachireai-block__actions">
										<?php if ( ! empty( $block['block_buttons'] ) ) : ?>
											<?php foreach ( $block['block_buttons'] as $button ) : ?>
												<button type="submit"<?php echo wp_kses_post( ! empty( $button['btn_name'] ) ? ' name="' . $button['btn_name'] . '" value="' . ( $button['btn_value'] ?? '' ) . '"' : '' ); ?> class="button<?php echo wp_kses_post( ! empty( $button['btn_primary'] ) ? ' button-primary' : '' ); ?>"<?php echo wp_kses_post( ! empty( $button['btn_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_title'] ) ? ' title="' . $button['btn_title'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_action'] ) ? ' data-gachireai-ajax="' . $button['btn_action'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_testing'] ) ? ' data-gachireai-testing="1"' : '' ); ?>><?php echo gachireai_render( 'admin/partials/button-icon', $button ); ?><?php echo wp_kses_post( $button['btn_label'] ?? '' ); ?></button>
											<?php endforeach; ?>
										<?php endif; ?>
									</div>
									<div class="gachireai-block__messages">
										<?php if ( ! empty( $block['block_messages'] ) ) : ?>
											<?php foreach ( $block['block_messages'] as $msg ) : ?>
												<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?><?php if ( ! empty( $msg['msg_links'] ) ) : ?><br><?php foreach ( $msg['msg_links'] as $link ) : ?><span class="gachireai-notice__link"><a href="<?php echo wp_kses_post( $link['url'] ?? '' ); ?>"><?php echo wp_kses_post( $link['label'] ?? '' ); ?></a></span><?php endforeach; ?><?php endif; ?></p></div>
											<?php endforeach; ?>
										<?php endif; ?>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $section['section_buttons'] ) ) : ?>
					<footer class="gachireai-section__footer">
						<div class="gachireai-section__actions">
							<?php foreach ( $section['section_buttons'] as $button ) : ?>
								<button type="submit"<?php echo wp_kses_post( ! empty( $button['btn_name'] ) ? ' name="' . $button['btn_name'] . '" value="' . ( $button['btn_value'] ?? '' ) . '"' : '' ); ?> class="button<?php echo wp_kses_post( ! empty( $button['btn_primary'] ) ? ' button-primary' : '' ); ?>"<?php echo wp_kses_post( ! empty( $button['btn_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_title'] ) ? ' title="' . $button['btn_title'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_action'] ) ? ' data-gachireai-ajax="' . $button['btn_action'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_testing'] ) ? ' data-gachireai-testing="1"' : '' ); ?>><?php echo gachireai_render( 'admin/partials/button-icon', $button ); ?><?php echo wp_kses_post( $button['btn_label'] ?? '' ); ?></button>
							<?php endforeach; ?>
							<?php if ( ! empty( $section['section_note'] ) ) : ?>
								<span class="gachireai-section__note"><?php echo wp_kses_post( $section['section_note'] ); ?></span>
							<?php endif; ?>
						</div>
						<div class="gachireai-section__messages">
							<?php if ( ! empty( $section['section_messages'] ) ) : ?>
								<?php foreach ( $section['section_messages'] as $msg ) : ?>
									<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?><?php if ( ! empty( $msg['msg_links'] ) ) : ?><br><?php foreach ( $msg['msg_links'] as $link ) : ?><span class="gachireai-notice__link"><a href="<?php echo wp_kses_post( $link['url'] ?? '' ); ?>"><?php echo wp_kses_post( $link['label'] ?? '' ); ?></a></span><?php endforeach; ?><?php endif; ?></p></div>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</footer>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	<?php endif; ?>
	<?php if ( ! empty( $model['form_messages'] ) ) : ?>
		<div class="gachireai-form__messages">
			<?php foreach ( $model['form_messages'] as $msg ) : ?>
				<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?><?php if ( ! empty( $msg['msg_links'] ) ) : ?><br><?php foreach ( $msg['msg_links'] as $link ) : ?><span class="gachireai-notice__link"><a href="<?php echo wp_kses_post( $link['url'] ?? '' ); ?>"><?php echo wp_kses_post( $link['label'] ?? '' ); ?></a></span><?php endforeach; ?><?php endif; ?></p></div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php if ( ! empty( $model['submit_label'] ) ) : ?>
		<p class="submit"><button type="submit" class="button button-primary"<?php echo wp_kses_post( ! empty( $model['submit_action'] ) ? ' data-gachireai-ajax="' . $model['submit_action'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $model['submit_testing'] ) ? ' data-gachireai-testing="1"' : '' ); ?>><?php echo wp_kses_post( $model['submit_label'] ); ?></button></p>
	<?php endif; ?>
	<?php echo gachireai_render( 'admin/partials/scope-mixed-modal', $model ); ?>
</form>
