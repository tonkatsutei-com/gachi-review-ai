<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><form method="post" action="<?php echo wp_kses_post( $model['auto_post_form_action'] ?? '' ); ?>">
	<?php if ( ! empty( $model['auto_post_hidden_fields'] ) ) : ?>
		<?php foreach ( $model['auto_post_hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<section class="gachireai-section"<?php echo wp_kses_post( ! empty( $model['auto_post_anchor'] ) ? ' id="gachireai-section-' . $model['auto_post_anchor'] . '"' : '' ); ?>>
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['auto_post_title'] ?? '' ); ?></h2>
			<?php if ( ! empty( $model['auto_post_intro'] ) ) : ?>
				<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['auto_post_intro'] ); ?></p>
			<?php endif; ?>
		</header>
		<div class="gachireai-section__main">
			<div class="gachireai-block">
				<div class="gachireai-block__main">
					<table class="form-table" role="presentation">
						<?php if ( ! empty( $model['auto_post_fields'] ) ) : ?>
							<?php foreach ( $model['auto_post_fields'] as $auto_post_field ) : ?>
								<?php echo gachireai_render( 'admin/partials/field', $auto_post_field ); ?>
							<?php endforeach; ?>
						<?php endif; ?>
					</table>
				</div>
			</div>
		</div>
		<footer class="gachireai-section__footer">
			<div class="gachireai-section__actions">
				<button type="submit" class="button button-primary"<?php echo wp_kses_post( ! empty( $model['auto_post_submit_action'] ) ? ' data-gachireai-ajax="' . $model['auto_post_submit_action'] . '"' : '' ); ?>><?php echo wp_kses_post( $model['auto_post_submit_label'] ?? '' ); ?></button>
			</div>
			<div class="gachireai-section__messages">
				<?php if ( ! empty( $model['auto_post_messages'] ) ) : ?>
					<?php foreach ( $model['auto_post_messages'] as $msg ) : ?>
						<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</footer>
	</section>
</form>
