<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Image;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Llm\Manager as Llm_Manager;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Profile;
final class Prompt_Builder {
	private const NEGATIVE = 'No text, no letters, no numbers, no logos, no brand marks, no watermarks, no price tags, no discount badges, no banners, no call-to-action buttons, no product packshots, no e-commerce white background, no identifiable faces.';
	private Settings $settings;
	private Site_Profile $profile;
	public function __construct( Settings $settings, ?Site_Profile $profile = null ) {
		$this->settings = $settings;
		$this->profile  = $profile ?? new Site_Profile();
	}
	public function favicon_prompt(): string {
		$image    = $this->settings->image();
		$context  = $this->site_context();
		$style_en = $this->effective_style_prompt( $image );
		$fallback = 'A favicon (app icon) for a Japanese product review website, a single bold centered emblem, high contrast, readable at small size, solid background, no text, no letters, no numbers, no logos, no watermarks. Rendered in this art style: ' . $style_en;
		$prompt = '1' === $image['prompt_llm']
			? $this->ask_llm(
				'You are an art director. Write ONE English image prompt for a favicon (app icon). Output only the prompt, max 45 words.',
				"Website context:\n" . $context . "\n\nRules:\n- A single bold centered emblem or symbol, readable at small size.\n- No text, letters, numbers, logos, or watermarks.\n- Solid background.\n- Render it in this art style: {$style_en}"
			)
			: '';
		if ( '' === $prompt ) {
			$prompt = $fallback;
		}
		return $this->finish( $prompt );
	}
	public function eyecatch_prompt( string $title, array $product = array() ): string {
		$image    = $this->settings->image();
		$style_en = $this->effective_style_prompt( $image );
		$side     = 'right' === $image['text_side'] ? 'right' : 'left';
		$copy     = '1' === $image['text_overlay']
			? sprintf( 'Leave the %s 50%% of the frame as clean, uncluttered negative space for a headline.', $side )
			: 'Use a clean, uncluttered composition with generous negative space.';
		$fallback = $style_en . ' A calm, inviting everyday scene showing the benefit of a better daily routine, a person enjoying the result in the background (hands or back view only, no face), clean copy space on the ' . $side . ', authentic and not advertising-like.';
		$product_name = self::clean( (string) ( $product['product_name'] ?? '' ), 80 );
		$title        = self::clean( $title, 120 );
		$context      = $this->site_context();
		$user = "Article title: {$title}\n"
			. "Product: {$product_name}\n"
			. "Website context:\n{$context}\n\n"
			. "Requirements:\n"
			. "- MUST be rendered in this art style (this overrides any photographic look): {$style_en}\n"
			. "- Describe the BENEFIT / after-state the reader wants, not the product itself.\n"
			. "- Do not depict the product precisely. No packaging, no brand logos, no packshots.\n"
			. "- NEVER include brand names, product names, model numbers, or trademarks in the prompt (they can trigger the image AI's safety filter and force a generic fallback).\n"
			. "- Vary the setting: do NOT default to a bright white room by a window. Choose a setting that fits the benefit (outdoors, a close-up of hands, a tabletop detail, or an abstract background).\n"
			. "- If a person appears, show only hands, a back view, or a silhouette of a grown-up person. No identifiable face.\n"
			. "- {$copy}\n"
			. "- Candid and authentic mood, not a sales banner.\n"
			. '- Output one English prompt only, max 70 words.';
		$prompt = '1' === $image['prompt_llm']
			? $this->ask_llm(
				'You are an art director for a Japanese product review site. Write ONE English image prompt. Output only the prompt.',
				$user
			)
			: '';
		if ( '' === $prompt ) {
			$prompt = $fallback;
		}
		return $this->finish( $prompt );
	}
	public function safe_eyecatch_prompt(): string {
		$image = $this->settings->image();
		$side  = 'right' === $image['text_side'] ? 'right' : 'left';
		return $this->finish(
			self::safe_scene( (string) $image['style'] ) . ', clean copy space on the ' . $side . '.'
		);
	}
	public function safe_favicon_prompt(): string {
		$style_en = $this->effective_style_prompt( $this->settings->image() );
		return $this->finish(
			'A favicon (app icon), a single bold centered emblem, high contrast, readable at small size, solid background, no text, no letters, no numbers, no logos, no watermarks. Rendered in this art style: ' . $style_en
		);
	}
	public function top_eyecatch_prompt(): string {
		$image    = $this->settings->image();
		$style_en = $this->effective_style_prompt( $image );
		$context  = $this->site_context();
		$fallback = $style_en . ' A calm, inviting hero image for a Japanese product review website, a harmonious everyday scene, generous negative space, not advertising-like.';
		$user = "Website context:\n{$context}\n\n"
			. "Requirements:\n"
			. "- MUST be rendered in this art style (this overrides any photographic look): {$style_en}\n"
			. "- A hero image that represents the WHOLE website (a lifestyle scene, not a product).\n"
			. "- Do not depict products precisely. No packaging, no brand logos, no packshots, no price tags, no banners.\n"
			. "- NEVER include brand names, product names, model numbers, or trademarks in the prompt (they can trigger the image AI's safety filter and force a generic fallback).\n"
			. "- Vary the setting: do NOT default to a bright white room by a window. Choose a setting that expresses the site's world (outdoors, a close-up of hands, a tabletop detail, or an abstract background).\n"
			. "- If a person appears, show only hands, a back view, or a silhouette of a grown-up person. No identifiable face.\n"
			. "- Candid and authentic mood, not a sales banner.\n"
			. "- Leave generous clean space so the image works as a wide hero image.\n"
			. '- Output one English prompt only, max 60 words.';
		$prompt = '1' === $image['prompt_llm']
			? $this->ask_llm(
				'You are an art director for a Japanese product review site. Write ONE English image prompt for the website hero image. Output only the prompt.',
				$user
			)
			: '';
		if ( '' === $prompt ) {
			$prompt = $fallback;
		}
		return $this->finish( $prompt );
	}
	public function safe_top_eyecatch_prompt(): string {
		return $this->finish(
			self::safe_scene( (string) $this->settings->image()['style'] ) . ', generous negative space for a wide hero image.'
		);
	}
	public function profile_prompt(): string {
		$image    = $this->settings->image();
		$style_en = $this->effective_style_prompt( $image );
		$my       = $this->profile->get_my_persona();
		$elements = $this->profile->get_site_elements();
		$gender = 'female' === (string) ( $my['gender'] ?? '' ) ? 'woman' : 'man';
		$name   = self::clean( (string) ( $my['name'] ?? '' ), 80 );
		$fallback = $style_en . ' A friendly head-and-shoulders portrait of a fictional Japanese product reviewer, warm and trustworthy expression, looking at the camera, no text, no logos, no watermark.';
		$user = "Fictional persona: {$name}\n"
			. "Gender: {$gender}\n"
			. 'Attributes: ' . self::clean( (string) ( $my['attributes'] ?? '' ), 200 ) . "\n"
			. 'Background: ' . self::clean( (string) ( $my['background'] ?? '' ), 300 ) . "\n"
			. 'Knowledge level: ' . self::clean( (string) ( $my['knowledge_level'] ?? '' ), 120 ) . "\n"
			. 'Writing style: ' . self::clean( (string) ( $my['writing_style'] ?? '' ), 160 ) . "\n"
			. 'Stance: ' . self::clean( (string) ( $my['stance'] ?? '' ), 200 ) . "\n"
			. 'Site: ' . self::clean( (string) ( $elements['description'] ?? '' ), 300 ) . "\n\n"
			. "Requirements:\n"
			. "- MUST be rendered in this art style (this overrides any photographic look): {$style_en}\n"
			. "- A fictional person; do not resemble a real person or celebrity.\n"
			. "- Head-and-shoulders portrait, friendly and trustworthy expression, looking at the camera.\n"
			. "- No text, letters, numbers, logos, watermarks, or product packshots.\n"
			. "- NEVER include brand names, product names, or trademarks in the prompt.\n"
			. '- Output one English prompt only, max 60 words.';
		$prompt = '1' === $image['prompt_llm']
			? $this->ask_llm(
				'You are an art director for a Japanese product review site. Write ONE English image prompt for a fictional persona portrait. Output only the prompt.',
				$user
			)
			: '';
		if ( '' === $prompt ) {
			$prompt = $fallback;
		}
		return $this->finish_portrait( $prompt );
	}
	public function safe_profile_prompt(): string {
		return $this->finish_portrait(
			'A friendly head-and-shoulders portrait of a fictional person, warm and trustworthy expression, looking at the camera, no text, no letters, no logos, no watermark.'
		);
	}
	public function dialogue_mentee_prompt( array $character ): string {
		$image    = $this->settings->image();
		$style_en = $this->effective_style_prompt( $image );
		$gender  = self::gender_key( (string) ( $character['gender'] ?? '' ) );
		$noun    = 'female' === $gender ? 'woman' : 'man';
		$pronoun = 'female' === $gender ? 'her' : 'his';
		$decade  = self::age_decade( (string) ( $character['age'] ?? '' ) );
		$age     = '' !== $decade ? ' in ' . $pronoun . ' ' . $decade : '';
		$fallback = $style_en . ' A friendly head-and-shoulders portrait of a fictional Japanese ' . $noun . $age . ', warm and trustworthy expression, looking at the camera, no text, no logos, no watermark.';
		$user = "Fictional mentee (a reader of the site):\n"
			. "Gender: {$noun}\n"
			. ( '' !== $decade ? "Age: {$decade}\n" : '' )
			. "\nRequirements:\n"
			. "- MUST be rendered in this art style (this overrides any photographic look): {$style_en}\n"
			. "- A fictional person; do not resemble a real person or celebrity.\n"
			. "- Head-and-shoulders portrait, friendly and trustworthy expression, looking at the camera.\n"
			. "- No text, letters, numbers, logos, watermarks, or product packshots.\n"
			. "- NEVER include brand names, product names, or trademarks in the prompt.\n"
			. '- Output one English prompt only, max 60 words.';
		$prompt = '1' === $image['prompt_llm']
			? $this->ask_llm(
				'You are an art director for a Japanese product review site. Write ONE English image prompt for a fictional reader portrait. Output only the prompt.',
				$user
			)
			: '';
		if ( '' === $prompt ) {
			$prompt = $fallback;
		}
		return $this->finish_portrait( $prompt );
	}
	public function safe_dialogue_mentee_prompt(): string {
		return $this->finish_portrait(
			'A friendly head-and-shoulders portrait of a fictional Japanese person, warm and trustworthy expression, looking at the camera, no text, no logos, no watermark.'
		);
	}
	private static function safe_scene( string $style ): string {
		switch ( Catalog::family_of( $style ) ) {
			case Catalog::FAMILY_ILLUSTRATION:
				return 'A flat vector illustration of a cheerful everyday scene with simple bold shapes, a limited palette, layered plants and playful shapes, and a friendly, clear mood';
			case Catalog::FAMILY_3DCG:
				return 'A minimal 3D rendered scene of soft geometric shapes, plants, and gentle shadows in a calm pastel palette, modern and friendly';
			case Catalog::FAMILY_ANIME:
				return 'A soft anime-style illustration of a quiet outdoor path with layered greenery, gentle afternoon colors, and a calm nostalgic mood';
			case Catalog::FAMILY_PAINT:
				return 'A loose watercolor painting of a tranquil outdoor scene with soft washes, warm muted colors, and a calm artistic mood';
			case Catalog::FAMILY_PHOTOREAL:
				return 'A candid close-up of hands preparing a fresh drink on a wooden counter, shallow depth of field, soft natural daylight, warm muted tones, and a calm everyday mood';
			default:
				return 'A calm, harmonious everyday scene with gentle light, natural textures, and a sense of quiet comfort';
		}
	}
	private static function gender_key( string $gender ): string {
		$gender = mb_strtolower( trim( $gender ) );
		if ( in_array( $gender, array( '女性', '女', 'female', 'woman' ), true ) ) {
			return 'female';
		}
		if ( in_array( $gender, array( '男性', '男', 'male', 'man' ), true ) ) {
			return 'male';
		}
		return '';
	}
	private static function age_decade( string $age ): string {
		if ( 1 === preg_match( '/(\d{1,2})\s*代/u', $age, $m ) ) {
			return $m[1] . 's';
		}
		if ( 1 === preg_match( '/(\d{1,2})\s*(才|歳)/u', $age, $m ) ) {
			$decade = (int) floor( (int) $m[1] / 10 ) * 10;
			return $decade > 0 ? $decade . 's' : '';
		}
		if ( 1 === preg_match( '/(\d{2})/u', $age, $m ) ) {
			$decade = (int) floor( (int) $m[1] / 10 ) * 10;
			return $decade > 0 ? $decade . 's' : '';
		}
		return '';
	}
	private function site_context(): string {
		$elements = $this->profile->get_site_elements();
		$scope    = $this->profile->get_scope();
		$target   = $this->profile->get_target_persona();
		$my       = $this->profile->get_my_persona();
		$parts = array(
			'Site name: ' . self::clean( (string) ( $elements['site_name'] ?? '' ), 80 ),
			'Site description: ' . self::clean( (string) ( $elements['description'] ?? '' ), 300 ),
			'Categories: ' . self::clean( (string) ( $scope['category'] ?? '' ), 200 ),
			'Keywords: ' . self::clean( (string) ( $scope['products'] ?? '' ), 200 ),
			'Reader worries: ' . self::clean( (string) ( $target['worries'] ?? '' ), 200 ),
			'Reader wants: ' . self::clean( (string) ( $target['wants'] ?? '' ), 200 ),
			'Writer tone: ' . self::clean( (string) ( $my['writing_style'] ?? '' ), 120 ),
		);
		return implode( "\n", array_filter( $parts, static fn( string $line ): bool => ! str_ends_with( $line, ': ' ) ) );
	}
	private function ask_llm( string $system, string $user ): string {
		$llm = $this->settings->active_llm();
		if ( '' === trim( (string) ( $llm['api_key'] ?? '' ) ) ) {
			return '';
		}
		try {
			$provider = Llm_Manager::provider( $llm );
			$result   = Llm_Manager::generate(
				$provider,
				$system,
				$user,
				array(
					'temperature' => 0.7,
					'max_tokens'  => 300,
				)
			);
		} catch ( \Throwable $e ) {
			return '';
		}
		$text = trim( (string) ( $result['content'] ?? '' ) );
		$text = (string) preg_replace( '/^```[a-zA-Z]*\s*(.*?)\s*```$/s', '$1', $text );
		$text = trim( $text, " \t\n\r\0\x0B\"'“”‘’" );
		$text = (string) preg_replace( '/\s+/u', ' ', $text );
		if ( mb_strlen( $text ) < 10 ) {
			return '';
		}
		return $text;
	}
	private function effective_style_prompt( array $image ): string {
		$style = (string) ( $image['style'] ?? '' );
		if ( Catalog::STYLE_CUSTOM === $style ) {
			$en   = trim( (string) ( $image['style_text_en'] ?? '' ) );
			$text = trim( (string) ( $image['style_text'] ?? '' ) );
			if ( '' === $en && '' === $text ) {
				throw new \RuntimeException(
					esc_html__( '画風が「自由設定」になっていますが、自由記述が空です。「サイト設定 > サイト画像 > サイト全体の画風」で画風を入力するか、系統を選んで保存してから生成してください。', GACHIREAI_TEXT_DOMAIN )
				);
			}
			$resolved = '' !== $en ? $en : $text;
			if ( 1 === preg_match( '/[\x{3040}-\x{30FF}\x{4E00}-\x{9FFF}\x{FF00}-\x{FFEF}]/u', $resolved ) ) {
				throw new \RuntimeException(
					esc_html__( '画風の自由記述を英語に変換できませんでした。文章生成AI（LLM）の設定を確認し、「サイト設定 > サイト画像 > 画風の自由記述」を保存し直してから生成してください。', GACHIREAI_TEXT_DOMAIN )
				);
			}
			return $resolved;
		}
		return Catalog::style_prompt( $style );
	}
	private function finish( string $prompt ): string {
		$image = $this->settings->image();
		$style = $this->effective_style_prompt( $image );
		$text  = trim( $prompt );
		if ( '' !== $style && ! str_contains( $text, $style ) ) {
			$text = trim( $style . ' ' . $text );
		}
		$text .= ' ' . self::NEGATIVE;
		return mb_substr( $text, 0, 1800 );
	}
	private function finish_portrait( string $prompt ): string {
		$image = $this->settings->image();
		$style = $this->effective_style_prompt( $image );
		$text  = trim( $prompt );
		if ( '' !== $style && ! str_contains( $text, $style ) ) {
			$text = trim( $style . ' ' . $text );
		}
		$text .= ' No text, no letters, no numbers, no logos, no brand marks, no watermarks.';
		return mb_substr( $text, 0, 1800 );
	}
	private static function clean( string $text, int $limit ): string {
		$text = wp_strip_all_tags( $text );
		$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$text = (string) preg_replace( '/[\x00-\x1F\x7F]/u', ' ', $text );
		$text = (string) preg_replace( '/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $text );
		$text = trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
		return mb_substr( $text, 0, $limit );
	}
}
