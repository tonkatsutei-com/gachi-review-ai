<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="wrap gachireai-admin">
	<?php echo gachireai_render( 'admin/partials/page-head', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/tabs', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/scraping-legend', $model ); ?>
	<?php if ( ! empty( $model['sections'] ) ) : ?>
		<?php foreach ( $model['sections'] as $section ) : ?>
			<section class="gachireai-section" id="gachireai-section-<?php echo wp_kses_post( $section['section_key'] ?? '' ); ?>">
				<?php echo gachireai_render( 'admin/partials/scraping-section-head', $section ); ?>
				<div class="gachireai-section__main">
					<form method="post" action="<?php echo wp_kses_post( $section['form_action'] ?? '' ); ?>">
						<?php if ( ! empty( $section['hidden_fields'] ) ) : ?>
							<?php foreach ( $section['hidden_fields'] as $hidden ) : ?>
								<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
							<?php endforeach; ?>
						<?php endif; ?>
						<?php if ( ! empty( $section['switch'] ) ) : ?>
							<div class="gachireai-section__switch">
								<?php foreach ( $section['switch'] as $switch ) : ?>
									<?php echo gachireai_render( 'admin/partials/field-inline', $switch ); ?>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<table class="form-table" role="presentation">
							<tr class="gachireai-field"<?php echo wp_kses_post( ! empty( $section['common_target'] ) ? ' data-gachireai-common-target="' . $section['common_target'] . '"' : '' ); ?>>
								<th scope="row"><label for="<?php echo wp_kses_post( $section['field_id'] ?? '' ); ?>"><?php echo wp_kses_post( $section['field_label'] ?? '' ); ?></label></th>
								<td>
									<input type="text" id="<?php echo wp_kses_post( $section['field_id'] ?? '' ); ?>" name="<?php echo wp_kses_post( $section['field_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $section['field_value'] ?? '' ); ?>" class="regular-text" autocomplete="off" spellcheck="false"<?php echo wp_kses_post( ! empty( $section['placeholder'] ) ? ' placeholder="' . $section['placeholder'] . '"' : '' ); ?>>
								</td>
							</tr>
						</table>
						<p class="submit">
							<button type="submit" class="button button-primary"><?php echo wp_kses_post( $section['save_label'] ?? '' ); ?></button>
							<?php if ( ! empty( $section['status_text'] ) ) : ?>
								<span class="description gachireai-scraping-status"><?php echo wp_kses_post( $section['status_text'] ); ?></span>
							<?php endif; ?>
						</p>
						<?php if ( ! empty( $section['messages'] ) ) : ?>
							<div class="gachireai-section__messages">
								<?php foreach ( $section['messages'] as $msg ) : ?>
									<div class="notice inline notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</form>
				</div>
			</section>
		<?php endforeach; ?>
	<?php endif; ?>
</div>
