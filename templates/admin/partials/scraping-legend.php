<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php if ( ! empty( $model['tag_descriptions'] ) ) : ?>
	<div class="gachireai-scraping-legend">
		<?php foreach ( $model['tag_descriptions'] as $tag ) : ?>
			<div class="gachireai-scraping-legend__item">
				<span class="gachireai-scraping-tag gachireai-scraping-tag--<?php echo wp_kses_post( $tag['tag_key'] ?? '' ); ?>"><?php echo wp_kses_post( $tag['tag_label'] ?? '' ); ?></span>
				<span class="gachireai-scraping-legend__desc"><?php echo wp_kses_post( $tag['tag_description'] ?? '' ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
