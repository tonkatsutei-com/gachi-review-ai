<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="gachireai-loading" role="status" aria-label="読み込み中">
	<span class="dashicons dashicons-minus"></span>
</div>
<header class="gachireai-page-head">
	<h1 class="gachireai-page-head__title"><?php echo wp_kses_post( $model['page_title'] ?? '' ); ?></h1>
	<span class="gachireai-page-head__brand"><?php echo wp_kses_post( $model['plugin_brand'] ?? '' ); ?><span class="gachireai-page-head__version"><?php echo wp_kses_post( $model['plugin_version'] ?? '' ); ?></span></span>
</header>
<?php if ( ! empty( $model['notices'] ) ) : ?>
	<?php foreach ( $model['notices'] as $notice ) : ?>
		<?php echo gachireai_render( 'admin/partials/notice', $notice ); ?>
	<?php endforeach; ?>
<?php endif; ?>
