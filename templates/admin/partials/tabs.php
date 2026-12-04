<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><nav class="nav-tab-wrapper gachireai-tabs">
	<?php if ( ! empty( $model['tabs'] ) ) : ?>
		<?php foreach ( $model['tabs'] as $tab ) : ?>
			<a class="nav-tab<?php echo wp_kses_post( ! empty( $tab['tab_active'] ) ? ' nav-tab-active' : '' ); ?>" href="<?php echo wp_kses_post( $tab['tab_url'] ?? '' ); ?>"><?php echo wp_kses_post( $tab['tab_label'] ?? '' ); ?></a>
		<?php endforeach; ?>
	<?php endif; ?>
</nav>
