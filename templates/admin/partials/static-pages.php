<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><form method="post" action="<?php echo wp_kses_post( $model['static_pages_form_action'] ?? '' ); ?>">
	<?php if ( ! empty( $model['static_pages_hidden_fields'] ) ) : ?>
		<?php foreach ( $model['static_pages_hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<section class="gachireai-section"<?php echo wp_kses_post( ! empty( $model['static_pages_anchor'] ) ? ' id="gachireai-section-' . $model['static_pages_anchor'] . '"' : '' ); ?>>
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['static_pages_title'] ?? '' ); ?></h2>
			<?php if ( ! empty( $model['static_pages_intro'] ) ) : ?>
				<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['static_pages_intro'] ); ?></p>
			<?php endif; ?>
		</header>
		<div class="gachireai-section__main">
			<div class="gachireai-block">
				<h3 class="gachireai-block__title"><?php echo wp_kses_post( $model['static_pages_top_title'] ?? '' ); ?></h3>
				<div class="gachireai-block__main">
					<p class="description"><?php echo wp_kses_post( $model['static_pages_top_text'] ?? '' ); ?></p>
				</div>
				<div class="gachireai-block__footer">
					<div class="gachireai-block__actions">
						<button type="submit" class="button"<?php echo wp_kses_post( ! empty( $model['static_pages_generate_top_action'] ) ? ' data-gachireai-ajax="' . $model['static_pages_generate_top_action'] . '"' : '' ); ?>><?php echo wp_kses_post( $model['static_pages_generate_top_label'] ?? '' ); ?></button>
					</div>
					<div class="gachireai-block__messages">
						<?php if ( ! empty( $model['static_pages_top_messages'] ) ) : ?>
							<?php foreach ( $model['static_pages_top_messages'] as $msg ) : ?>
								<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?><?php if ( ! empty( $msg['msg_links'] ) ) : ?>&#32;<?php foreach ( $msg['msg_links'] as $link ) : ?><span class="gachireai-notice__link"><a href="<?php echo wp_kses_post( $link['url'] ?? '' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo wp_kses_post( $link['label'] ?? '' ); ?></a></span><?php endforeach; ?><?php endif; ?></p></div>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<div class="gachireai-block">
				<h3 class="gachireai-block__title"><?php echo wp_kses_post( $model['static_pages_policy_title'] ?? '' ); ?></h3>
				<div class="gachireai-block__main">
					<p class="description"><?php echo wp_kses_post( $model['static_pages_policy_text'] ?? '' ); ?></p>
				</div>
				<div class="gachireai-block__footer">
					<div class="gachireai-block__actions">
						<button type="submit" class="button"<?php echo wp_kses_post( ! empty( $model['static_pages_generate_policy_action'] ) ? ' data-gachireai-ajax="' . $model['static_pages_generate_policy_action'] . '"' : '' ); ?>><?php echo wp_kses_post( $model['static_pages_generate_policy_label'] ?? '' ); ?></button>
					</div>
					<div class="gachireai-block__messages">
						<?php if ( ! empty( $model['static_pages_policy_messages'] ) ) : ?>
							<?php foreach ( $model['static_pages_policy_messages'] as $msg ) : ?>
								<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?><?php if ( ! empty( $msg['msg_links'] ) ) : ?>&#32;<?php foreach ( $msg['msg_links'] as $link ) : ?><span class="gachireai-notice__link"><a href="<?php echo wp_kses_post( $link['url'] ?? '' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo wp_kses_post( $link['label'] ?? '' ); ?></a></span><?php endforeach; ?><?php endif; ?></p></div>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
</form>
