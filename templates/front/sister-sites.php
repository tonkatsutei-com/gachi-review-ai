<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php  ?>
<?php if ( ! empty( $model['sites'] ) ) : ?>
<div class="gachireai-sister-sites">
	<?php if ( ! empty( $model['has_title'] ) ) : ?>
	<div class="gachireai-sister-sites__title" role="heading" aria-level="2"><?php echo wp_kses_post( $model['title'] ?? '' ); ?></div>
	<?php endif; ?>
	<ul class="gachireai-sister-sites__list">
		<?php foreach ( $model['sites'] as $site ) : ?>
		<li class="gachireai-sister-sites__item">
			<a class="gachireai-sister-sites__card" href="<?php echo wp_kses_post( $site['site_url'] ?? '' ); ?>">
				<?php if ( ! empty( $site['has_image'] ) ) : ?>
				<span class="gachireai-sister-sites__thumb"><img src="<?php echo wp_kses_post( $site['image_url'] ?? '' ); ?>" alt="<?php echo wp_kses_post( $site['site_name'] ?? '' ); ?>" loading="lazy"></span>
				<?php endif; ?>
				<span class="gachireai-sister-sites__body">
					<span class="gachireai-sister-sites__name"><?php echo wp_kses_post( $site['site_name'] ?? '' ); ?></span>
					<?php if ( ! empty( $site['has_description'] ) ) : ?>
					<span class="gachireai-sister-sites__desc"><?php echo wp_kses_post( $site['site_description'] ?? '' ); ?></span>
					<?php endif; ?>
				</span>
			</a>
		</li>
		<?php endforeach; ?>
	</ul>
</div>
<?php endif; ?>
