<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="notice notice-<?php echo wp_kses_post( $model['plan_notice_type'] ?? '' ); ?> gachireai-plan-notice">
	<p class="gachireai-plan-notice__body"><?php echo wp_kses_post( $model['plan_message'] ?? '' ); ?> <a class="gachireai-plan-notice__link button button-primary" href="<?php echo wp_kses_post( $model['plan_url'] ?? '' ); ?>" target="_blank" rel="noopener"><?php echo wp_kses_post( $model['plan_link_label'] ?? '' ); ?></a></p>
	<a class="gachireai-plan-notice__dismiss" href="#" role="button"><?php echo wp_kses_post( $model['plan_dismiss_label'] ?? '' ); ?></a>
</div>
