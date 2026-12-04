<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php if ( ! empty( $model['eyecatch_has_image'] ) ) : ?>
	<p class="gachireai-image__preview"><img src="<?php echo wp_kses_post( $model['eyecatch_image_url'] ?? '' ); ?>" alt=""></p>
<?php else : ?>
	<p class="description">未設定</p>
<?php endif; ?>
<form method="post" action="<?php echo wp_kses_post( $model['eyecatch_action_url'] ?? '' ); ?>">
	<?php if ( ! empty( $model['eyecatch_hidden_fields'] ) ) : ?>
		<?php foreach ( $model['eyecatch_hidden_fields'] as $hidden ) : ?>
			<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
		<?php endforeach; ?>
	<?php endif; ?>
	<p><button type="submit" class="button button-primary"<?php echo wp_kses_post( ! empty( $model['eyecatch_disabled'] ) ? ' disabled' : '' ); ?>><?php echo wp_kses_post( $model['eyecatch_button_label'] ?? '' ); ?></button></p>
</form>
<p class="description"><?php echo wp_kses_post( $model['eyecatch_note'] ?? '' ); ?></p>
<?php if ( ! empty( $model['eyecatch_disabled'] ) ) : ?>
	<p class="description"><a href="<?php echo wp_kses_post( $model['eyecatch_settings_url'] ?? '' ); ?>">AI設定を開く</a></p>
<?php endif; ?>
<?php if ( ! empty( $model['eyecatch_messages'] ) ) : ?>
	<?php foreach ( $model['eyecatch_messages'] as $msg ) : ?>
		<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
	<?php endforeach; ?>
<?php endif; ?>
