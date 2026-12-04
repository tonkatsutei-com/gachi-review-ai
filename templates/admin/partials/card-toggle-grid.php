<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php if ( ! empty( $model['card_grid'] ) ) : ?>
	<table class="gachireai-cardgrid">
		<?php foreach ( $model['card_grid'] as $row ) : ?>
			<tr>
				<?php if ( ! empty( $row['is_first'] ) ) : ?>
					<th class="gachireai-cardgrid__heading" rowspan="<?php echo wp_kses_post( $row['rowspan'] ?? '' ); ?>"><h3 class="gachireai-cardgrid__title"><?php echo wp_kses_post( $row['heading'] ?? '' ); ?></h3></th>
				<?php endif; ?>
				<th class="gachireai-cardgrid__label"><?php echo wp_kses_post( $row['label'] ?? '' ); ?></th>
				<td class="gachireai-cardgrid__control">
					<?php if ( ! empty( $row['is_color'] ) ) : ?>
						<?php echo gachireai_render( 'admin/partials/color', $row ); ?>
					<?php endif; ?>
					<?php if ( ! empty( $row['checks'] ) ) : ?>
						<?php foreach ( $row['checks'] as $check ) : ?>
							<label class="gachireai-cardgrid__check<?php echo wp_kses_post( ! empty( $check['check_disabled'] ) ? ' gachireai-cardgrid__check--disabled' : '' ); ?>">
								<input type="checkbox" name="<?php echo wp_kses_post( $check['check_name'] ?? '' ); ?>" value="1"<?php echo wp_kses_post( ! empty( $check['check_checked'] ) ? ' checked' : '' ); ?><?php echo wp_kses_post( ! empty( $check['check_disabled'] ) ? ' disabled' : '' ); ?>>
								<span><?php echo wp_kses_post( $check['check_label'] ?? '' ); ?></span>
							</label>
						<?php endforeach; ?>
					<?php endif; ?>
					<?php if ( ! empty( $row['note'] ) ) : ?>
						<p class="description"><?php echo wp_kses_post( $row['note'] ); ?></p>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
<?php endif; ?>
