<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="wrap gachireai-admin">
	<?php echo gachireai_render( 'admin/partials/page-head', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/tabs', $model ); ?>
	<noscript>
		<?php if ( ! empty( $model['js_notice'] ) ) : ?>
			<?php foreach ( $model['js_notice'] as $notice ) : ?>
				<?php echo gachireai_render( 'admin/partials/notice', $notice ); ?>
			<?php endforeach; ?>
		<?php endif; ?>
	</noscript>
	<?php echo gachireai_render( 'admin/partials/license', $model ); ?>
	<section class="gachireai-section">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['progress_title'] ?? '' ); ?></h2>
			<?php if ( ! empty( $model['progress_intro'] ) ) : ?>
				<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['progress_intro'] ); ?></p>
			<?php endif; ?>
		</header>
		<div class="gachireai-section__main">
			<div class="gachireai-block">
				<div class="gachireai-block__main">
					<?php if ( ! empty( $model['progress_tabs'] ) ) : ?>
						<?php foreach ( $model['progress_tabs'] as $tab ) : ?>
							<details class="gachireai-progress-group"<?php echo wp_kses_post( ! empty( $tab['progress_tab_open'] ) ? ' open' : '' ); ?>>
								<summary class="gachireai-progress-tab"><span class="gachireai-progress-tab__label"><?php echo wp_kses_post( $tab['progress_tab_label'] ?? '' ); ?></span><span class="gachireai-progress-tab__state"><?php if ( ! empty( $tab['progress_tab_complete'] ) ) : ?><span class="dashicons dashicons-yes-alt" aria-label="完了"></span><?php elseif ( ! empty( $tab['progress_tab_incomplete'] ) ) : ?><span class="dashicons dashicons-no" aria-label="未完"></span><?php endif; ?></span></summary>
								<table class="widefat striped gachireai-progress-table">
									<thead>
										<tr>
											<th scope="col"><?php echo wp_kses_post( $model['progress_item'] ?? '' ); ?></th>
											<th scope="col"><?php echo wp_kses_post( $model['progress_required'] ?? '' ); ?></th>
											<th scope="col"><?php echo wp_kses_post( $model['progress_saved'] ?? '' ); ?></th>
											<th scope="col"><?php echo wp_kses_post( $model['progress_note'] ?? '' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php if ( ! empty( $tab['progress_sections'] ) ) : ?>
											<?php foreach ( $tab['progress_sections'] as $row ) : ?>
												<tr>
													<td class="gachireai-progress-name"><a href="<?php echo wp_kses_post( $row['section_url'] ?? '' ); ?>"><?php echo wp_kses_post( $row['section_label'] ?? '' ); ?></a></td>
													<td class="gachireai-progress-mark"><?php if ( ! empty( $row['section_marker'] ) ) : ?><span class="dashicons dashicons-marker" aria-label="必須"></span><?php elseif ( ! empty( $row['section_footnote'] ) ) : ?><span class="gachireai-progress-footnote"><?php echo wp_kses_post( $row['section_footnote'] ); ?></span><?php endif; ?></td>
													<td class="gachireai-progress-mark"><?php if ( ! empty( $row['section_saved'] ) ) : ?><span class="dashicons dashicons-yes-alt" aria-label="保存済み"></span><?php endif; ?><?php if ( ! empty( $row['section_warning'] ) ) : ?><span class="dashicons dashicons-warning" aria-label="未保存"></span><?php endif; ?></td>
													<?php if ( ! empty( $row['section_note_cell'] ) ) : ?>
														<td class="gachireai-progress-note"<?php echo wp_kses_post( ! empty( $row['section_rowspan'] ) ? ' rowspan="' . $row['section_span'] . '"' : '' ); ?>><?php if ( ! empty( $row['section_note_mark'] ) ) : ?><span class="gachireai-progress-footnote"><?php echo wp_kses_post( $row['section_note_mark'] ); ?></span><?php endif; ?><?php echo wp_kses_post( $row['section_note'] ?? '' ); ?></td>
													<?php endif; ?>
												</tr>
											<?php endforeach; ?>
										<?php endif; ?>
									</tbody>
								</table>
							</details>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php echo gachireai_render( 'admin/partials/logs', $model ); ?>
	<?php echo gachireai_render( 'admin/partials/license-matrix', $model ); ?>
</div>
