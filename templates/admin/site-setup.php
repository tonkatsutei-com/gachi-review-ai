<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="wrap gachireai-admin">
	<?php echo gachireai_render( 'admin/partials/page-head', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/tabs', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/form-sections', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/site-elements', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/site-images', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/static-pages', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/disclosure', $model ); ?>
	<?php if ( ! empty( $model['modal'] ) ) : ?>
		<div class="gachireai-modal" id="<?php echo wp_kses_post( $model['picker_id'] ?? '' ); ?>" hidden>
			<div class="gachireai-modal__panel" role="dialog" aria-modal="true" aria-labelledby="gachireai-category-picker-title">
				<?php echo gachireai_render( 'admin/partials/category-picker', $model ); ?>
			</div>
		</div>
	<?php endif; ?>
</div>
