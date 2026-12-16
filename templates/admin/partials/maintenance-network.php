<?php
?>
	<?php if ( ! empty( $model['network_visible'] ) ) : ?>
	<section class="gachireai-section" id="gachireai-section-network">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['network_title'] ?? '' ); ?></h2>
			<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['network_description'] ?? '' ); ?></p>
		</header>
		<div class="gachireai-section__main">
			<?php if ( ! empty( $model['network_show_not_pro'] ) ) : ?>
			<div class="notice inline notice-warning"><p><?php echo wp_kses_post( $model['network_pro_notice'] ?? '' ); ?></p></div>
			<?php endif; ?>
			<p class="description"><?php echo wp_kses_post( $model['network_status_label'] ?? '' ); ?></p>
			<p class="description"><?php echo wp_kses_post( $model['network_paths_note'] ?? '' ); ?></p>
			<?php if ( ! empty( $model['network_messages'] ) ) : ?>
			<div class="gachireai-section__messages">
				<?php foreach ( $model['network_messages'] as $msg ) : ?>
				<div class="notice inline notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<?php if ( ! empty( $model['network_show_network_setup'] ) ) : ?>
			<p class="description"><?php echo wp_kses_post( $model['network_network_setup_guide'] ?? '' ); ?></p>
			<p class="gachireai-section__actions">
				<a class="button button-primary" href="<?php echo wp_kses_post( $model['network_network_setup_url'] ?? '' ); ?>"><?php echo wp_kses_post( $model['network_network_setup_label'] ?? '' ); ?></a>
			</p>
			<?php endif; ?>
			<?php if ( ! empty( $model['network_show_form'] ) ) : ?>
			<form method="post" action="<?php echo wp_kses_post( $model['network_action_url'] ?? '' ); ?>">
				<?php if ( ! empty( $model['network_hidden_fields'] ) ) : ?>
					<?php foreach ( $model['network_hidden_fields'] as $hidden ) : ?>
					<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
					<?php endforeach; ?>
				<?php endif; ?>
				<input type="hidden" name="<?php echo wp_kses_post( $model['network_step_field'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['network_step_value'] ?? '' ); ?>">
				<?php if ( ! empty( $model['network_show_subdomain'] ) ) : ?>
				<p class="gachireai-maintenance__risk">
					<label><input type="radio" name="<?php echo wp_kses_post( $model['network_subdomain_name'] ?? '' ); ?>" value="0"<?php echo wp_kses_post( ! empty( $model['network_subdir_checked'] ) ? ' checked' : '' ); ?><?php echo wp_kses_post( ! empty( $model['network_subdir_disabled'] ) ? ' disabled' : '' ); ?>> <?php echo wp_kses_post( $model['network_subdir_label'] ?? '' ); ?></label>
					<label><input type="radio" name="<?php echo wp_kses_post( $model['network_subdomain_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $model['network_subdomain_checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $model['network_subdomain_label'] ?? '' ); ?></label>
				</p>
				<?php if ( ! empty( $model['network_subdir_note'] ) ) : ?>
				<p class="description"><?php echo wp_kses_post( $model['network_subdir_note'] ); ?></p>
				<?php endif; ?>
				<?php endif; ?>
				<p class="gachireai-section__actions">
					<button type="button" class="button button-primary" data-gachireai-network-open><?php echo wp_kses_post( $model['network_button_label'] ?? '' ); ?></button>
				</p>
				<div class="gachireai-modal gachireai-modal--reset" data-gachireai-network-dialog hidden>
					<div class="gachireai-modal__panel" role="dialog" aria-modal="true" aria-labelledby="gachireai-network-title">
						<h3 class="gachireai-modal__title" id="gachireai-network-title"><?php echo wp_kses_post( $model['network_confirm_title'] ?? '' ); ?></h3>
						<p class="gachireai-modal__desc"><?php echo wp_kses_post( $model['network_confirm_description'] ?? '' ); ?></p>
						<?php if ( ! empty( $model['network_confirm_warning'] ) ) : ?>
						<p class="gachireai-modal__desc"><?php echo wp_kses_post( $model['network_confirm_warning'] ); ?></p>
						<?php endif; ?>
						<p class="gachireai-maintenance__risk">
							<label><input type="checkbox" name="<?php echo wp_kses_post( $model['network_confirm_name'] ?? '' ); ?>" value="1" data-gachireai-network-agree> <?php echo wp_kses_post( $model['network_confirm_label'] ?? '' ); ?></label>
						</p>
						<p class="gachireai-modal__actions">
							<button type="submit" class="button button-primary" data-gachireai-network-submit disabled="disabled"><?php echo wp_kses_post( $model['network_confirm_button'] ?? '' ); ?></button>
							<button type="button" class="button" data-gachireai-network-cancel><?php echo wp_kses_post( $model['network_cancel_label'] ?? '' ); ?></button>
						</p>
					</div>
				</div>
			</form>
			<?php endif; ?>
			<?php if ( ! empty( $model['network_complete'] ) ) : ?>
			<p class="gachireai-section__actions">
				<button type="button" class="button" disabled="disabled"><?php echo wp_kses_post( $model['network_button_label'] ?? '' ); ?></button>
				<span class="gachireai-section__note"><?php echo wp_kses_post( $model['network_complete_message'] ?? '' ); ?></span>
			</p>
			<?php endif; ?>
			<p class="description"><?php echo wp_kses_post( $model['network_server_note'] ?? '' ); ?></p>
		</div>
	</section>
	<?php endif; ?>
