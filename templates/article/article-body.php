<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php if ( ! empty( $model['blocks'] ) ) : ?>
<?php foreach ( $model['blocks'] as $block ) : ?>
<?php if ( ! empty( $block['block_is_h2'] ) ) : ?><!-- wp:heading <?php echo wp_kses_post( $block['block_attrs'] ?? '' ); ?> --><h2 class="wp-block-heading"><?php echo wp_kses_post( $block['block_text'] ?? '' ); ?></h2><!-- /wp:heading --><?php endif; ?>
<?php if ( ! empty( $block['block_is_h3'] ) ) : ?><!-- wp:heading <?php echo wp_kses_post( $block['block_attrs'] ?? '' ); ?> --><h3 class="wp-block-heading"><?php echo wp_kses_post( $block['block_text'] ?? '' ); ?></h3><!-- /wp:heading --><?php endif; ?>
<?php if ( ! empty( $block['block_is_ul'] ) ) : ?><!-- wp:list --><ul class="wp-block-list"><?php if ( ! empty( $block['block_items'] ) ) : ?><?php foreach ( $block['block_items'] as $item ) : ?><li><?php echo wp_kses_post( is_array( $item ) ? (string) ( $item['value'] ?? '' ) : (string) $item ); ?></li><?php endforeach; ?><?php endif; ?></ul><!-- /wp:list --><?php if ( ! empty( $block['block_has_source_note'] ) ) : ?><!-- wp:shortcode -->[gachireai_source kind="note-list" reviews="<?php echo wp_kses_post( $block['block_source_reviews'] ?? '' ); ?>"]<!-- /wp:shortcode --><?php endif; ?><?php endif; ?>
<?php echo $block['block_markup'] ?? ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 有料アドオンが描画済みの HTML ?>
<?php if ( ! empty( $block['block_is_p'] ) ) : ?><!-- wp:paragraph --><p><?php echo wp_kses_post( $block['block_text'] ?? '' ); ?><?php if ( ! empty( $block['block_has_source_note'] ) ) : ?>[gachireai_source kind="note" reviews="<?php echo wp_kses_post( $block['block_source_reviews'] ?? '' ); ?>"]<?php endif; ?></p><!-- /wp:paragraph --><?php endif; ?>
<?php endforeach; ?>
<?php endif; ?>
