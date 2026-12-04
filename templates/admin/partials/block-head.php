<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php  ?>
<?php if ( ! empty( $model['block_title'] ) ) : ?>
	<div class="gachireai-block__head">
		<h3 class="gachireai-block__title"><?php echo wp_kses_post( $model['block_title'] ); ?></h3>
		<?php if ( ! empty( $model['block_head_buttons'] ) ) : ?>
			<div class="gachireai-block__actions gachireai-block__actions--head">
				<?php foreach ( $model['block_head_buttons'] as $button ) : ?>
					<button type="submit"<?php echo wp_kses_post( ! empty( $button['btn_name'] ) ? ' name="' . $button['btn_name'] . '" value="' . ( $button['btn_value'] ?? '' ) . '"' : '' ); ?> class="button<?php echo wp_kses_post( ! empty( $button['btn_primary'] ) ? ' button-primary' : '' ); ?>"<?php echo wp_kses_post( ! empty( $button['btn_disabled'] ) ? ' disabled' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_title'] ) ? ' title="' . $button['btn_title'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_action'] ) ? ' data-gachireai-ajax="' . $button['btn_action'] . '"' : '' ); ?><?php echo wp_kses_post( ! empty( $button['btn_testing'] ) ? ' data-gachireai-testing="1"' : '' ); ?>><?php echo gachireai_render( 'admin/partials/button-icon', $button ); ?><?php echo wp_kses_post( $button['btn_label'] ?? '' ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>
<?php if ( ! empty( $model['block_head_messages'] ) ) : ?>
	<div class="gachireai-block__messages gachireai-block__messages--head">
		<?php foreach ( $model['block_head_messages'] as $msg ) : ?>
			<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
