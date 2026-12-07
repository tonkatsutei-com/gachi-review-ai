<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- source_html は ai-generate-metabox テンプレートでエスケープ済み
?><div id="gachireai-ai-sidebar-source" hidden>
	<div class="gachireai-ai-sidebar-inner">
		<p class="gachireai-ai-sidebar-title"><span class="dashicons dashicons-megaphone gachireai-ai-sidebar-title__icon" aria-hidden="true"></span><?php echo esc_html__( 'ガチレビュー.AI', GACHIREAI_TEXT_DOMAIN ); ?></p>
		<?php echo $model['source_html'] ?? ''; ?>
	</div>
</div>
