<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Llm;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Settings;
final class Product_Identifier {
	public const EXTRACT_KEYS = array( 'brand', 'product_name', 'model_number', 'jan_code', 'is_generic' );
	private const MAX_EXTRACT_TEXT = 2000;
	private array $llm;
	public function __construct( ?Settings $settings = null ) {
		$settings  = $settings ?? new Settings();
		$this->llm = $settings->active_llm();
	}
	public function is_available(): bool {
		return '' !== (string) ( $this->llm['api_key'] ?? '' );
	}
	public static function unavailable_message(): string {
		return __( 'API キーが未設定のため商品の特定は使えません。「AI設定」タブで LLM の API キーを保存すると有効になります。', GACHIREAI_TEXT_DOMAIN );
	}
	public function extract_product( string $item_name, string $item_caption = '', string $item_detail = '' ): array {
		if ( ! $this->is_available() ) {
			throw new \RuntimeException( esc_html( self::unavailable_message() ) );
		}
		$provider = Manager::provider_for( $this->llm, 'product.extract' );
		$data     = Manager::generate_json(
			$provider,
			self::extract_system_prompt(),
			self::extract_user_prompt( $item_name, $item_caption, $item_detail ),
			array( 'temperature' => 0.2 )
		);
		return self::normalize_extract( $data );
	}
	private static function extract_system_prompt(): string {
		return implode(
			"\n",
			array(
				'あなたは EC（ネット通販）の商品名から「本当の商品名」を抽出するアシスタントです。',
				'楽天市場などの商品名は宣伝文（キャッチフレーズ）で、品名・品番が埋もれていることがあります。',
				'商品名・商品説明・商品詳細から、その商品を一意に特定できる情報を抽出してください。',
				'必ず次のキーだけを持つ JSON オブジェクトを返してください: ' . implode( ', ', self::EXTRACT_KEYS ),
				'brand: ブランド・メーカー名（例: 東芝, TOSHIBA, アイリスオーヤマ）。不明なら空文字。',
				'product_name: ブランドを含む具体的な商品名（例: 東芝 REGZA 43C350X）。わからなければ空文字。',
				'model_number: 型番・品番（例: 43C350X, CDP-302）。不明なら空文字。',
				'jan_code: JANコード（13桁または8桁の数字。例: 4902530030468）。数字だけを返す。無ければ空文字。',
				'is_generic: 商品名が「テレビ」「イヤホン」「テレビ台」のような一般名称だけで、ブランドも型番も無く特定の商品を指さない場合は true。特定の商品を指せるなら false。',
				'送料無料・ポイント◯倍・ランキング1位 などの宣伝文は無視してください。',
				'商品名や説明に無い情報を推測で作らないでください（推測した商品名は返さない）。',
			)
		);
	}
	private static function extract_user_prompt( string $item_name, string $item_caption, string $item_detail ): string {
		return implode(
			"\n",
			array(
				'次の商品の「本当の商品名」を JSON で抽出してください。',
				'',
				'【商品名（キャッチフレーズ）】',
				trim( $item_name ),
				'',
				'【商品説明】',
				'' === trim( $item_caption ) ? '(なし)' : self::clip( $item_caption ),
				'',
				'【商品詳細】',
				'' === trim( $item_detail ) ? '(なし)' : self::clip( $item_detail ),
			)
		);
	}
	private static function clip( string $text ): string {
		$text = trim( $text );
		if ( mb_strlen( $text ) <= self::MAX_EXTRACT_TEXT ) {
			return $text;
		}
		return mb_substr( $text, 0, self::MAX_EXTRACT_TEXT ) . '…';
	}
	private static function normalize_extract( array $data ): array {
		return array(
			'brand'        => self::clean_text( $data['brand'] ?? '' ),
			'product_name' => self::clean_text( $data['product_name'] ?? '' ),
			'model_number' => self::clean_text( $data['model_number'] ?? '' ),
			'jan_code'     => self::clean_jan( $data['jan_code'] ?? '' ),
			'is_generic'   => self::clean_bool( $data['is_generic'] ?? false ),
		);
	}
	private static function clean_jan( $value ): string {
		$digits = (string) preg_replace( '/\D+/', '', self::clean_text( $value ) );
		return in_array( strlen( $digits ), array( 8, 13 ), true ) ? $digits : '';
	}
	private static function clean_bool( $value ): bool {
		if ( is_string( $value ) ) {
			return in_array( strtolower( trim( $value ) ), array( 'true', '1', 'yes', 'y', 'はい' ), true );
		}
		return (bool) $value;
	}
	private static function clean_text( $value ): string {
		if ( is_array( $value ) ) {
			$value = implode( "\n", array_filter( array_map( 'strval', $value ), 'strlen' ) );
		}
		if ( ! is_scalar( $value ) ) {
			return '';
		}
		$text = trim( (string) $value );
		if ( in_array( strtolower( $text ), array( 'null', 'none', 'n/a', 'unknown', '-', '不明', 'なし' ), true ) ) {
			return '';
		}
		return $text;
	}
}
