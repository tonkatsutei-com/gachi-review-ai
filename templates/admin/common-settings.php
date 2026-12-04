<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="wrap gachireai-admin">
	<?php echo gachireai_render( 'admin/partials/page-head', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/tabs', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/scraping-legend', $model ); ?>
	<?php if ( ! empty( $model['sections'] ) ) : ?>
		<?php foreach ( $model['sections'] as $section ) : ?>
			<section class="gachireai-section" id="gachireai-section-<?php echo wp_kses_post( $section['section_key'] ?? '' ); ?>">
				<?php echo gachireai_render( 'admin/partials/section-head', $section ); ?>
				<?php if ( ! empty( $section['common_override_sites'] ) ) : ?>
					<p class="description"><?php echo wp_kses_post( $section['common_override_label'] ?? '' ); ?>
						<?php foreach ( $section['common_override_sites'] as $site ) : ?><span class="gachireai-notice__link"><a href="<?php echo wp_kses_post( $site['site_url'] ?? '' ); ?>"><?php echo wp_kses_post( $site['site_name'] ?? '' ); ?></a></span><?php endforeach; ?>
					</p>
				<?php endif; ?>
				<div class="gachireai-section__main">
					<form method="post" action="<?php echo wp_kses_post( $section['form_action'] ?? '' ); ?>">
						<?php if ( ! empty( $section['hidden_fields'] ) ) : ?>
							<?php foreach ( $section['hidden_fields'] as $hidden ) : ?>
								<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
							<?php endforeach; ?>
						<?php endif; ?>
						<table class="form-table" role="presentation">
							<?php if ( ! empty( $section['fields'] ) ) : ?>
								<?php foreach ( $section['fields'] as $field ) : ?>
									<?php echo gachireai_render( 'admin/partials/field', $field ); ?>
								<?php endforeach; ?>
							<?php endif; ?>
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
