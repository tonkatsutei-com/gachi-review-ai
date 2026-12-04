<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php  ?>
<!-- wp:shortcode -->
[gachireai_top_eyecatch]
<!-- /wp:shortcode -->
<!-- wp:heading --><h2 class="wp-block-heading"><?php echo wp_kses_post( $model['intro_heading'] ?? '' ); ?></h2><!-- /wp:heading -->
<!-- wp:shortcode -->
[gachireai_profile_photo]
<!-- /wp:shortcode -->
<?php if ( ! empty( $model['profile_paragraphs'] ) ) : ?>
<?php foreach ( $model['profile_paragraphs'] as $para ) : ?>
<!-- wp:paragraph --><p><?php echo wp_kses_post( $para['text'] ?? '' ); ?></p><!-- /wp:paragraph -->
<?php endforeach; ?>
<?php endif; ?>
<!-- wp:heading --><h2 class="wp-block-heading"><?php echo wp_kses_post( $model['about_heading'] ?? '' ); ?></h2><!-- /wp:heading -->
<?php if ( ! empty( $model['description'] ) ) : ?>
<!-- wp:paragraph --><p><?php echo wp_kses_post( $model['description'] ); ?></p><!-- /wp:paragraph -->
<?php endif; ?>
<?php if ( ! empty( $model['scope_paragraphs'] ) ) : ?>
<?php foreach ( $model['scope_paragraphs'] as $para ) : ?>
<!-- wp:paragraph --><p><?php echo wp_kses_post( $para['text'] ?? '' ); ?></p><!-- /wp:paragraph -->
<?php endforeach; ?>
<?php endif; ?>
<?php if ( ! empty( $model['has_privacy'] ) ) : ?>
<!-- wp:paragraph --><p><?php echo wp_kses_post( $model['disclosure_text'] ?? '' ); ?><?php echo wp_kses_post( $model['disclosure_link_prefix'] ?? '' ); ?><a href="<?php echo wp_kses_post( $model['privacy_url'] ?? '' ); ?>"><?php echo wp_kses_post( $model['privacy_label'] ?? '' ); ?></a><?php echo wp_kses_post( $model['disclosure_link_suffix'] ?? '' ); ?></p><!-- /wp:paragraph -->
<?php else : ?>
<!-- wp:paragraph --><p><?php echo wp_kses_post( $model['disclosure_text'] ?? '' ); ?></p><!-- /wp:paragraph -->
<?php endif; ?>
