<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php if ( ! empty( $model['license_visible'] ) ) : ?>
	<section class="gachireai-section" id="gachireai-section-license-matrix">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['license_matrix_title'] ?? '' ); ?></h2>
			<p class="gachireai-section__desc"><?php echo wp_kses_post( $model['license_matrix_intro'] ?? '' ); ?></p>
		</header>
		<div class="gachireai-section__main">
			<div class="gachireai-block">
				<div class="gachireai-block__main">
					<table class="widefat gachireai-license-matrix">
						<thead>
							<tr>
								<th scope="col">機能</th>
								<th scope="col" class="gachireai-license-matrix__free">FREE</th>
								<th scope="col" class="gachireai-license-matrix__basic">BASIC</th>
								<th scope="col" class="gachireai-license-matrix__pro"><span class="gachireai-license-matrix__badge">おすすめ</span>PRO</th>
							</tr>
						</thead>
						<tbody>
							<?php if ( ! empty( $model['license_matrix'] ) ) : ?>
								<?php foreach ( $model['license_matrix'] as $row ) : ?>
									<tr>
										<th scope="row"><?php echo wp_kses_post( $row['feature'] ?? '' ); ?></th>
										<td class="gachireai-license-matrix__cell gachireai-license-matrix__cell--<?php echo wp_kses_post( $row['free_level'] ?? '' ); ?> gachireai-license-matrix__free"><?php echo wp_kses_post( $row['free'] ?? '' ); ?></td>
										<td class="gachireai-license-matrix__cell gachireai-license-matrix__cell--<?php echo wp_kses_post( $row['basic_level'] ?? '' ); ?> gachireai-license-matrix__basic"><?php echo wp_kses_post( $row['basic'] ?? '' ); ?></td>
										<td class="gachireai-license-matrix__cell gachireai-license-matrix__cell--<?php echo wp_kses_post( $row['pro_level'] ?? '' ); ?> gachireai-license-matrix__pro"><?php echo wp_kses_post( $row['pro'] ?? '' ); ?></td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
					<?php if ( ! empty( $model['license_matrix_legend'] ) ) : ?>
						<p class="gachireai-license-matrix__legend">
							<?php foreach ( $model['license_matrix_legend'] as $legend ) : ?>
								<span class="gachireai-license-matrix__legend-item"><span class="gachireai-license-matrix__mark gachireai-license-matrix__mark--<?php echo wp_kses_post( $legend['level'] ?? '' ); ?>"></span><?php echo wp_kses_post( $legend['label'] ?? '' ); ?></span>
							<?php endforeach; ?>
						</p>
					<?php endif; ?>
					<?php if ( ! empty( $model['license_matrix_note'] ) ) : ?>
						<p class="gachireai-license-matrix__note"><?php echo wp_kses_post( $model['license_matrix_note'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $model['license_plan_offer'] ) ) : ?>
						<?php foreach ( $model['license_plan_offer'] as $offer ) : ?>
							<?php echo gachireai_render( 'admin/partials/plan-banner', $offer ); ?>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>
