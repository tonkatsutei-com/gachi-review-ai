<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\SiteProfile;
use Tonkatsutei\Gachi_Review_AI\Llm\Manager;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Generator;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Site_Generator_Extra extends Site_Generator {
	public const THEME_COUNT = 5;
	private const THEME_MAX_TOKENS = 1200;
	private const KEYWORDS_MAX = 5;
	private const KEYWORDS_MAX_TOKENS = 300;
	public function propose_themes( int $count = self::THEME_COUNT ): array {
		if ( ! $this->is_available() ) {
			throw new \RuntimeException( esc_html( self::unavailable_message() ) );
		}
		$provider = Manager::provider_for( $this->llm, 'site.theme' );
		$data     = Manager::generate_json(
			$provider,
			self::theme_system_prompt(),
			self::theme_user_prompt(),
			array(
				'temperature' => 1.0,
				'max_tokens'  => self::THEME_MAX_TOKENS,
			)
		);
		$themes = self::normalize_candidates( $data['themes'] ?? array(), max( 1, min( 10, $count ) ) );
		if ( array() === $themes ) {
			throw new \RuntimeException( esc_html__( 'AI の応答からコンセプト案を取り出せませんでした。もう一度お試しください。', GACHIREAI_TEXT_DOMAIN ) );
		}
		return $themes;
	}
	private static function theme_system_prompt(): string {
		return implode(
			"\n",
			array(
				'あなたは日本語のアフィリエイトサイトの企画者です。',
				'EC の商品レビュー記事を量産する新しいサイトの「コンセプト」を提案します。',
				'必ず次のキーだけを持つ JSON オブジェクトを返してください: themes',
				'themes は 5 件の文字列の配列にしてください。',
				'各コンセプトは「何を扱うサイトか」が分かる 15〜40 文字程度の日本語にしてください。',
				'例: 「空気清浄機の比較レビューサイト」「キャンプ初心者向けギアのレビューサイト」「コスパ重視の家電まとめサイト」',
				'5 件は互いに分野を変え、需要があり・商品数が多く・レビュー記事に向くコンセプトにしてください。',
				'HTML タグ・見出し・箇条書きは使わず、コンセプトの文言だけを返してください。',
			)
		);
	}
	private static function theme_user_prompt(): string {
		return 'EC の商品レビューを扱う新しいサイトのコンセプト案を 5 件、JSON で提案してください。';
	}
	public function generate_slug( string $site_name, string $theme = '' ): string {
		if ( ! $this->is_available() ) {
			throw new \RuntimeException( esc_html( self::unavailable_message() ) );
		}
		$provider = Manager::provider_for( $this->llm, 'site.slug' );
		$data     = Manager::generate_json(
			$provider,
			self::slug_system_prompt(),
			self::slug_user_prompt( $site_name, $theme ),
			array(
				'temperature' => 0.3,
				'max_tokens'  => 200,
			)
		);
		$slug = isset( $data['slug'] ) && is_scalar( $data['slug'] ) ? (string) $data['slug'] : '';
		$slug = strtolower( (string) sanitize_title( $slug ) );
		$slug = (string) preg_replace( '/[^a-z0-9\-]+/', '', $slug );
		$slug = trim( $slug, '-' );
		return substr( $slug, 0, 40 );
	}
	private static function slug_system_prompt(): string {
		return implode(
			"\n",
			array(
				'あなたは日本語のアフィリエイトサイトの編集者です。',
				'与えられたサイト名とコンセプトから、サイトの URL（サブドメイン／サブディレクトリ）に使う英語のスラッグを 1 つ作ります。',
				'必ず次のキーだけを持つ JSON オブジェクトを返してください: slug',
				'slug は小文字の英数字とハイフンのみ・40 文字以内にしてください（例: air-purifier-review）。',
				'サイト名が日本語なら意味を英訳し、短く分かりやすい語にしてください。',
				'HTML タグ・記号・空白は使わないでください。',
			)
		);
	}
	private static function slug_user_prompt( string $site_name, string $theme ): string {
		$parts = array( '【サイト名】' . trim( $site_name ) );
		if ( '' !== trim( $theme ) ) {
			$parts[] = '【コンセプト】' . trim( $theme );
		}
		$parts[] = '上のサイトの URL スラッグ（英語）を JSON で作成してください。';
		return implode( "\n", $parts );
	}
	public function keywords_from_theme( string $theme ): string {
		if ( '' === trim( $theme ) ) {
			return '';
		}
		if ( ! $this->is_available() ) {
			throw new \RuntimeException( esc_html( self::unavailable_message() ) );
		}
		$provider = Manager::provider_for( $this->llm, 'site.keywords' );
		$data     = Manager::generate_json(
			$provider,
			self::keywords_system_prompt(),
			self::keywords_user_prompt( $theme ),
			array(
				'temperature' => 0.3,
				'max_tokens'  => self::KEYWORDS_MAX_TOKENS,
			)
		);
		$words = self::normalize_keywords( $data['keywords'] ?? array(), self::KEYWORDS_MAX );
		return implode( ', ', $words );
	}
	private static function keywords_system_prompt(): string {
		return implode(
			"\n",
			array(
				'あなたは日本語のアフィリエイトサイトの編集者です。',
				'与えられたサイトのコンセプトから、EC（ネット通販）で商品を検索するための「検索キーワード」を取り出します。',
				'必ず次のキーだけを持つ JSON オブジェクトを返してください: keywords',
				'keywords は文字列の配列にしてください（1〜5 件程度）。',
				'コンセプトに含まれる商品名・カテゴリー名の名詞だけを取り出してください。',
				'「サイト」「口コミ」「分析」「レビュー」「比較」「まとめ」「初心者向け」など、サイトの目的や性質を表す語は入れないでください。',
				'複数の商品を扱う場合は、それぞれ 1 語ずつに分けてください（例: 「釣り具・ルアーの口コミ分析サイト」→ ["釣り具", "ルアー"]）。',
				'各キーワードは 20 文字以内の日本語にしてください。記号・説明文・番号は付けないでください。',
			)
		);
	}
	private static function keywords_user_prompt( string $theme ): string {
		return '【コンセプト】' . trim( $theme ) . "\n\n" . '上のコンセプトから、商品を検索するためのキーワードを JSON で返してください。';
	}
	private static function normalize_keywords( $value, int $max ): array {
		if ( is_string( $value ) ) {
			$value = preg_split( '/[,\x{3001}\x{30FB}\n]+/u', $value );
		}
		if ( ! is_array( $value ) ) {
			return array();
		}
		$words = array();
		foreach ( $value as $word ) {
			if ( ! is_scalar( $word ) ) {
				continue;
			}
			$text = trim( trim( (string) $word ), "\"' \t\n\r\0\x0B" );
			$text = mb_substr( $text, 0, 100 );
			if ( '' !== $text ) {
				$words[] = $text;
			}
			if ( count( $words ) >= $max ) {
				break;
			}
		}
		return array_values( array_unique( $words ) );
	}
}