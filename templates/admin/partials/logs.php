<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><section class="gachireai-section" id="gachireai-logs">
	<header class="gachireai-section__header">
		<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['logs_title'] ?? '' ); ?></h2>
	</header>
	<div class="gachireai-section__main">
		<div class="gachireai-block">
			<div class="gachireai-block__main">
				<?php if ( ! empty( $model['logs'] ) ) : ?>
					<ul class="gachireai-logs">
						<?php foreach ( $model['logs'] as $log ) : ?>
							<li class="<?php echo wp_kses_post( $log['log_item_class'] ?? '' ); ?>">
								<span class="gachireai-log__time"><?php echo wp_kses_post( $log['log_time'] ?? '' ); ?></span>
								<span class="<?php echo wp_kses_post( $log['log_badge_class'] ?? '' ); ?>"><?php echo wp_kses_post( $log['log_level_label'] ?? '' ); ?></span>
								<span class="gachireai-log__type"><?php echo wp_kses_post( $log['log_type_label'] ?? '' ); ?></span>
								<span class="gachireai-log__text"><?php echo wp_kses_post( $log['log_text'] ?? '' ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php if ( ! empty( $model['logs_pagination'] ) ) : ?>
						<nav class="gachireai-logs-pager" aria-label="実行ログのページ送り">
							<span class="gachireai-logs-pager__summary"><?php echo wp_kses_post( $model['logs_pager_summary'] ?? '' ); ?></span>
							<span class="gachireai-logs-pager__links">
								<?php if ( ! empty( $model['logs_pager_prev_url'] ) ) : ?>
									<a class="gachireai-logs-pager__page gachireai-logs-pager__prev" href="<?php echo wp_kses_post( $model['logs_pager_prev_url'] ); ?>">← 前へ</a>
								<?php else : ?>
									<span class="gachireai-logs-pager__page gachireai-logs-pager__prev is-disabled">← 前へ</span>
								<?php endif; ?>
								<?php if ( ! empty( $model['logs_pages'] ) ) : ?>
									<?php foreach ( $model['logs_pages'] as $page ) : ?>
										<?php if ( ! empty( $page['page_current'] ) ) : ?>
											<span class="gachireai-logs-pager__page is-current" aria-current="page"><?php echo wp_kses_post( $page['page_label'] ?? '' ); ?></span>
										<?php elseif ( ! empty( $page['page_url'] ) ) : ?>
											<a class="gachireai-logs-pager__page" href="<?php echo wp_kses_post( $page['page_url'] ); ?>"><?php echo wp_kses_post( $page['page_label'] ?? '' ); ?></a>
										<?php else : ?>
											<span class="gachireai-logs-pager__gap"><?php echo wp_kses_post( $page['page_label'] ?? '' ); ?></span>
										<?php endif; ?>
									<?php endforeach; ?>
								<?php endif; ?>
								<?php if ( ! empty( $model['logs_pager_next_url'] ) ) : ?>
									<a class="gachireai-logs-pager__page gachireai-logs-pager__next" href="<?php echo wp_kses_post( $model['logs_pager_next_url'] ); ?>">次へ →</a>
								<?php else : ?>
									<span class="gachireai-logs-pager__page gachireai-logs-pager__next is-disabled">次へ →</span>
								<?php endif; ?>
							</span>
						</nav>
					<?php endif; ?>
				<?php else : ?>
					<p class="description"><?php echo wp_kses_post( $model['logs_empty'] ?? '' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
