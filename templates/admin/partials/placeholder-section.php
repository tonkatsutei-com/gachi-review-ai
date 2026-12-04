<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><section class="gachireai-section">
	<header class="gachireai-section__header">
		<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['placeholder_title'] ?? '' ); ?></h2>
		<?php if ( ! empty( $model['placeholder_desc'] ) ) : ?>
			<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['placeholder_desc'] ); ?></p>
		<?php endif; ?>
	</header>
	<div class="gachireai-section__main">
		<div class="gachireai-block">
			<div class="gachireai-block__main">
				<p class="description"><?php echo wp_kses_post( $model['placeholder_text'] ?? '' ); ?></p>
			</div>
		</div>
	</div>
</section>
