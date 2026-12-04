<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php  ?>
<?php if ( ! empty( $model['has_title'] ) ) : ?>
<h1 class="gachireai-top-eyecatch__title"><?php echo wp_kses_post( $model['title'] ?? '' ); ?></h1>
<?php endif; ?>
<?php if ( ! empty( $model['image_url'] ) ) : ?>
<figure class="wp-block-image size-large"><img src="<?php echo wp_kses_post( $model['image_url'] ); ?>" alt="<?php echo wp_kses_post( $model['image_alt'] ?? '' ); ?>"/></figure>
<?php endif; ?>
