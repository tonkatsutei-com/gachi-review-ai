<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php  ?>
<span class="gachireai-dialogue-persona gachireai-dialogue-persona--<?php echo wp_kses_post( $model['persona_speaker'] ?? '' ); ?>"><?php if ( ! empty( $model['persona_has_image'] ) ) : ?><img class="gachireai-dialogue-persona__avatar" src="<?php echo wp_kses_post( $model['persona_image_url'] ?? '' ); ?>" alt="" loading="lazy"><?php endif; ?><span class="gachireai-dialogue-persona__name"><?php echo wp_kses_post( $model['persona_name'] ?? '' ); ?></span></span>
