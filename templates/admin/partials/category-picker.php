<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="gachireai-modal__body" id="<?php echo wp_kses_post( $model['body_id'] ?? '' ); ?>">
	<h3 class="gachireai-modal__title" id="gachireai-category-picker-title"><?php echo wp_kses_post( $model['title'] ?? '' ); ?></h3>
	<?php if ( ! empty( $model['description'] ) ) : ?>
		<p class="description"><?php echo wp_kses_post( $model['description'] ); ?></p>
	<?php endif; ?>
	<?php if ( ! empty( $model['path'] ) ) : ?>
		<nav class="gachireai-category__path">
			<?php foreach ( $model['path'] as $crumb ) : ?>
				<?php if ( ! empty( $crumb['is_current'] ) ) : ?>
					<span class="gachireai-category__crumb gachireai-category__crumb--current"><?php echo wp_kses_post( $crumb['label'] ?? '' ); ?></span>
				<?php else : ?>
					<button type="button" class="gachireai-category__crumb" data-gachireai-category-open="<?php echo wp_kses_post( $crumb['open_action'] ?? '' ); ?>" data-gachireai-category-parent="<?php echo wp_kses_post( $crumb['genre_id'] ?? '' ); ?>"><?php echo wp_kses_post( $crumb['label'] ?? '' ); ?></button>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
	<?php if ( ! empty( $model['messages'] ) ) : ?>
		<?php foreach ( $model['messages'] as $msg ) : ?>
			<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
		<?php endforeach; ?>
	<?php endif; ?>
	<?php if ( ! empty( $model['children'] ) ) : ?>
		<div class="gachireai-category__nodes" role="radiogroup" aria-label="<?php echo wp_kses_post( $model['title'] ?? '' ); ?>">
			<?php foreach ( $model['children'] as $child ) : ?>
				<div class="gachireai-category__node">
					<label class="gachireai-category__choice">
						<input type="radio" name="gachireai_category_node" value="<?php echo wp_kses_post( $child['genre_id'] ?? '' ); ?>">
						<span><?php echo wp_kses_post( $child['name'] ?? '' ); ?></span>
					</label>
					<button type="button" class="gachireai-category__crumb" data-gachireai-category-open="<?php echo wp_kses_post( $child['open_action'] ?? '' ); ?>" data-gachireai-category-parent="<?php echo wp_kses_post( $child['genre_id'] ?? '' ); ?>"><?php echo wp_kses_post( $child['open_label'] ?? '' ); ?></button>
				</div>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<p class="<?php echo wp_kses_post( $model['empty_class'] ?? '' ); ?>"><?php echo wp_kses_post( $model['empty_message'] ?? '' ); ?></p>
	<?php endif; ?>
	<div class="gachireai-modal__actions">
		<?php if ( ! empty( $model['children'] ) ) : ?>
			<button type="button" class="button button-primary" data-gachireai-category-pick="<?php echo wp_kses_post( $model['pick_action'] ?? '' ); ?>"><?php echo wp_kses_post( $model['pick_label'] ?? '' ); ?></button>
		<?php endif; ?>
		<button type="button" class="button" data-gachireai-category-close="1"><?php echo wp_kses_post( $model['close_label'] ?? '' ); ?></button>
		<?php if ( empty( $model['children'] ) ) : ?>
			<button type="button" class="button button-primary" data-gachireai-category-pick-current="<?php echo wp_kses_post( $model['pick_action'] ?? '' ); ?>" data-gachireai-category-current-id="<?php echo wp_kses_post( $model['current_id'] ?? '' ); ?>"><?php echo wp_kses_post( $model['add_current_label'] ?? '' ); ?></button>
		<?php endif; ?>
	</div>
</div>
