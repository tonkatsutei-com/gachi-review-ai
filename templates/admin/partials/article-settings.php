<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><form method="post" action="<?php echo wp_kses_post( $model['article_form_action'] ?? '' ); ?>">
	<?php if ( ! empty( $model['article_hidden_fields'] ) ) : ?>
		<?php foreach ( $model['article_hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<section class="gachireai-section"<?php echo wp_kses_post( ! empty( $model['article_anchor'] ) ? ' id="gachireai-section-' . $model['article_anchor'] . '"' : '' ); ?>>
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['article_title'] ?? '' ); ?></h2>
			<?php if ( ! empty( $model['article_intro'] ) ) : ?>
				<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['article_intro'] ); ?></p>
			<?php endif; ?>
		</header>
		<div class="gachireai-section__main">
			<div class="gachireai-block">
				<div class="gachireai-block__main">
					<table class="form-table" role="presentation">
						<?php if ( ! empty( $model['article_fields'] ) ) : ?>
							<?php foreach ( $model['article_fields'] as $article_field ) : ?>
								<?php echo gachireai_render( 'admin/partials/field', $article_field ); ?>
							<?php endforeach; ?>
						<?php endif; ?>
					</table>
					<?php echo $model['article_extra_html'] ?? ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 有料アドオンが描画済みの HTML ?>
				</div>
			</div>
		</div>
		<footer class="gachireai-section__footer">
			<div class="gachireai-section__actions">
				<button type="submit" class="button button-primary"<?php echo wp_kses_post( ! empty( $model['article_submit_action'] ) ? ' data-gachireai-ajax="' . $model['article_submit_action'] . '"' : '' ); ?>><?php echo wp_kses_post( $model['article_submit_label'] ?? '' ); ?></button>
			</div>
			<div class="gachireai-section__messages">
				<?php if ( ! empty( $model['article_messages'] ) ) : ?>
					<?php foreach ( $model['article_messages'] as $msg ) : ?>
						<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</footer>
	</section>
</form>
