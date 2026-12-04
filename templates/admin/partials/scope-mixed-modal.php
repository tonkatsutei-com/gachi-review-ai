<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php if ( ! empty( $model['show_scope_dialog'] ) ) : ?>
	<div class="gachireai-modal gachireai-modal--reset" data-gachireai-scope-dialog>
		<div class="gachireai-modal__panel" role="dialog" aria-modal="true" aria-labelledby="gachireai-scope-mixed-title">
			<h3 class="gachireai-modal__title" id="gachireai-scope-mixed-title"><?php echo wp_kses_post( $model['scope_mixed_title'] ?? '' ); ?></h3>
			<p class="gachireai-modal__desc"><?php echo wp_kses_post( $model['scope_mixed_desc'] ?? '' ); ?></p>
			<?php if ( ! empty( $model['scope_mixed_rows'] ) ) : ?>
				<ul class="gachireai-modal__list">
					<?php foreach ( $model['scope_mixed_rows'] as $row ) : ?>
						<li><?php echo wp_kses_post( $row['item_label'] ?? '' ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<p class="gachireai-modal__actions">
				<button type="submit" class="button button-primary" name="<?php echo wp_kses_post( $model['scope_mixed_confirm_name'] ?? '' ); ?>" value="1" data-gachireai-ajax="<?php echo wp_kses_post( $model['scope_mixed_save_action'] ?? '' ); ?>" data-gachireai-scope-submit><?php echo wp_kses_post( $model['scope_mixed_submit_label'] ?? '' ); ?></button>
				<button type="button" class="button" data-gachireai-scope-cancel><?php echo wp_kses_post( $model['scope_mixed_cancel_label'] ?? '' ); ?></button>
			</p>
		</div>
	</div>
<?php endif; ?>
