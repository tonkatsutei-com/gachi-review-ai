<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Event_Logger;
use Tonkatsutei\Gachi_Review_AI\Setup_Progress;
final class Dashboard extends Screen {
	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$this->render_template( 'admin/dashboard', $this->model() );
	}
	private function model(): array {
		$progress = new Setup_Progress();
		$tabs     = array();
		foreach ( $progress->tabs() as $tab ) {
			$tab_url  = Tabs::url( (string) $tab['tab_slug'] );
			$tab_done = Setup_Progress::STATUS_COMPLETE === (string) $tab['tab_status'];
			$sections = array();
			$group_seen = array();
			foreach ( (array) $tab['sections'] as $section ) {
				$mark = (string) $section['section_mark'];
				$span = (int) $section['section_span'];
				$note = (string) $section['section_note'];
				$note_mark = '';
				if ( in_array( substr( $note, 0, 2 ), array( '*1', '*2', '*3' ), true ) ) {
					$note_mark = substr( $note, 0, 2 );
					$note      = ltrim( substr( $note, 2 ) );
				}
				$is_group            = in_array( $mark, array( Setup_Progress::MARK_EC, Setup_Progress::MARK_ANY ), true );
				$note_skip           = $is_group && isset( $group_seen[ $mark ] );
				$group_seen[ $mark ] = true;
				$anchor      = (string) ( $section['section_anchor'] ?? '' );
				$section_url = '' === $anchor ? $tab_url : $tab_url . '#gachireai-section-' . $anchor;
				$sections[] = array(
					'section_label'     => esc_html( (string) $section['section_label'] ),
					'section_url'       => esc_url( $section_url ),
					'section_marker'    => Setup_Progress::MARK_SINGLE === $mark,
					'section_footnote'  => self::section_footnote( $mark ),
					'section_saved'     => (bool) $section['section_saved'],
					'section_warning'   => ! empty( $section['section_warning'] ),
					'section_note_cell' => ! $note_skip,
					'section_note_mark' => esc_html( $note_mark ),
					'section_note'      => esc_html( $note ),
					'section_rowspan'   => 1 < $span,
					'section_span'      => $span,
				);
			}
			$tabs[] = array(
				'progress_tab_label'      => esc_html( (string) $tab['tab_label'] ),
				'progress_tab_open'       => ! $tab_done,
				'progress_tab_complete'   => $tab_done,
				'progress_tab_incomplete' => ! $tab_done,
				'progress_sections'       => $sections,
			);
		}
		$all_complete = $progress->all_complete();
		$logs_model   = $this->logs_model();
		$notices       = array();
		$status_notice = $this->status_notice( $progress, $all_complete );
		if ( null !== $status_notice ) {
			$notices[] = $status_notice;
		}
		return array(
			'page_title'        => esc_html__( 'ダッシュボード', GACHIREAI_TEXT_DOMAIN ),
			'tabs'              => $this->tab_nav(),
			'license_visible'   => Admin_Clients::is_available( Admin_Clients::ROLE_LICENSE ),
			'js_notice'         => array(
				$this->notice(
					'error',
					esc_html__( 'JavaScript を有効にしてください。設定の保存や記事生成に必要です。', GACHIREAI_TEXT_DOMAIN )
				),
			),
			'notices'           => $notices,
			'progress_title'    => esc_html__( '設定状況', GACHIREAI_TEXT_DOMAIN ),
			'progress_intro'    => esc_html__( '必須項目がすべて設定完了になると、AIによる記事生成が可能になります。', GACHIREAI_TEXT_DOMAIN ),
			'progress_item'     => esc_html__( '項目', GACHIREAI_TEXT_DOMAIN ),
			'progress_required' => esc_html__( '必須', GACHIREAI_TEXT_DOMAIN ),
			'progress_saved'    => esc_html__( '設定', GACHIREAI_TEXT_DOMAIN ),
			'progress_note'     => esc_html__( '備考', GACHIREAI_TEXT_DOMAIN ),
			'progress_tabs'     => $tabs,
		) + $logs_model + ( Admin_Clients::license_form_model() + Admin_Clients::license_matrix_model() );
	}
	private static function section_footnote( string $mark ): string {
		$footnotes = array(
			Setup_Progress::MARK_EC  => '*2',
			Setup_Progress::MARK_ANY => '*3',
		);
		return $footnotes[ $mark ] ?? '';
	}
	private function logs_model(): array {
		$per_page    = Event_Logger::page_size();
		$total       = Event_Logger::count();
		$total_pages = max( 1, (int) ceil( $total / $per_page ) );
		$page        = min( max( 1, self::logs_page() ), $total_pages );
		$offset      = ( $page - 1 ) * $per_page;
		$pagination = $total_pages > 1 ? $this->logs_pagination_model( $page, $total_pages, $total ) : array();
		return array(
			'logs_title'          => esc_html__( '実行ログ', GACHIREAI_TEXT_DOMAIN ),
			'logs'                => Event_Logger::display( $per_page, $offset ),
			'logs_empty'          => esc_html__( 'まだありません（新しい順に 100 件ずつ表示・30 日で消えます）。', GACHIREAI_TEXT_DOMAIN ),
			'logs_pagination'     => (bool) $pagination,
			'logs_pager_summary'  => $pagination['summary'] ?? '',
			'logs_pager_prev_url' => $pagination['prev_url'] ?? '',
			'logs_pager_next_url' => $pagination['next_url'] ?? '',
			'logs_pages'          => $pagination['pages'] ?? array(),
		);
	}
	private static function logs_page(): int {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示のみのページ番号（state を変えない）。
		$page = isset( $_GET['logs_page'] ) ? absint( wp_unslash( $_GET['logs_page'] ) ) : 1;
		return max( 1, $page );
	}
	private function logs_pagination_model( int $page, int $total_pages, int $total ): array {
		return array(
			'summary'  => sprintf(
				/* translators: 1: 総件数, 2: 現在ページ, 3: 総ページ数 */
				esc_html__( '全 %1$s 件・%2$s / %3$s ページ', GACHIREAI_TEXT_DOMAIN ),
				number_format_i18n( $total ),
				number_format_i18n( $page ),
				number_format_i18n( $total_pages )
			),
			'prev_url' => $page > 1
				? esc_url( Tabs::url( Tabs::TAB_DASHBOARD, array( 'logs_page' => (string) ( $page - 1 ) ) ) )
				: '',
			'next_url' => $page < $total_pages
				? esc_url( Tabs::url( Tabs::TAB_DASHBOARD, array( 'logs_page' => (string) ( $page + 1 ) ) ) )
				: '',
			'pages'    => $this->logs_page_links( $page, $total_pages ),
		);
	}
	private function logs_page_links( int $page, int $total_pages ): array {
		$links = array();
		$numbers = array_unique(
			array_merge(
				array( 1, $total_pages ),
				range( max( 1, $page - 1 ), min( $total_pages, $page + 1 ) )
			)
		);
		sort( $numbers );
		$prev = 0;
		foreach ( $numbers as $number ) {
			if ( $number - $prev > 1 ) {
				$links[] = array(
					'page_current' => false,
					'page_url'     => '',
					'page_label'   => esc_html( '…' ),
				);
			}
			$links[] = array(
				'page_current' => ( $number === $page ),
				'page_url'     => ( $number === $page )
					? ''
					: esc_url( Tabs::url( Tabs::TAB_DASHBOARD, array( 'logs_page' => (string) $number ) ) ),
				'page_label'   => (string) $number,
			);
			$prev = $number;
		}
		return $links;
	}
	private function status_notice( Setup_Progress $progress, bool $all_complete ): ?array {
		if ( $all_complete ) {
			return null;
		}
		$lines = array();
		foreach ( $progress->missing_required() as $entry ) {
			$lines[] = sprintf(
				/* translators: 1: タブ名 2: 未完了のセクション名（読点区切り） */
				esc_html__( '%1$s: %2$s', GACHIREAI_TEXT_DOMAIN ),
				esc_html( (string) $entry['tab_label'] ),
				esc_html( implode( '、', (array) $entry['section_labels'] ) )
			);
		}
		return $this->notice(
			'warning',
			sprintf(
				/* translators: %s: 未完了の必須設定（「タブ名: セクション名」を「 / 」でつないだもの） */
				esc_html__( '未完了の必須設定: %s', GACHIREAI_TEXT_DOMAIN ),
				implode( ' / ', $lines )
			)
		);
	}
}
