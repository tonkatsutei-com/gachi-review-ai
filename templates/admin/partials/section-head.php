<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><header class="gachireai-section__header">
	<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['title'] ?? '' ); ?></h2>
	<?php if ( ! empty( $model['description'] ) ) : ?>
		<?php if ( ! empty( $model['used_by'] ) ) : ?>
			<div class="gachireai-section__desc gachireai-section__desc--row">
				<p class="gachireai-section__desc-text"><?php echo wp_kses_post( $model['description'] ); ?></p>
				<span class="gachireai-source-meta">
					<span class="gachireai-source-tags">
						<?php foreach ( $model['used_by'] as $tag ) : ?>
							<span class="gachireai-source-tag gachireai-source-tag--<?php echo wp_kses_post( $tag['tag_key'] ?? '' ); ?>"><?php echo wp_kses_post( $tag['tag_label'] ?? '' ); ?></span>
						<?php endforeach; ?>
					</span>
					<?php if ( ! empty( $model['url'] ) && ! empty( $model['url_label'] ) ) : ?>
						<a class="gachireai-source-link" href="<?php echo wp_kses_post( $model['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo wp_kses_post( $model['url_label'] ); ?></a>
					<?php endif; ?>
				</span>
			</div>
		<?php else : ?>
			<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['description'] ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
</header>
