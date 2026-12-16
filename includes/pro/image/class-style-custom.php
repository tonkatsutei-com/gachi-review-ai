<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Image;
use Tonkatsutei\Gachi_Review_AI\Admin\Form;
use Tonkatsutei\Gachi_Review_AI\Admin\Site_Setup;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Catalog;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Pro\Admin\Style_Ajax;
use Tonkatsutei\Gachi_Review_AI\Pro\Llm\Style_Proposer;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Style_Custom {
	private const STYLE_EN_PREVIEW_TRANSIENT_PREFIX = 'gachireai_style_en_preview_';
	public static function eyecatch_definitions( array $definitions, bool $master = false ): array {
		if ( ! Status::capabilities()->can_generate_image() ) {
			return $definitions;
		}
		$out = array();
		foreach ( $definitions as $key => $definition ) {
			$out[ $key ] = $definition;
			if ( 'text_side' === $key ) {
				$out['prompt_llm'] = array(
					'label'          => __( 'プロンプトの英語化', GACHIREAI_TEXT_DOMAIN ),
					'type'           => 'checkbox',
					'options'        => array( '1' => __( '既存の LLM で画像プロンプトを英語化する', GACHIREAI_TEXT_DOMAIN ) ),
					'field_disabled' => ! $master,
					'disabled_by'    => 'eyecatch',
					'description'    => __( 'AIに作画内容を正確に伝えるために指示内容を英語で作ります（AI 生成のときだけ使います）。', GACHIREAI_TEXT_DOMAIN ),
				);
			}
		}
		return $out;
	}
	public static function style_family_options( array $options ): array {
		$options[ Image_Catalog::STYLE_CUSTOM ] = Status::capabilities()->custom_style_label();
		return $options;
	}
	public static function style_family_disabled( array $disabled ): array {
		if ( ! Status::capabilities()->is_pro() ) {
			$disabled[] = Image_Catalog::STYLE_CUSTOM;
		}
		return $disabled;
	}
	public static function style_description( string $description ): string {
		$note = Status::capabilities()->custom_style_promo_note();
		return '' !== $note ? $description . ' ' . $note : $description;
	}
	public static function picker_family_options( array $options, string $family = '' ): array {
		$options[] = array(
			'value'    => esc_attr( Image_Catalog::STYLE_CUSTOM ),
			'label'    => esc_html( Status::capabilities()->custom_style_label() ),
			'selected' => Image_Catalog::STYLE_CUSTOM === $family,
			'disabled' => ! Status::capabilities()->is_pro(),
		);
		return $options;
	}
	public static function picker_description( string $description ): string {
		return self::style_description( $description );
	}
	public static function site_image_definitions( array $definitions ): array {
		$definitions['style_text'] = self::text_definition();
		return $definitions;
	}
	public static function style_models( array $models, array $overrides = array(), array $image = array() ): array {
		$text = isset( $overrides['style_text'] ) && is_scalar( $overrides['style_text'] )
			? (string) $overrides['style_text']
			: (string) ( $image['style_text'] ?? '' );
		$form        = new Form( array( 'style_text' => self::text_definition() ) );
		$text_fields = $form->build_list(
			array( 'style_text' => $text ),
			array( 'style_text' ),
			Site_Setup::IMAGE_KEY,
			array( 'style_text' => array( 'field_header_buttons' => array( self::propose_button() ) ) )
		);
		foreach ( array_keys( $text_fields ) as $index ) {
			$text_fields[ $index ]['el_is_field'] = true;
		}
		return array_merge( $models, $text_fields );
	}
	public static function style_resolver( $resolver, array $current = array(), array $clean = array() ): callable {
		$default = is_callable( $resolver ) ? $resolver : static fn(): array => $current;
		$family = (string) ( $clean['style_family'] ?? '' );
		if ( Image_Catalog::STYLE_CUSTOM !== $family || ! Status::capabilities()->is_pro() ) {
			return $default;
		}
		return static fn(): array => self::resolve_custom_style( $current, $clean );
	}
	private static function resolve_custom_style( array $current, array $clean ): array {
		$text = (string) ( $clean['style_text'] ?? '' );
		$previous_en  = (string) ( $current['style_text_en'] ?? '' );
		$previous_src = (string) ( $current['style_text_src'] ?? '' );
		$reuse = ( '' !== trim( $previous_en ) && $text === $previous_src );
		$current['style']         = Image_Catalog::STYLE_CUSTOM;
		$current['style_text']    = $text;
		$current['style_text_en'] = self::translate_style_text(
			$text,
			$reuse ? $previous_en : '',
			$reuse ? $text : ''
		);
		$has_japanese = 1 === preg_match( '/[\x{3040}-\x{30FF}\x{4E00}-\x{9FFF}\x{FF00}-\x{FFEF}]/u', $text );
		$current['style_text_src'] = ( ! $has_japanese || $current['style_text_en'] !== $text ) ? $text : '';
		return $current;
	}
	private static function translate_style_text( string $text, string $current_en, string $current_text ): string {
		$text = trim( $text );
		if ( '' === $text ) {
			return '';
		}
		if ( $text === $current_text && '' !== trim( $current_en ) ) {
			return $current_en;
		}
		if ( 1 !== preg_match( '/[\x{3040}-\x{30FF}\x{4E00}-\x{9FFF}\x{FF00}-\x{FFEF}]/u', $text ) ) {
			return $text;
		}
		$cache_key = self::STYLE_EN_PREVIEW_TRANSIENT_PREFIX . get_current_user_id() . '_' . get_current_blog_id();
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) && (string) ( $cached['src'] ?? '' ) === $text && '' !== trim( (string) ( $cached['en'] ?? '' ) ) ) {
			return (string) $cached['en'];
		}
		try {
			$en = ( new Style_Proposer() )->to_english( $text );
		} catch ( \Throwable $e ) {
			return $text;
		}
		if ( '' !== $en && $en !== $text ) {
			set_transient( $cache_key, array( 'src' => $text, 'en' => $en ), HOUR_IN_SECONDS );
		}
		return $en;
	}
	public static function text_definition(): array {
		return array(
			'label'          => __( '画風の自由記述', GACHIREAI_TEXT_DOMAIN ),
			'type'           => 'textarea',
			'rows'           => 3,
			'row_depends'    => array(
				'on'     => 'style_family',
				'values' => array( Image_Catalog::STYLE_CUSTOM ),
			),
			'field_disabled' => ! Status::capabilities()->is_pro(),
			'description'    => __( "「自由設定」を選んだときに、画風を日本語で記述します（例: やわらかい水彩タッチ、油彩の厚塗り、印象派風、明るい色合い）。\n保存時に英語へ変換して画像生成に使います。文章生成AIの設定が必要です。\nAIに指示できるのは画風（タッチ・技法・画材）だけで、小物・モチーフ・被写体などは無視されます。特定の作品名・キャラクター名は避け、技法・タッチの言葉で記述してください。", GACHIREAI_TEXT_DOMAIN ),
		);
	}
	private static function propose_button(): array {
		$available = ( new Style_Proposer() )->is_available();
		$is_pro    = Status::capabilities()->is_pro();
		$disabled  = ! $available || ! $is_pro;
		if ( ! $is_pro ) {
			$title = Status::capabilities()->custom_style_unavailable_message();
		} elseif ( ! $available ) {
			$title = Style_Proposer::unavailable_message();
		} else {
			$title = __( "画風（タッチ・技法・画材）の指定文を、毎回異なる系統から提案します。\n入力欄へ入るだけで、保存するまでデータベースに反映されません。", GACHIREAI_TEXT_DOMAIN );
		}
		return array(
			'btn_name'     => esc_attr( Style_Ajax::FIELD ),
			'btn_value'    => '1',
			'btn_label'    => esc_html__( 'AI提案', GACHIREAI_TEXT_DOMAIN ),
			'btn_disabled' => $disabled,
			'btn_title'    => esc_attr( $title ),
			'btn_action'   => esc_attr( Style_Ajax::ACTION ),
			'button_icon'  => 'robot',
		);
	}
}
