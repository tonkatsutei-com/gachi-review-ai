<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="wrap gachireai-admin">
	<?php echo gachireai_render( 'admin/partials/page-head', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/tabs', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/article-settings', $model ); ?>
	<?php do_action( 'gachireai_article_settings_extra', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/form-sections', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/card-settings', $model ); ?>
</div>
