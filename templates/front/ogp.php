<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><meta property="og:type" content="<?php echo wp_kses_post( $model['og_type'] ?? '' ); ?>">
<meta property="og:title" content="<?php echo wp_kses_post( $model['og_title'] ?? '' ); ?>">
<?php if ( ! empty( $model['has_description'] ) ) : ?>
<meta property="og:description" content="<?php echo wp_kses_post( $model['og_description'] ?? '' ); ?>">
<?php endif; ?>
<meta property="og:url" content="<?php echo wp_kses_post( $model['og_url'] ?? '' ); ?>">
<?php if ( ! empty( $model['has_image'] ) ) : ?>
<meta property="og:image" content="<?php echo wp_kses_post( $model['og_image'] ?? '' ); ?>">
<?php endif; ?>
<meta property="og:site_name" content="<?php echo wp_kses_post( $model['og_site_name'] ?? '' ); ?>">
<meta property="og:locale" content="<?php echo wp_kses_post( $model['og_locale'] ?? '' ); ?>">
<meta name="twitter:card" content="<?php echo wp_kses_post( $model['twitter_card'] ?? '' ); ?>">
<meta name="twitter:title" content="<?php echo wp_kses_post( $model['og_title'] ?? '' ); ?>">
<?php if ( ! empty( $model['has_description'] ) ) : ?>
<meta name="twitter:description" content="<?php echo wp_kses_post( $model['og_description'] ?? '' ); ?>">
<?php endif; ?>
<?php if ( ! empty( $model['has_image'] ) ) : ?>
<meta name="twitter:image" content="<?php echo wp_kses_post( $model['og_image'] ?? '' ); ?>">
<?php endif; ?>
