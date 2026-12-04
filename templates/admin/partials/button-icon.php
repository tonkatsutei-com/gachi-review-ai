<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php if ( ! empty( $model['button_icon'] ) ) : ?><span class="gachireai-icon gachireai-icon--<?php echo wp_kses_post( $model['button_icon'] ); ?>"></span><?php elseif ( ! empty( $model['button_icon_url'] ) ) : ?><img class="gachireai-icon-img" src="<?php echo wp_kses_post( $model['button_icon_url'] ); ?>" alt=""><?php endif; ?>
