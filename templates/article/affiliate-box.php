<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="gachireai-affiliate gachireai-affiliate--<?php echo wp_kses_post( $model['affiliate_pattern'] ?? '' ); ?><?php echo wp_kses_post( ! empty( $model['affiliate_cta'] ) ? ' gachireai-affiliate--cta' : '' ); ?>">
	<?php if ( ! empty( $model['affiliate_title'] ) ) : ?>
	<p class="gachireai-affiliate__title"><?php echo wp_kses_post( $model['affiliate_title'] ); ?></p>
	<?php endif; ?>
	<div class="gachireai-affiliate__card">
		<div class="gachireai-affiliate__main">
			<?php if ( ! empty( $model['affiliate_has_image'] ) ) : ?>
			<div class="gachireai-affiliate__media">
				<?php if ( ! empty( $model['affiliate_has_image_link'] ) ) : ?>
				<a class="gachireai-affiliate__image-link" href="<?php echo wp_kses_post( $model['affiliate_image_link'] ?? '' ); ?>" target="_blank" rel="nofollow sponsored noopener">
				<?php endif; ?>
				<img class="gachireai-affiliate__image" src="<?php echo wp_kses_post( $model['affiliate_image_url'] ?? '' ); ?>" alt="<?php echo wp_kses_post( $model['affiliate_product_name'] ?? '' ); ?>" loading="lazy">
				<?php if ( ! empty( $model['affiliate_has_image_link'] ) ) : ?>
				</a>
				<?php endif; ?>
			</div>
			<?php endif; ?>
			<div class="gachireai-affiliate__body">
				<p class="gachireai-affiliate__name">
					<?php if ( ! empty( $model['affiliate_has_link'] ) ) : ?>
					<a class="gachireai-affiliate__name-link" href="<?php echo wp_kses_post( $model['affiliate_link'] ?? '' ); ?>" target="_blank" rel="nofollow sponsored noopener"><?php echo wp_kses_post( $model['affiliate_product_name'] ?? '' ); ?></a>
					<?php else : ?>
					<?php echo wp_kses_post( $model['affiliate_product_name'] ?? '' ); ?>
					<?php endif; ?>
				</p>
				<?php if ( ! empty( $model['affiliate_has_price'] ) ) : ?>
				<p class="gachireai-affiliate__price"><?php echo wp_kses_post( $model['affiliate_price'] ?? '' ); ?><?php if ( ! empty( $model['affiliate_has_price_note'] ) ) : ?><span class="gachireai-affiliate__price-note"><?php if ( ! empty( $model['affiliate_has_price_note_date'] ) ) : ?><span class="gachireai-affiliate__price-note-line"><?php echo wp_kses_post( $model['affiliate_price_note_date'] ?? '' ); ?></span><?php endif; ?><span class="gachireai-affiliate__price-note-line"><?php echo wp_kses_post( $model['affiliate_price_note_disclaimer'] ?? '' ); ?></span></span><?php endif; ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( ! empty( $model['affiliate_searches'] ) ) : ?>
		<ul class="gachireai-affiliate__searches">
			<?php foreach ( $model['affiliate_searches'] as $search ) : ?>
			<li class="gachireai-affiliate__search-item<?php echo wp_kses_post( ! empty( $search['search_ec'] ) ? ' gachireai-affiliate__search-item--' . $search['search_ec'] : '' ); ?>">
				<a class="gachireai-affiliate__search" href="<?php echo wp_kses_post( $search['search_url'] ?? '' ); ?>" target="_blank" rel="nofollow sponsored noopener">
					<?php if ( ! empty( $search['search_has_icon'] ) ) : ?>
					<img class="gachireai-affiliate__search-icon" src="<?php echo wp_kses_post( $search['search_icon'] ?? '' ); ?>" alt="" loading="lazy">
					<?php endif; ?>
					<span class="gachireai-affiliate__search-label"><?php echo wp_kses_post( $search['search_label'] ?? '' ); ?></span>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>
	</div>
	<p class="gachireai-affiliate__disclosure"><?php echo wp_kses_post( $model['affiliate_disclosure'] ?? '' ); ?></p>
</div>
