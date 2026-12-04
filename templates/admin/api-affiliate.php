<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="wrap gachireai-admin">
	<?php echo gachireai_render( 'admin/partials/page-head', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/tabs', $model ); ?>
	<?php if ( ! empty( $model['head_forms'] ) ) : ?>
		<?php foreach ( $model['head_forms'] as $form ) : ?>
			<?php echo gachireai_render( 'admin/partials/form-sections', $form ); ?>
		<?php endforeach; ?>
	<?php endif; ?>
	<?php if ( ! empty( $model['forms'] ) ) : ?>
		<?php foreach ( $model['forms'] as $form ) : ?>
			<?php echo gachireai_render( 'admin/partials/form-sections', $form ); ?>
		<?php endforeach; ?>
	<?php endif; ?>
</div>
