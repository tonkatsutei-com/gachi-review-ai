<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Article;
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
final class Article_Types {
	public const QUOTE = 'quote';
	public const EXPERIENCE = 'experience';
	private const TYPE_INSTRUCTIONS = array(
		self::QUOTE => '引用型: 複数のレビューから高評価と低評価の声を数件ずつ取り上げてください。引用は「quote」ブロック（{"type":"quote","review":n,"text":"日本語訳","original":"原文"}。review は引用元の【レビュー n】の番号、text は引用文の日本語訳）で入れ、見出し（h2）で「高評価の声」「低評価の声」のように分け、文末に「総評」の見出しと段落（p）を付けてください。**引用元が英語のときは原文を original にそのまま入れ**（翻訳を text、原文を original）、日本語のときは original を省略してください。引用文には出典（サイト名・記事タイトル）を含めず、引用の本文だけを書いてください（出典は自動で付きます）。「高評価の声」「低評価の声」の各項目は、書き出し（最初の語）・口調・文の長さ・触れる観点を互いに変え、「ただ」「ただし」「しかし」「でも」のような同じ接続詞で連続して始めないでください。書き出しの型（結論から／体験から／購入のきっかけから／意外な点から など）も項目ごとに重複させないでください（実際の口コミらしい自然さを出す）。',
	);
	private const BODY_FORMAT_RULE = 'body の各ブロックは {"type": "...", "text": "..."} の形式。type は h2（大見出し）/ h3（小見出し）/ p（段落）/ quote（引用。{"type":"quote","review":n,"text":"日本語訳","original":"原文"} の形で review に引用元の【レビュー n】の番号を入れる。英語の引用は text に日本語訳・original に原文を入れ、日本語の引用は original を省略する）のいずれか。';
	private const REVIEW_REF_RULE = '段落（p）と箇条書き（ul）には、そのブロックで参照したレビューの番号を "reviews"（【レビュー n】の番号の配列。例: {"type":"p","text":"…","reviews":[1,3]} / {"type":"ul","items":["…"],"reviews":[2]}）で示す。参照したレビューが無いブロックは reviews を省略する。引用（quote）は review（単一）で示すため reviews は不要。';
	public static function register(): void {
		add_filter( 'gachireai_article_body_types', array( self::class, 'body_types' ) );
		add_filter( 'gachireai_article_ai_review_types', array( self::class, 'ai_review_types' ) );
		add_filter( 'gachireai_article_type_instruction', array( self::class, 'type_instruction' ), 10, 2 );
		add_filter( 'gachireai_article_body_format_rule', array( self::class, 'body_format_rule' ), 10, 2 );
		add_filter( 'gachireai_article_review_ref_rule', array( self::class, 'review_ref_rule' ), 10, 2 );
		add_filter( 'gachireai_article_body_blocks', array( self::class, 'body_blocks' ), 10, 2 );
		add_filter( 'gachireai_article_normalized_block', array( self::class, 'normalized_block' ), 10, 3 );
		add_filter( 'gachireai_article_block_model', array( self::class, 'block_model' ), 10, 4 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_assets' ) );
	}
	public static function body_types( array $types ): array {
		$types[] = self::QUOTE;
		return array_values( array_unique( $types ) );
	}
	public static function ai_review_types( array $types ): array {
		$types[] = self::QUOTE;
		$types[] = self::EXPERIENCE;
		return array_values( array_unique( $types ) );
	}
	public static function type_instruction( string $instruction, string $article_type ): string {
		if ( self::QUOTE === $article_type ) {
			return self::TYPE_INSTRUCTIONS[ self::QUOTE ];
		}
		return $instruction;
	}
	public static function body_format_rule( string $rule, string $article_type ): string {
		unset( $rule, $article_type );
		return self::BODY_FORMAT_RULE;
	}
	public static function review_ref_rule( string $rule, string $article_type ): string {
		unset( $rule, $article_type );
		return self::REVIEW_REF_RULE;
	}
	public static function body_blocks( array $blocks, string $article_type ): array {
		if ( 'summary' !== $article_type ) {
			return $blocks;
		}
		return array_values(
			array_filter(
				$blocks,
				static fn( $block ): bool => ! is_array( $block ) || self::QUOTE !== (string) ( $block['type'] ?? '' )
			)
		);
	}
	public static function normalized_block( array $normalized, array $raw, string $type ): array {
		if ( self::QUOTE !== $type ) {
			return $normalized;
		}
		$text = self::clean_text( $raw['text'] ?? '' );
		if ( '' === $text ) {
			return array();
		}
		return array(
			'type'     => self::QUOTE,
			'text'     => $text,
			'items'    => array(),
			'review'   => (int) ( $raw['review'] ?? 0 ),
			'original' => self::quote_original( $raw['original'] ?? '', $text ),
		);
	}
	public static function block_model( array $model, array $raw, string $article_type, array $source_credits = array() ): array {
		unset( $article_type );
		if ( self::QUOTE !== (string) ( $raw['type'] ?? '' ) ) {
			return $model;
		}
		$review   = (int) ( $raw['review'] ?? 0 );
		$credit   = ( $review > 0 && isset( $source_credits[ $review ] ) ) ? (array) $source_credits[ $review ] : array();
		$has_cite = array() !== $credit;
		$cite_url = $has_cite ? (string) ( $credit['url'] ?? '' ) : '';
		$text     = (string) ( $raw['text'] ?? '' );
		$original = (string) ( $raw['original'] ?? '' );
		$model['block_is_p']       = false;
		$model['block_has_markup'] = true;
		$model['block_markup']     = trim(
			( new Php_Renderer() )->render(
				'pro/article/article-quote',
				array(
					'quote_text'           => esc_html( $text ),
					'quote_has_original'   => '' !== $original,
					'quote_original'       => esc_html( $original ),
					'quote_original_label' => esc_html__( '原文', GACHIREAI_TEXT_DOMAIN ),
					'quote_has_cite'       => $has_cite,
					'quote_cite_has_url'   => '' !== $cite_url,
					'quote_cite_url'       => esc_url( $cite_url ),
					'quote_review'         => $review,
				)
			)
		);
		return $model;
	}
	public static function enqueue_assets(): void {
		if ( ! is_singular() ) {
			return;
		}
		$post_id = (int) get_queried_object_id();
		$content = (string) get_post_field( 'post_content', $post_id );
		if ( ! str_contains( $content, 'gachireai-quote' ) ) {
			return;
		}
		$path = GACHIREAI_PLUGIN_DIR . 'assets/css/quote.css';
		if ( ! is_readable( $path ) ) {
			return;
		}
		wp_enqueue_style(
			'gachireai-quote',
			GACHIREAI_PLUGIN_URL . 'assets/css/quote.css',
			array( 'gachireai-front' ),
			(string) filemtime( $path )
		);
	}
	private static function clean_text( $value ): string {
		if ( is_array( $value ) ) {
			$value = implode( "\n", array_filter( array_map( 'strval', array_filter( $value, 'is_scalar' ) ), 'strlen' ) );
		}
		if ( ! is_scalar( $value ) ) {
			return '';
		}
		return trim( (string) $value );
	}
	private static function quote_original( $value, string $text ): string {
		$original = self::clean_text( $value );
		if ( '' === $original ) {
			return '';
		}
		if ( 1 === preg_match( '/[\x{3040}-\x{30FF}\x{3400}-\x{9FFF}\x{F900}-\x{FAFF}]/u', $original ) ) {
			return '';
		}
		if ( $original === $text ) {
			return '';
		}
		return $original;
	}
}
