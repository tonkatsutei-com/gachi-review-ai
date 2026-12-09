<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="gachireai-ai-generate" data-gachireai-ai-generate-box>
	<div class="gachireai-ai-generate__actions">
		<button type="button" class="button button-primary" data-gachireai-ai-generate<?php echo wp_kses_post( ! empty( $model['ai_generate_is_disabled'] ) ? ' disabled="disabled" title="' . ( $model['ai_generate_blocked_reason'] ?? '' ) . '"' : '' ); ?>><span class="gachireai-icon gachireai-icon--<?php echo wp_kses_post( $model['ai_generate_icon'] ?? '' ); ?>"></span><span class="gachireai-ai-generate__label"><?php echo wp_kses_post( $model['ai_generate_label'] ?? '' ); ?></span><span class="gachireai-ai-generate__label-short"><?php echo wp_kses_post( $model['ai_generate_label_short'] ?? '' ); ?></span></button>
	</div>
	<dialog class="gachireai-ai-overlay" data-gachireai-ai-overlay data-gachireai-ai-overlay-total="<?php echo wp_kses_post( $model['ai_generate_total'] ?? '' ); ?>">
		<div class="gachireai-ai-overlay__panel" role="status" aria-live="polite">
			<div class="gachireai-ai-overlay__robot"><span class="gachireai-icon gachireai-icon--robot"></span></div>
			<p class="gachireai-ai-overlay__title"><?php echo wp_kses_post( $model['ai_generate_overlay_title'] ?? '' ); ?></p>
			<div class="gachireai-ai-overlay__dots">
				<?php if ( ! empty( $model['ai_generate_dots'] ) ) : ?>
					<?php foreach ( $model['ai_generate_dots'] as $dot ) : ?>
						<span class="gachireai-ai-overlay__dot" data-gachireai-ai-overlay-dot="<?php echo wp_kses_post( $dot['dot_index'] ?? '' ); ?>"></span>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
			<p class="gachireai-ai-overlay__fraction" data-gachireai-ai-overlay-fraction><span data-gachireai-ai-overlay-num><?php echo wp_kses_post( $model['ai_generate_initial_phase'] ?? '' ); ?></span><span class="gachireai-ai-overlay__slash">/</span><span data-gachireai-ai-overlay-total><?php echo wp_kses_post( $model['ai_generate_total'] ?? '' ); ?></span></p>
			<p class="gachireai-ai-overlay__label" data-gachireai-ai-overlay-label><?php echo wp_kses_post( $model['ai_generate_initial_label'] ?? '' ); ?></p>
			<p class="gachireai-ai-overlay__retry" data-gachireai-ai-overlay-retry hidden><?php echo wp_kses_post( $model['ai_generate_retry_label'] ?? '' ); ?></p>
			<button type="button" class="button gachireai-ai-overlay__abort" data-gachireai-ai-overlay-abort><?php echo wp_kses_post( $model['ai_generate_abort_label'] ?? '' ); ?></button>
		</div>
	</dialog>
	<dialog class="gachireai-ai-result" data-gachireai-ai-result>
		<div class="gachireai-ai-result__panel">
			<p class="gachireai-ai-result__title"><?php echo $model['ai_generate_result_title'] ?? ''; ?></p>
			<?php if ( '' !== ( $model['ai_generate_result_summary'] ?? '' ) ) : ?>
				<p class="gachireai-ai-result__summary"><?php echo $model['ai_generate_result_summary'] ?? ''; ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $model['ai_generate_result_reasons'] ) ) : ?>
				<p class="gachireai-ai-result__heading"><?php echo $model['ai_generate_result_reasons_heading'] ?? ''; ?></p>
				<ul class="gachireai-ai-result__list">
					<?php foreach ( $model['ai_generate_result_reasons'] as $reason ) : ?>
						<li><strong><?php echo $reason['name'] ?? ''; ?></strong><?php if ( '' !== ( $reason['name'] ?? '' ) ) : ?>：<?php endif; ?><?php echo $reason['text'] ?? ''; ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( ! empty( $model['ai_generate_result_countermeasures'] ) ) : ?>
				<p class="gachireai-ai-result__heading"><?php echo $model['ai_generate_result_countermeasures_heading'] ?? ''; ?></p>
				<ul class="gachireai-ai-result__list">
					<?php foreach ( $model['ai_generate_result_countermeasures'] as $measure ) : ?>
						<li><?php echo $measure; ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<button type="button" class="button button-primary gachireai-ai-result__close" data-gachireai-ai-result-close><?php echo $model['ai_generate_result_close_label'] ?? ''; ?></button>
		</div>
	</dialog>
</div>
