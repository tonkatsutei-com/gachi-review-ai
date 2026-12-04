<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><a class="gachireai-plan-banner gachireai-plan-banner--<?php echo wp_kses_post( $model['tone'] ?? '' ); ?>" href="<?php echo wp_kses_post( $model['url'] ?? '' ); ?>" target="_blank" rel="noopener">
	<img class="gachireai-plan-banner__logo" src="<?php echo wp_kses_post( $model['image'] ?? '' ); ?>" alt="" width="56" height="56" decoding="async">
	<span class="gachireai-plan-banner__body">
		<span class="gachireai-plan-banner__headline"><?php echo wp_kses_post( $model['headline'] ?? '' ); ?></span>
		<span class="gachireai-plan-banner__message"><?php echo wp_kses_post( $model['message'] ?? '' ); ?></span>
	</span>
	<span class="gachireai-plan-banner__action"><?php echo wp_kses_post( $model['label'] ?? '' ); ?></span>
</a>
