<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><section class="gachireai-section" id="gachireai-section-site-create">
	<header class="gachireai-section__header">
		<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['site_create_title'] ?? '' ); ?></h2>
		<p class="gachireai-section__desc gachireai-section__desc--preline"><?php echo wp_kses_post( $model['site_create_intro'] ?? '' ); ?></p>
	</header>
	<div class="gachireai-section__main">
		<?php echo gachireai_render( 'admin/partials/site-create-form', $model ); ?>
	</div>
</section>
