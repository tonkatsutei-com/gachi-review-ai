<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="wrap gachireai-admin">
	<?php echo gachireai_render( 'admin/partials/page-head', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/tabs', $model ); ?>
	<?php if ( ! empty( $model['recommended_plugins_groups'] ) ) : ?>
	<section class="gachireai-section">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['recommended_plugins_title'] ?? '' ); ?></h2>
			<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['recommended_plugins_description'] ?? '' ); ?></p>
		</header>
		<div class="gachireai-section__main">
			<?php foreach ( $model['recommended_plugins_groups'] as $group ) : ?>
				<?php $g = array_merge( $model, $group ); ?>
				<div class="gachireai-recommended__group">
					<h3 class="gachireai-block__title"><?php echo wp_kses_post( $g['group_title'] ?? '' ); ?></h3>
					<?php if ( ! empty( $g['items'] ) ) : ?>
					<ul class="gachireai-recommended__list">
						<?php foreach ( $g['items'] as $item ) : ?>
							<?php $it = array_merge( $g, $item ); ?>
							<li class="gachireai-recommended__item">
								<strong class="gachireai-recommended__name"><?php echo wp_kses_post( $it['item_name'] ?? '' ); ?></strong>
								<p class="gachireai-recommended__desc"><?php echo wp_kses_post( $it['item_description'] ?? '' ); ?></p>
								<form method="post" action="<?php echo wp_kses_post( $it['recommended_plugins_action_url'] ?? '' ); ?>" class="gachireai-recommended__form">
									<?php if ( ! empty( $it['recommended_plugins_hidden_fields'] ) ) : ?>
										<?php foreach ( $it['recommended_plugins_hidden_fields'] as $hidden ) : ?>
										<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
										<?php endforeach; ?>
									<?php endif; ?>
									<input type="hidden" name="<?php echo wp_kses_post( $it['recommended_plugins_field'] ?? '' ); ?>" value="<?php echo wp_kses_post( $it['item_slug'] ?? '' ); ?>">
									<button type="submit" class="button button-primary"<?php echo wp_kses_post( ! empty( $it['recommended_plugins_disabled'] ) ? ' disabled' : '' ); ?>><?php echo wp_kses_post( $it['recommended_plugins_install_label'] ?? '' ); ?></button>
									<?php if ( ! empty( $it['recommended_plugins_disabled'] ) ) : ?>
									<span class="gachireai-section__note"><?php echo wp_kses_post( $it['free_disabled_note'] ?? '' ); ?></span>
									<?php endif; ?>
									<span class="gachireai-section__note"><?php echo wp_kses_post( $it['item_state_label'] ?? '' ); ?></span>
								</form>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			<?php if ( ! empty( $model['recommended_plugins_messages'] ) ) : ?>
			<div class="gachireai-section__messages">
				<?php foreach ( $model['recommended_plugins_messages'] as $msg ) : ?>
				<div class="notice inline notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>
	<?php if ( ! empty( $model['wp_settings_visible'] ) ) : ?>
	<section class="gachireai-section">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['wp_settings_title'] ?? '' ); ?></h2>
		</header>
		<div class="gachireai-section__main">
			<div class="gachireai-wp-settings__item">
				<strong class="gachireai-wp-settings__name"><?php echo wp_kses_post( $model['wp_settings_recommend_label'] ?? '' ); ?></strong>
				<div class="gachireai-wp-settings__body">
					<p class="gachireai-wp-settings__desc"><?php echo wp_kses_post( $model['wp_settings_description'] ?? '' ); ?></p>
					<form method="post" action="<?php echo wp_kses_post( $model['wp_settings_action_url'] ?? '' ); ?>" class="gachireai-wp-settings__form">
						<?php if ( ! empty( $model['wp_settings_hidden_fields'] ) ) : ?>
							<?php foreach ( $model['wp_settings_hidden_fields'] as $hidden ) : ?>
								<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
							<?php endforeach; ?>
						<?php endif; ?>
						<button type="submit" class="button button-primary"><?php echo wp_kses_post( $model['wp_settings_button_label'] ?? '' ); ?></button>
					</form>
			<?php if ( ! empty( $model['wp_settings_messages'] ) ) : ?>
			<div class="gachireai-section__messages">
				<?php foreach ( $model['wp_settings_messages'] as $msg ) : ?>
				<div class="notice inline notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<details class="gachireai-wp-settings__accordion">
				<summary class="gachireai-wp-settings__summary">
					<span class="gachireai-wp-settings__summary-closed"><?php echo wp_kses_post( $model['wp_settings_toggle_closed'] ?? '' ); ?></span>
					<span class="gachireai-wp-settings__summary-open"><?php echo wp_kses_post( $model['wp_settings_toggle_open'] ?? '' ); ?></span>
				</summary>
				<div class="gachireai-wp-settings__body">
					<?php if ( ! empty( $model['wp_settings_legend'] ) ) : ?>
					<span class="gachireai-wp-settings__legend">
						<?php foreach ( $model['wp_settings_legend'] as $legend ) : ?>
						<span class="gachireai-wp-settings__legend-item"><?php echo wp_kses_post( $legend['legend_text'] ?? '' ); ?></span>
						<?php endforeach; ?>
					</span>
					<?php endif; ?>
					<?php if ( ! empty( $model['wp_settings_groups'] ) ) : ?>
					<?php foreach ( $model['wp_settings_groups'] as $group ) : ?>
						<?php $wg = array_merge( $model, $group ); ?>
						<div class="gachireai-wp-settings__group">
							<h4 class="gachireai-wp-settings__group-title"><?php echo wp_kses_post( $wg['group_title'] ?? '' ); ?></h4>
							<?php if ( ! empty( $wg['items'] ) ) : ?>
							<ul class="gachireai-wp-settings__list">
								<?php foreach ( $wg['items'] as $item ) : ?>
								<li class="gachireai-wp-settings__entry"><?php echo wp_kses_post( $item['item_text'] ?? '' ); ?></li>
								<?php endforeach; ?>
							</ul>
							<?php endif; ?>
							<?php if ( ! empty( $wg['subgroups'] ) ) : ?>
							<?php foreach ( $wg['subgroups'] as $sub ) : ?>
								<?php $wsub = array_merge( $wg, $sub ); ?>
								<div class="gachireai-wp-settings__subgroup">
									<h5 class="gachireai-wp-settings__subtitle"><?php echo wp_kses_post( $wsub['sub_title'] ?? '' ); ?></h5>
									<?php if ( ! empty( $wsub['sub_items'] ) ) : ?>
									<ul class="gachireai-wp-settings__list">
										<?php foreach ( $wsub['sub_items'] as $sub_item ) : ?>
										<li class="gachireai-wp-settings__entry"><?php echo wp_kses_post( $sub_item['sub_item_text'] ?? '' ); ?></li>
										<?php endforeach; ?>
									</ul>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</details>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<?php if ( ! empty( $model['theme_visible'] ) ) : ?>
	<section class="gachireai-section">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['theme_title'] ?? '' ); ?></h2>
			<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['theme_description'] ?? '' ); ?></p>
		</header>
		<div class="gachireai-section__main">
			<div class="gachireai-wp-settings__item">
				<strong class="gachireai-wp-settings__name"><?php echo wp_kses_post( $model['theme_install_label'] ?? '' ); ?></strong>
				<div class="gachireai-wp-settings__body">
					<p class="gachireai-wp-settings__desc"><?php echo wp_kses_post( $model['theme_install_description'] ?? '' ); ?></p>
					<form method="post" action="<?php echo wp_kses_post( $model['theme_install_action_url'] ?? '' ); ?>" class="gachireai-wp-settings__form">
						<?php if ( ! empty( $model['theme_install_hidden_fields'] ) ) : ?>
							<?php foreach ( $model['theme_install_hidden_fields'] as $hidden ) : ?>
								<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
							<?php endforeach; ?>
						<?php endif; ?>
						<button type="submit" class="button button-primary"<?php echo wp_kses_post( ! empty( $model['theme_disabled'] ) ? ' disabled' : '' ); ?>><?php echo wp_kses_post( $model['theme_install_button_label'] ?? '' ); ?></button>
						<?php if ( ! empty( $model['theme_disabled'] ) ) : ?><span class="gachireai-section__note"><?php echo wp_kses_post( $model['free_disabled_note'] ?? '' ); ?></span><?php endif; ?>
					</form>
				</div>
			</div>
			<?php if ( ! empty( $model['theme_install_messages'] ) ) : ?>
			<div class="gachireai-section__messages">
				<?php foreach ( $model['theme_install_messages'] as $msg ) : ?>
				<div class="notice inline notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<div class="gachireai-wp-settings__item">
				<strong class="gachireai-wp-settings__name"><?php echo wp_kses_post( $model['theme_settings_label'] ?? '' ); ?></strong>
				<div class="gachireai-wp-settings__body">
					<p class="gachireai-wp-settings__desc"><?php echo wp_kses_post( $model['theme_settings_description'] ?? '' ); ?></p>
					<form method="post" action="<?php echo wp_kses_post( $model['theme_settings_action_url'] ?? '' ); ?>" class="gachireai-wp-settings__form">
						<?php if ( ! empty( $model['theme_settings_hidden_fields'] ) ) : ?>
							<?php foreach ( $model['theme_settings_hidden_fields'] as $hidden ) : ?>
								<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
							<?php endforeach; ?>
						<?php endif; ?>
						<button type="submit" class="button button-primary"<?php echo wp_kses_post( ! empty( $model['theme_disabled'] ) ? ' disabled' : '' ); ?>><?php echo wp_kses_post( $model['theme_settings_button_label'] ?? '' ); ?></button>
						<?php if ( ! empty( $model['theme_disabled'] ) ) : ?><span class="gachireai-section__note"><?php echo wp_kses_post( $model['free_disabled_note'] ?? '' ); ?></span><?php endif; ?>
					</form>
			<?php if ( ! empty( $model['theme_settings_messages'] ) ) : ?>
			<div class="gachireai-section__messages">
				<?php foreach ( $model['theme_settings_messages'] as $msg ) : ?>
				<div class="notice inline notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<details class="gachireai-wp-settings__accordion">
				<summary class="gachireai-wp-settings__summary">
					<span class="gachireai-wp-settings__summary-closed"><?php echo wp_kses_post( $model['theme_toggle_closed'] ?? '' ); ?></span>
					<span class="gachireai-wp-settings__summary-open"><?php echo wp_kses_post( $model['theme_toggle_open'] ?? '' ); ?></span>
				</summary>
				<div class="gachireai-wp-settings__body">
					<?php if ( ! empty( $model['theme_settings_legend'] ) ) : ?>
					<span class="gachireai-wp-settings__legend">
						<?php foreach ( $model['theme_settings_legend'] as $legend ) : ?>
						<span class="gachireai-wp-settings__legend-item"><?php echo wp_kses_post( $legend['legend_text'] ?? '' ); ?></span>
						<?php endforeach; ?>
					</span>
					<?php endif; ?>
					<?php if ( ! empty( $model['theme_settings_groups'] ) ) : ?>
					<?php foreach ( $model['theme_settings_groups'] as $group ) : ?>
						<?php $tg = array_merge( $model, $group ); ?>
						<div class="gachireai-wp-settings__group">
							<h4 class="gachireai-wp-settings__group-title"><?php echo wp_kses_post( $tg['group_title'] ?? '' ); ?></h4>
							<?php if ( ! empty( $tg['items'] ) ) : ?>
							<ul class="gachireai-wp-settings__list">
								<?php foreach ( $tg['items'] as $item ) : ?>
								<li class="gachireai-wp-settings__entry"><?php echo wp_kses_post( $item['item_text'] ?? '' ); ?></li>
								<?php endforeach; ?>
							</ul>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</details>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<section class="gachireai-section">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['backup_title'] ?? '' ); ?></h2>
			<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['backup_description'] ?? '' ); ?></p>
		</header>
		<div class="gachireai-section__main">
			<form method="post" action="<?php echo wp_kses_post( $model['backup_action_url'] ?? '' ); ?>">
				<?php if ( ! empty( $model['backup_hidden_fields'] ) ) : ?>
					<?php foreach ( $model['backup_hidden_fields'] as $hidden ) : ?>
					<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
					<?php endforeach; ?>
				<?php endif; ?>
				<?php if ( ! empty( $model['backup_sites'] ) ) : ?>
				<fieldset class="gachireai-maintenance__sites">
					<legend><?php echo wp_kses_post( $model['backup_sites_label'] ?? '' ); ?></legend>
					<?php if ( ! empty( $model['backup_common_visible'] ) ) : ?>
					<label><input type="checkbox" name="<?php echo wp_kses_post( $model['backup_common_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $model['backup_common_checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $model['backup_common_label'] ?? '' ); ?></label>
					<?php endif; ?>
					<?php foreach ( $model['backup_sites'] as $site ) : ?>
						<?php $bs = array_merge( $model, $site ); ?>
						<label><input type="checkbox" name="<?php echo wp_kses_post( $bs['backup_site_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $bs['value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $bs['checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $bs['label'] ?? '' ); ?></label>
					<?php endforeach; ?>
					<p class="gachireai-maintenance__toggle">
						<button type="button" class="button" data-gachireai-site-toggle="check"><?php echo wp_kses_post( $model['backup_check_all_label'] ?? '' ); ?></button>
						<button type="button" class="button" data-gachireai-site-toggle="uncheck"><?php echo wp_kses_post( $model['backup_uncheck_all_label'] ?? '' ); ?></button>
					</p>
				</fieldset>
				<?php endif; ?>
				<p class="description"><?php echo wp_kses_post( $model['backup_note'] ?? '' ); ?></p>
				<p class="gachireai-section__actions">
					<button type="submit" class="button button-primary"><?php echo wp_kses_post( $model['backup_button_label'] ?? '' ); ?></button>
				</p>
			</form>
		</div>
	</section>
	<section class="gachireai-section" id="gachireai-section-restore">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['restore_title'] ?? '' ); ?></h2>
			<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['restore_description'] ?? '' ); ?></p>
		</header>
		<div class="gachireai-section__main">
			<form method="post" action="<?php echo wp_kses_post( $model['restore_action_url'] ?? '' ); ?>" enctype="multipart/form-data">
				<?php if ( ! empty( $model['restore_hidden_fields'] ) ) : ?>
					<?php foreach ( $model['restore_hidden_fields'] as $hidden ) : ?>
					<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
					<?php endforeach; ?>
				<?php endif; ?>
				<p>
					<input type="file" name="<?php echo wp_kses_post( $model['restore_file_field'] ?? '' ); ?>" accept="application/json,.json">
				</p>
				<p class="gachireai-section__actions">
					<button type="submit" class="button button-primary"><?php echo wp_kses_post( $model['restore_upload_label'] ?? '' ); ?></button>
				</p>
			</form>
			<?php if ( ! empty( $model['restore_messages'] ) ) : ?>
			<div class="gachireai-section__messages">
				<?php foreach ( $model['restore_messages'] as $msg ) : ?>
				<div class="notice inline notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<?php if ( ! empty( $model['has_mapping'] ) ) : ?>
			<hr class="gachireai-maintenance__divider">
			<form method="post" action="<?php echo wp_kses_post( $model['mapping_action_url'] ?? '' ); ?>">
				<?php if ( ! empty( $model['mapping_hidden_fields'] ) ) : ?>
					<?php foreach ( $model['mapping_hidden_fields'] as $hidden ) : ?>
					<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
					<?php endforeach; ?>
				<?php endif; ?>
				<table class="form-table gachireai-maintenance__map" role="presentation">
					<thead>
						<tr>
							<th scope="col"><?php echo wp_kses_post( $model['mapping_dest_label'] ?? '' ); ?></th>
							<th scope="col"><?php echo wp_kses_post( $model['mapping_source_label'] ?? '' ); ?></th>
						</tr>
					</thead>
					<?php if ( ! empty( $model['mapping_destinations'] ) ) : ?>
					<tbody>
						<?php foreach ( $model['mapping_destinations'] as $dest ) : ?>
							<?php $md = array_merge( $model, $dest ); ?>
							<tr>
								<th scope="row"><?php echo wp_kses_post( $md['dest_label'] ?? '' ); ?></th>
								<td>
									<?php if ( ! empty( $md['options'] ) ) : ?>
									<select name="<?php echo wp_kses_post( $md['field_name'] ?? '' ); ?>">
										<?php foreach ( $md['options'] as $option ) : ?>
										<option value="<?php echo wp_kses_post( $option['value'] ?? '' ); ?>"<?php echo wp_kses_post( ! empty( $option['selected'] ) ? ' selected' : '' ); ?>><?php echo wp_kses_post( $option['label'] ?? '' ); ?></option>
										<?php endforeach; ?>
									</select>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
					<?php endif; ?>
				</table>
				<p class="gachireai-maintenance__overwrite">
					<label><input type="radio" name="<?php echo wp_kses_post( $model['overwrite_name'] ?? '' ); ?>" value="0"<?php echo wp_kses_post( ! empty( $model['overwrite_no_checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $model['overwrite_no_label'] ?? '' ); ?></label>
					<label><input type="radio" name="<?php echo wp_kses_post( $model['overwrite_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $model['overwrite_yes_checked'] ) ? ' checked' : '' ); ?>> <?php echo wp_kses_post( $model['overwrite_yes_label'] ?? '' ); ?></label>
				</p>
				<p class="description"><?php echo wp_kses_post( $model['overwrite_note'] ?? '' ); ?></p>
				<p class="description"><?php echo wp_kses_post( $model['mapping_note'] ?? '' ); ?></p>
				<p class="gachireai-section__actions">
					<button type="submit" class="button button-primary"><?php echo wp_kses_post( $model['mapping_button_label'] ?? '' ); ?></button>
				</p>
			</form>
			<?php endif; ?>
		</div>
	</section>
	<section class="gachireai-section">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['reset_title'] ?? '' ); ?></h2>
			<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['reset_description'] ?? '' ); ?></p>
		</header>
		<div class="gachireai-section__main">
			<form method="post" action="<?php echo wp_kses_post( $model['reset_action_url'] ?? '' ); ?>">
				<?php if ( ! empty( $model['reset_hidden_fields'] ) ) : ?>
					<?php foreach ( $model['reset_hidden_fields'] as $hidden ) : ?>
					<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
					<?php endforeach; ?>
				<?php endif; ?>
				<p class="gachireai-section__actions">
					<button type="button" class="button button-primary" data-gachireai-reset-open><?php echo wp_kses_post( $model['reset_button_label'] ?? '' ); ?></button>
				</p>
				<?php if ( ! empty( $model['reset_messages'] ) ) : ?>
				<div class="gachireai-section__messages">
					<?php foreach ( $model['reset_messages'] as $msg ) : ?>
					<div class="notice inline notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
				<div class="gachireai-modal gachireai-modal--reset" data-gachireai-reset-dialog hidden>
					<div class="gachireai-modal__panel" role="dialog" aria-modal="true" aria-labelledby="gachireai-reset-title">
						<h3 class="gachireai-modal__title" id="gachireai-reset-title"><?php echo wp_kses_post( $model['reset_confirm_title'] ?? '' ); ?></h3>
						<p class="gachireai-modal__desc"><?php echo wp_kses_post( $model['reset_confirm_description'] ?? '' ); ?></p>
						<p class="gachireai-maintenance__risk">
							<label><input type="checkbox" name="<?php echo wp_kses_post( $model['reset_confirm_name'] ?? '' ); ?>" value="1" data-gachireai-reset-agree> <?php echo wp_kses_post( $model['reset_confirm_label'] ?? '' ); ?></label>
						</p>
						<p class="gachireai-modal__actions">
							<button type="submit" class="button button-primary" data-gachireai-reset-submit disabled="disabled"><?php echo wp_kses_post( $model['reset_confirm_button'] ?? '' ); ?></button>
							<button type="button" class="button" data-gachireai-reset-cancel><?php echo wp_kses_post( $model['reset_cancel_label'] ?? '' ); ?></button>
						</p>
					</div>
				</div>
			</form>
		</div>
	</section>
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
				<p class="description"><?php echo wp_kses_post( $model['network_subdir_note'] ); ?><br><?php echo wp_kses_post( $model['network_subdir_note_second'] ?? '' ); ?></p>
				<?php endif; ?>
				<?php endif; ?>
				<p class="gachireai-section__actions">
					<button type="button" class="button button-primary" data-gachireai-network-open><?php echo wp_kses_post( $model['network_button_label'] ?? '' ); ?></button>
				</p>
				<div class="gachireai-modal gachireai-modal--reset" data-gachireai-network-dialog hidden>
					<div class="gachireai-modal__panel" role="dialog" aria-modal="true" aria-labelledby="gachireai-network-title">
						<h3 class="gachireai-modal__title" id="gachireai-network-title"><?php echo wp_kses_post( $model['network_confirm_title'] ?? '' ); ?></h3>
						<p class="gachireai-modal__desc"><?php echo wp_kses_post( $model['network_confirm_description'] ?? '' ); ?></p>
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
</div>
