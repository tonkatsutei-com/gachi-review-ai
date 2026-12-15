<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Article;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\Policy\Rules;
use Tonkatsutei\Gachi_Review_AI\Llm\Llm_Clients;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\Youtube\YouTube_Collector;
final class Review_Collector {
	private Settings $settings;
	private ?object $reddit;
	private ?object $fivech;
	private ?YouTube_Collector $youtube;
	private ?object $hackernews;
	private ?object $mastodon;
	private ?object $ec;
	private ?object $sns;
	public function __construct( ?Settings $settings = null, ?object $reddit = null, ?object $fivech = null, ?YouTube_Collector $youtube = null, ?object $hackernews = null, ?object $mastodon = null, ?object $ec = null, ?object $sns = null ) {
		$this->settings   = $settings ?? new Settings();
		$this->reddit     = $reddit;
		$this->fivech     = $fivech;
		$this->youtube    = $youtube;
		$this->hackernews = $hackernews;
		$this->mastodon   = $mastodon;
		$this->ec         = $ec;
		$this->sns        = $sns;
	}
	public static function ec_collector(): ?object {
		$collector = apply_filters( 'gachireai_ec_review_collector', null );
		return is_object( $collector ) ? $collector : null;
	}
	public function collect( array $product, array $scope = array(), string $source = '', string $base_ec = '' ): array {
		unset( $scope );
		$started = (string) current_time( 'mysql' );
		$name = trim( (string) ( $product['product_name'] ?? '' ) );
		if ( '' === $name ) {
			throw new \RuntimeException( esc_html__( '商品名が空のためレビューを取得できません。先に「即時商品選定」を実行してください。', GACHIREAI_TEXT_DOMAIN ) );
		}
		$result = array(
			'posts'    => 0,
			'comments' => 0,
			'found'    => 0,
			'rating'   => array(
				'count'   => 0,
				'average' => null,
			),
			'searches' => array(),
			'sources'  => array_merge(
				array(
					'ec'      => array(),
					'youtube' => array(),
				),
				(array) apply_filters( 'gachireai_source_initial_keys', array() )
			),
			'errors'   => array(),
			'skipped'  => false,
			'message'  => '',
		);
		$is_generic = ! empty( $product['is_generic'] ) && '' === trim( (string) ( $product['jan_code'] ?? '' ) );
		$all_sources = array_merge(
			array( Source_Settings::SOURCE_EC, 'youtube' ),
			(array) apply_filters( 'gachireai_source_direct_sources', array() ),
			(array) apply_filters( 'gachireai_source_sns_ids', array() )
		);
		$wanted      = '' === $source ? Source_Settings::collectable( $all_sources ) : array( $source );
		$wanted = array_values(
			array_filter(
				$wanted,
				static fn( string $source ): bool => Rules::source_allowed( $source )
			)
		);
		if ( '' !== $source && ! Source_Settings::can_collect( $source ) ) {
			$result['skipped'] = true;
			$result['message'] = Source_Settings::switch_off_reason( $source );
			return $result;
		}
		if ( '' !== $source && array() === $wanted ) {
			$result['skipped'] = true;
			$result['message'] = Rules::source_unavailable_note();
			return $result;
		}
		if ( '' === $source && array() === $wanted ) {
			$result['errors'][] = __( '「レビュー設定」タブでレビューを取得する取得元のスイッチが 1 つも ON になっていません。取得したい取得元を ON にしてください。', GACHIREAI_TEXT_DOMAIN );
			return $result;
		}
		$youtube_wanted = in_array( 'youtube', $wanted, true );
		$youtube        = $youtube_wanted ? ( $this->youtube ?? new YouTube_Collector() ) : $this->youtube;
		$youtube_ready  = $youtube_wanted && null !== $youtube && $youtube->is_available();
		$ec_collector = $this->ec ?? self::ec_collector();
		$ec_wanted    = in_array( Source_Settings::SOURCE_EC, $wanted, true );
		$ec_site      = Product_Selector::normalize_ec(
			'' !== trim( $base_ec )
				? $base_ec
				: (string) ( ( (array) $this->settings->get( 'ec', array() ) )['ec'] ?? '' )
		);
		$ec_ready     = $ec_wanted && null !== $ec_collector && $ec_collector->is_available();
		$result['sources'][ Source_Settings::SOURCE_EC ] = $ec_ready ? array( Product_Selector::ec_label( $ec_site ) ) : array();
		$result['sources']['youtube'] = $youtube_ready ? YouTube_Collector::search_terms( $name ) : array();
		if ( $youtube_ready ) {
			$result = $this->merge(
				$result,
				fn(): array => $youtube->collect( array( 'product_name' => $name ) )
			);
		}
		if ( $ec_ready ) {
			$result = $this->merge(
				$result,
				fn(): array => $ec_collector->collect( $product, $ec_site )
			);
		}
		$context = array(
			'product'    => $product,
			'wanted'     => $wanted,
			'source'     => $source,
			'is_generic' => $is_generic,
			'settings'   => $this->settings,
			'injected'   => array(
				'reddit'     => $this->reddit,
				'fivech'     => $this->fivech,
				'hackernews' => $this->hackernews,
				'mastodon'   => $this->mastodon,
				'sns'        => $this->sns,
			),
			'merge'      => fn( array $r, callable $c ): array => $this->merge( $r, $c ),
		);
		foreach ( (array) apply_filters( 'gachireai_source_collectors', array() ) as $collector ) {
			if ( is_callable( $collector ) ) {
				$result = (array) call_user_func( $collector, $result, $context );
			}
		}
		$result['judged'] = ! Llm_Clients::is_available( Llm_Clients::ROLE_JUDGE_CLIENT )
			? array()
			: Llm_Clients::judge_pending( $this->settings, $wanted, $started, $name );
		return $result;
	}
	private function merge( array $result, callable $collect ): array {
		try {
			$one = $collect();
		} catch ( \Throwable $e ) {
			$one = array(
				'posts'    => 0,
				'comments' => 0,
				'errors'   => array( $e->getMessage() ),
			);
		}
		$result['posts']    += (int) ( $one['posts'] ?? 0 );
		$result['comments'] += (int) ( $one['comments'] ?? 0 );
		$result['found']     = (int) ( $result['found'] ?? 0 ) + (int) ( $one['found'] ?? 0 );
		$result['errors']    = array_merge( (array) $result['errors'], (array) ( $one['errors'] ?? array() ) );
		$result['searches'] = array_merge( (array) ( $result['searches'] ?? array() ), (array) ( $one['searches'] ?? array() ) );
		if ( isset( $one['rating'] ) && is_array( $one['rating'] ) ) {
			$result['rating'] = self::merge_rating( (array) ( $result['rating'] ?? array() ), (array) $one['rating'] );
		}
		return $result;
	}
	private static function merge_rating( array $base, array $add ): array {
		$base_count = max( 0, (int) ( $base['count'] ?? 0 ) );
		$add_count  = max( 0, (int) ( $add['count'] ?? 0 ) );
		$total      = $base_count + $add_count;
		if ( 0 === $total ) {
			return array(
				'count'   => 0,
				'average' => null,
			);
		}
		$base_sum = (float) ( $base['average'] ?? 0 ) * $base_count;
		$add_sum  = (float) ( $add['average'] ?? 0 ) * $add_count;
		return array(
			'count'   => $total,
			'average' => round( ( $base_sum + $add_sum ) / $total, 2 ),
		);
	}
}
