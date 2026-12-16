<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Article\Source_Settings;
use Tonkatsutei\Gachi_Review_AI\Common\Store as Common_Store;
use Tonkatsutei\Gachi_Review_AI\Policy\Rules;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Profile;
final class Maintenance extends Screen
{
	public const ACTION_BACKUP = 'gachireai_maintenance_backup';
	public const ACTION_UPLOAD = 'gachireai_maintenance_upload';
	public const ACTION_APPLY = 'gachireai_maintenance_apply';
	private const NONCE_BACKUP = 'gachireai_maintenance_backup';
	private const NONCE_UPLOAD = 'gachireai_maintenance_upload';
	private const NONCE_APPLY = 'gachireai_maintenance_apply';
	private const MAP_NONE = 'none';
	private const FORMAT = 'gachi-review-ai-backup';
	private const FORMAT_VERSION = 2;
	private const MAX_UPLOAD_BYTES = 5242880;
	private const PAYLOAD_TRANSIENT_PREFIX = 'gachireai_restore_payload_';
	private const PAYLOAD_TTL = 1800;
	public const RESULT_ARG = 'gachireai_maintenance_result';
	private const BACKUP_SITES_FIELD = 'gachireai_backup_sites';
	private const RESTORE_FILE_FIELD = 'gachireai_restore_file';
	private const RESTORE_MAP_FIELD  = 'gachireai_restore_map';
	private const RESTORE_SECTION_ANCHOR = 'gachireai-section-restore';
	private const RESTORE_REASON_ARG = 'gachireai_restore_reason';
	private string $upload_error_reason = '';
	private const RESTORE_OVERWRITE_FIELD = 'gachireai_restore_overwrite';
	private const BACKUP_COMMON_FIELD = 'gachireai_backup_common';
	public const ACTION_RESET = 'gachireai_maintenance_reset';
	private const NONCE_RESET = 'gachireai_maintenance_reset';
	private const RESET_CONFIRM_FIELD = 'gachireai_reset_confirm';
	private const COMMON_FIELD = 'gachireai_common_mode';
	public function render(): void
	{
		if (! current_user_can($this->capability())) {
			return;
		}
		$this->render_template('admin/maintenance', $this->model());
	}
	public function handle_backup(): void
	{
		$this->require_manager(self::NONCE_BACKUP);
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は require_manager で検証済み。
		$selected = isset($_POST[self::BACKUP_SITES_FIELD]) && is_array($_POST[self::BACKUP_SITES_FIELD])
			? array_map('absint', (array) wp_unslash($_POST[self::BACKUP_SITES_FIELD]))
			: array();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は require_manager で検証済み。
		$include_common = isset($_POST[self::BACKUP_COMMON_FIELD]) && '1' === sanitize_key(wp_unslash((string) $_POST[self::BACKUP_COMMON_FIELD]));
		$json = wp_json_encode(
			$this->export_payload($selected, $include_common),
			JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
		);
		if (! is_string($json) || '' === $json) {
			wp_die(
				esc_html__('バックアップを作成できませんでした。', GACHIREAI_TEXT_DOMAIN),
				esc_html__('gachi-review-ai', GACHIREAI_TEXT_DOMAIN),
				array('response' => 500)
			);
		}
		$filename = 'gachi-review-ai-backup-' . current_time('Ymd-His') . '.json';
		nocache_headers();
		header('Content-Type: application/json; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Length: ' . (string) strlen($json));
		echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	}
	private function require_manager(string $nonce_action): void
	{
		if (! current_user_can($this->is_common_request() ? 'manage_network' : 'manage_options')) {
			wp_die(
				esc_html__('この操作を行う権限がありません。', GACHIREAI_TEXT_DOMAIN),
				esc_html__('gachi-review-ai', GACHIREAI_TEXT_DOMAIN),
				array('response' => 403)
			);
		}
		check_admin_referer($nonce_action);
	}
	public function handle_upload(): void
	{
		$this->require_manager(self::NONCE_UPLOAD);
		$payload = $this->read_upload();
		if (null === $payload) {
			$this->redirect('upload_error', array(self::RESTORE_REASON_ARG => $this->upload_error_reason), self::RESTORE_SECTION_ANCHOR);
		}
		delete_transient(self::PAYLOAD_TRANSIENT_PREFIX . get_current_user_id());
		set_transient(
			self::PAYLOAD_TRANSIENT_PREFIX . get_current_user_id(),
			$payload,
			self::PAYLOAD_TTL
		);
		$this->redirect('mapping', array(), self::RESTORE_SECTION_ANCHOR);
	}
	public function handle_apply(): void
	{
		$this->require_manager(self::NONCE_APPLY);
		$payload = $this->restore_payload();
		if (null === $payload) {
			$this->redirect('mapping_missing', array(), self::RESTORE_SECTION_ANCHOR);
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は require_manager で検証済み。
		$map = isset($_POST[self::RESTORE_MAP_FIELD]) && is_array($_POST[self::RESTORE_MAP_FIELD])
			? (array) wp_unslash($_POST[self::RESTORE_MAP_FIELD])
			: array();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は require_manager で検証済み。
		$overwrite = isset($_POST[self::RESTORE_OVERWRITE_FIELD]) && '1' === sanitize_key(wp_unslash((string) $_POST[self::RESTORE_OVERWRITE_FIELD]));
		$result = $this->apply_backup($payload, $map, $overwrite);
		delete_transient(self::PAYLOAD_TRANSIENT_PREFIX . get_current_user_id());
		$this->redirect(
			'restored',
			array(
				'applied' => (string) $result['applied'],
				'skipped' => (string) $result['skipped'],
			),
			self::RESTORE_SECTION_ANCHOR
		);
	}
	public function handle_reset(): void
	{
		$this->require_manager(self::NONCE_RESET);
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は require_manager で検証済み。
		$confirmed = isset($_POST[self::RESET_CONFIRM_FIELD])
			&& '1' === sanitize_key(wp_unslash((string) $_POST[self::RESET_CONFIRM_FIELD]));
		if (! $confirmed) {
			$this->redirect('reset_unconfirmed');
		}
		if ($this->is_common_request()) {
			$this->reset_common();
			$this->record_setting_save(__('共通設定の初期化', GACHIREAI_TEXT_DOMAIN));
		} else {
			$this->reset_current_site();
			$this->record_setting_save(__('このサイトのデータの初期化', GACHIREAI_TEXT_DOMAIN));
		}
		$this->redirect('reset_done');
	}
	private function redirect(string $result, array $args = array(), string $fragment = ''): void
	{
		$args = array_merge(array(self::RESULT_ARG => $result), $args);
		$url = $this->is_common_request()
			? Common_Tabs::url(Common_Tabs::TAB_MAINTENANCE, $args)
			: Tabs::url(Tabs::TAB_MAINTENANCE, $args);
		if ('' !== $fragment) {
			$url .= '#' . $fragment;
		}
		wp_safe_redirect($url);
		exit;
	}
	private function is_common_request(): bool
	{
		if ($this->common_mode) {
			return true;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- 分岐のみ（nonce は require_manager で検証）。
		return isset($_POST[self::COMMON_FIELD]) && '1' === sanitize_key(wp_unslash((string) $_POST[self::COMMON_FIELD]));
	}
	private function capability(): string
	{
		return $this->common_mode ? 'manage_network' : 'manage_options';
	}
	private function model(): array
	{
		$model = array(
			'page_title' => $this->common_mode
				? esc_html(Common_Tabs::heading(Common_Tabs::TAB_MAINTENANCE))
				: esc_html__('メンテナンス', GACHIREAI_TEXT_DOMAIN),
			'notices'    => array(),
			'tabs'       => $this->tab_nav(),
			'backup_title'         => esc_html__('バックアップ', GACHIREAI_TEXT_DOMAIN),
			'backup_description'   => esc_html( Rules::backup_description() ),
			'backup_action_url'    => esc_url(admin_url('admin-post.php')),
			'backup_hidden_fields' => $this->hidden_fields(self::ACTION_BACKUP, self::NONCE_BACKUP),
			'backup_sites_label'       => esc_html__('対象サイト', GACHIREAI_TEXT_DOMAIN),
			'backup_site_name'         => esc_attr(self::BACKUP_SITES_FIELD . '[]'),
			'backup_sites'             => $this->backup_sites_model(),
			'backup_check_all_label'   => esc_html__('すべてチェック', GACHIREAI_TEXT_DOMAIN),
			'backup_uncheck_all_label' => esc_html__('すべて解除', GACHIREAI_TEXT_DOMAIN),
			'backup_note'              => esc_html( Rules::backup_contents_note() ),
			'backup_common_label'   => esc_html__('共通設定', GACHIREAI_TEXT_DOMAIN),
			'backup_common_name'    => esc_attr(self::BACKUP_COMMON_FIELD),
			'backup_common_visible' => is_multisite(),
			'backup_common_checked' => true,
			'backup_button_label'      => esc_html__('バックアップ', GACHIREAI_TEXT_DOMAIN),
			'restore_title'         => esc_html__('リストア', GACHIREAI_TEXT_DOMAIN),
			'restore_description'   => esc_html__("バックアップ JSON を選んで［読み込み］を押すと、下にリストア先ごとの対応表が表示されます。\nバックアップに無い項目は規定値になります。", GACHIREAI_TEXT_DOMAIN),
			'restore_action_url'    => esc_url(admin_url('admin-post.php')),
			'restore_hidden_fields' => $this->hidden_fields(self::ACTION_UPLOAD, self::NONCE_UPLOAD),
			'restore_file_field'    => esc_attr(self::RESTORE_FILE_FIELD),
			'restore_upload_label'  => esc_html__('読み込み', GACHIREAI_TEXT_DOMAIN),
			'overwrite_name'        => esc_attr(self::RESTORE_OVERWRITE_FIELD),
			'overwrite_yes_label'   => esc_html__('上書きする', GACHIREAI_TEXT_DOMAIN),
			'overwrite_no_label'    => esc_html__('上書きしない', GACHIREAI_TEXT_DOMAIN),
			'overwrite_yes_checked' => false,
			'overwrite_no_checked'  => true,
			'overwrite_note'        => esc_html__('「上書きする」を選ぶと空値も上書きします。「共通」から「サイト」へリストアした場合、共通に含まれない項目はすべて空値になります。', GACHIREAI_TEXT_DOMAIN),
			'restore_messages'      => $this->restore_messages(),
			'reset_title'         => esc_html__('初期化', GACHIREAI_TEXT_DOMAIN),
			'reset_description'   => $this->common_mode
				? esc_html__('共通設定（全サイト共通の ID・APIキー等）を初期状態に戻します。サイトの設定・投稿・メディアには触れません。', GACHIREAI_TEXT_DOMAIN)
				: esc_html__('このサイトのプラグインのデータ（設定・収集したレビュー・商品台帳など）を初期状態に戻します。WordPress の設定（サイト名など）・投稿・メディアには触れません。', GACHIREAI_TEXT_DOMAIN),
			'reset_action_url'    => esc_url(admin_url('admin-post.php')),
			'reset_hidden_fields' => $this->hidden_fields(self::ACTION_RESET, self::NONCE_RESET),
			'reset_button_label'  => esc_html__('初期化を実行', GACHIREAI_TEXT_DOMAIN),
			'reset_confirm_title' => esc_html__('初期化の前に確認してください', GACHIREAI_TEXT_DOMAIN),
			'reset_confirm_description' => $this->common_mode
				? esc_html__('共通設定を初期化します。この操作は取り消せません。実行すると、全サイト共通の ASP / AI / レビュー設定が初期状態に戻ります。', GACHIREAI_TEXT_DOMAIN)
				: esc_html__('このサイトのプラグインのデータをすべて初期化します。この操作は取り消せません。実行すると、サイト設定・収集したレビュー・商品台帳などが初期状態に戻ります（WordPress の設定・投稿・メディアは残ります）。', GACHIREAI_TEXT_DOMAIN),
			'reset_confirm_label' => esc_html__('リスクを理解しました', GACHIREAI_TEXT_DOMAIN),
			'reset_confirm_name'  => esc_attr(self::RESET_CONFIRM_FIELD),
			'reset_confirm_button' => esc_html__('初期化を実行', GACHIREAI_TEXT_DOMAIN),
			'reset_cancel_label'  => esc_html__('キャンセル', GACHIREAI_TEXT_DOMAIN),
			'reset_messages'      => $this->reset_messages(),
			'has_mapping' => '',
		);
		$payload = $this->restore_payload();
		if (null !== $payload && 'mapping' === $this->result()) {
			$model                = array_merge($model, $this->mapping_model($payload));
			$model['has_mapping'] = '1';
		}
		$model = array_merge($model, (array) apply_filters('gachireai_site_construction_model', array()));
		$model['maintenance_extra_sections'] = (string) apply_filters('gachireai_maintenance_sections', '', $model);
		return $model;
	}
	private function hidden_fields(string $action, string $nonce_action): array
	{
		$fields = array(
			array(
				'name'  => esc_attr('action'),
				'value' => esc_attr($action),
			),
			array(
				'name'  => esc_attr('_wpnonce'),
				'value' => esc_attr(wp_create_nonce($nonce_action)),
			),
		);
		if ($this->common_mode) {
			$fields[] = array(
				'name'  => esc_attr(self::COMMON_FIELD),
				'value' => '1',
			);
		}
		return $fields;
	}
	private function backup_sites_model(): array
	{
		$checked = ! is_multisite();
		$sites   = array();
		foreach ($this->site_entries() as $entry) {
			$sites[] = array(
				'value'   => esc_attr($entry['value']),
				'label'   => esc_html($entry['label']),
				'checked' => $checked,
			);
		}
		return $sites;
	}
	private function restore_messages(): array
	{
		$result = $this->result();
		if ('mapping' === $result) {
			return array(
				$this->message('success', esc_html__("バックアップを読み込みました。\nリストア先ごとにリストア元を選び、［リストア］を押してください。", GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('restored' === $result) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示のみ（state を変えない）。
			$applied = isset($_GET['applied']) ? absint(wp_unslash((string) $_GET['applied'])) : 0;
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示のみ（state を変えない）。
			$skipped = isset($_GET['skipped']) ? absint(wp_unslash((string) $_GET['skipped'])) : 0;
			return array(
				$this->message(
					'success',
					esc_html(
						sprintf(
							/* translators: 1: リストアしたサイト数 2: スキップしたサイト数 */
							__('リストアしました（%1$d 件／スキップ %2$d 件）。', GACHIREAI_TEXT_DOMAIN),
							$applied,
							$skipped
						)
					)
				),
			);
		}
		if ('upload_error' === $result) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示のみ（state を変えない）。
			$reason = isset($_GET[self::RESTORE_REASON_ARG]) ? sanitize_key(wp_unslash((string) $_GET[self::RESTORE_REASON_ARG])) : '';
			$messages = array(
				'no_file'       => esc_html__('バックアップファイルが選択されていません。JSON ファイルを選んでください。', GACHIREAI_TEXT_DOMAIN),
				'upload_failed' => esc_html__('ファイルのアップロードに失敗しました。少し待って、もう一度お試しください。', GACHIREAI_TEXT_DOMAIN),
				'upload_err_3'  => esc_html__('アップロードが途中で中断されました。通信環境を確認して、もう一度お試しください。', GACHIREAI_TEXT_DOMAIN),
				'upload_err_4'  => esc_html__('ファイルが選択されていません。JSON ファイルを選んでください。', GACHIREAI_TEXT_DOMAIN),
				'upload_err_6'  => esc_html__('サーバーの一時アップロードディレクトリ（upload_tmp_dir）が設定されていないか、存在しません。サーバー管理者に確認してください。', GACHIREAI_TEXT_DOMAIN),
				'upload_err_7'  => esc_html__('サーバーに一時ファイルを書き込めませんでした（書き込み権限を確認してください）。', GACHIREAI_TEXT_DOMAIN),
				'upload_err_8'  => esc_html__('PHP 拡張がアップロードを停止しました。', GACHIREAI_TEXT_DOMAIN),
				'too_large'     => esc_html__('ファイルが大きすぎます（上限 5MB）。', GACHIREAI_TEXT_DOMAIN),
				'no_temp'       => esc_html__('アップロードされたファイルを読み取れませんでした。もう一度お試しください。', GACHIREAI_TEXT_DOMAIN),
				'empty'         => esc_html__('アップロードされたファイルが空です。', GACHIREAI_TEXT_DOMAIN),
				'invalid_json'  => esc_html__('JSON として読み取れませんでした。ファイルが壊れていないか確認してください。', GACHIREAI_TEXT_DOMAIN),
				'wrong_plugin'  => esc_html__('当プラグイン（Gachi Review AI）のバックアップ JSON ではありません。', GACHIREAI_TEXT_DOMAIN),
				'empty_sites'   => esc_html__('バックアップに対象サイトの設定が含まれていません。サイトを選んで取り直してください。', GACHIREAI_TEXT_DOMAIN),
			);
			$text = isset($messages[$reason])
				? $messages[$reason]
				: esc_html__('バックアップファイルを読み込めませんでした。JSON 形式と内容を確認してください。', GACHIREAI_TEXT_DOMAIN);
			return array($this->message('error', $text));
		}
		if ('mapping_missing' === $result) {
			return array(
				$this->message('error', esc_html__("リストアの対象がありません。\nバックアップファイルを選び直してください。", GACHIREAI_TEXT_DOMAIN)),
			);
		}
		return array();
	}
	private function reset_messages(): array
	{
		$result = $this->result();
		if ('reset_done' === $result) {
			return array(
				$this->message(
					'success',
					$this->common_mode
						? esc_html__('共通設定を初期化しました。', GACHIREAI_TEXT_DOMAIN)
						: esc_html__('このサイトのデータを初期化しました。', GACHIREAI_TEXT_DOMAIN)
				),
			);
		}
		if ('reset_unconfirmed' === $result) {
			return array(
				$this->message(
					'error',
					esc_html__('「リスクを理解しました」にチェックを入れてから実行してください。', GACHIREAI_TEXT_DOMAIN)
				),
			);
		}
		return array();
	}
	private function mapping_model(array $payload): array
	{
		$sites   = isset($payload['sites']) && is_array($payload['sites']) ? $payload['sites'] : array();
		$sources = array();
		foreach ($sites as $blog_id => $entry) {
			$sources[] = array(
				'value' => esc_attr((string) $blog_id),
				'label' => esc_html($this->entry_label($entry, (string) $blog_id)),
			);
		}
		$destinations = array();
		if (is_multisite()) {
			$initial = isset($sites['0']) ? '0' : self::MAP_NONE;
			$options = array(
				array(
					'value'    => esc_attr(self::MAP_NONE),
					'label'    => esc_html__('リストアしない', GACHIREAI_TEXT_DOMAIN),
					'selected' => self::MAP_NONE === $initial,
				),
			);
			foreach ($sources as $source) {
				$options[] = array(
					'value'    => $source['value'],
					'label'    => $source['label'],
					'selected' => '0' === (string) $source['value'],
				);
			}
			$destinations[] = array(
				'dest_label' => esc_html__('共通設定', GACHIREAI_TEXT_DOMAIN),
				'field_name' => esc_attr(self::RESTORE_MAP_FIELD . '[0]'),
				'options'    => $options,
			);
		}
		foreach ($this->site_entries() as $entry) {
			$blog_id = (string) $entry['value'];
			$initial = isset($sites[$blog_id]) ? $blog_id : self::MAP_NONE;
			$options = array(
				array(
					'value'    => esc_attr(self::MAP_NONE),
					'label'    => esc_html__('リストアしない', GACHIREAI_TEXT_DOMAIN),
					'selected' => self::MAP_NONE === $initial,
				),
			);
			foreach ($sources as $source) {
				$options[] = array(
					'value'    => $source['value'],
					'label'    => $source['label'],
					'selected' => $source['value'] === esc_attr($initial),
				);
			}
			$destinations[] = array(
				'dest_label' => esc_html($entry['label']),
				'field_name' => esc_attr(self::RESTORE_MAP_FIELD . '[' . $blog_id . ']'),
				'options'    => $options,
			);
		}
		return array(
			'mapping_action_url'    => esc_url(admin_url('admin-post.php')),
			'mapping_hidden_fields' => $this->hidden_fields(self::ACTION_APPLY, self::NONCE_APPLY),
			'mapping_dest_label'    => esc_html__('リストア先', GACHIREAI_TEXT_DOMAIN),
			'mapping_source_label'  => esc_html__('リストア元', GACHIREAI_TEXT_DOMAIN),
			'mapping_destinations'  => $destinations,
			'mapping_note'          => esc_html(
				sprintf(
					/* translators: 1: バックアップの作成日時 2: アプリ版 3: サイト数 */
					__('バックアップ: %1$s（app %2$s・%3$d 件）', GACHIREAI_TEXT_DOMAIN),
					(string) ($payload['exported_at'] ?? ''),
					(string) ($payload['app_version'] ?? ''),
					count($sites)
				)
			),
			'mapping_button_label'  => esc_html__('リストア', GACHIREAI_TEXT_DOMAIN),
		);
	}
	private function entry_label($entry, string $fallback): string
	{
		if (is_array($entry) && isset($entry['label']) && is_scalar($entry['label'])) {
			$label = trim((string) $entry['label']);
			if ('' !== $label) {
				return $label;
			}
		}
		return $fallback;
	}
	private function export_payload(array $selected, bool $include_common = false): array
	{
		$sites      = array();
		$site_shape = array();
		foreach ($this->site_ids($selected) as $blog_id) {
			$snapshot                   = $this->site_snapshot($blog_id);
			$sites[(string) $blog_id] = $snapshot;
			if (isset($snapshot['settings']) && is_array($snapshot['settings'])) {
				foreach (array_keys($snapshot['settings']) as $key) {
					$site_shape[$key] = true;
				}
			}
		}
		$entries = array();
		if ($include_common) {
			$common = Common_Store::data();
			foreach (array_keys($site_shape) as $key) {
				if (! array_key_exists($key, $common)) {
					$common[$key] = array();
				}
			}
			$entries['0'] = array(
				'label'        => __('共通設定', GACHIREAI_TEXT_DOMAIN),
				'blogname'     => '',
				'settings'     => $common,
				'site_profile' => array(),
			);
		}
		foreach ($sites as $blog_id => $snapshot) {
			$entries[$blog_id] = $snapshot;
		}
		$payload = array(
			'plugin'         => self::FORMAT,
			'format_version' => self::FORMAT_VERSION,
			'app_version'    => GACHIREAI_APP_VERSION,
			'exported_at'    => gmdate('c'),
			'sites'          => $entries,
		);
		$license = apply_filters('gachireai_backup_extra', null);
		if (is_array($license)) {
			$payload['license'] = $license;
		}
		return $payload;
	}
	private function site_ids(array $selected): array
	{
		if (! is_multisite()) {
			return array(get_current_blog_id());
		}
		$existing = array_map('intval', get_sites(array('fields' => 'ids', 'number' => 0)));
		sort($existing);
		$ids = array_values(array_intersect(array_map('intval', $selected), $existing));
		sort($ids);
		return array() === $ids ? array(get_current_blog_id()) : $ids;
	}
	private function site_entries(): array
	{
		$ids = is_multisite()
			? array_map('intval', get_sites(array('fields' => 'ids', 'number' => 0)))
			: array(get_current_blog_id());
		sort($ids);
		$entries = array();
		foreach ($ids as $blog_id) {
			$entries[] = array(
				'value' => (string) $blog_id,
				'label' => $this->site_label($blog_id),
			);
		}
		return $entries;
	}
	private function site_label(int $blog_id): string
	{
		if (! is_multisite()) {
			return __('メインサイト', GACHIREAI_TEXT_DOMAIN);
		}
		$site = function_exists('get_site') ? get_site($blog_id) : null;
		if (! is_object($site)) {
			return (string) $blog_id;
		}
		$path = trim((string) ($site->path ?? ''), '/');
		if ('' !== $path) {
			return $path;
		}
		$domain = (string) ($site->domain ?? '');
		$main   = $this->main_domain();
		if ('' !== $main && $domain === $main) {
			return __('メインサイト', GACHIREAI_TEXT_DOMAIN);
		}
		if ('' !== $main && str_ends_with($domain, '.' . $main)) {
			return substr($domain, 0, -strlen('.' . $main));
		}
		return '' !== $domain ? $domain : (string) $blog_id;
	}
	private function main_domain(): string
	{
		if (! function_exists('get_main_site_id') || ! function_exists('get_site')) {
			return '';
		}
		$main = get_site((int) get_main_site_id());
		return is_object($main) ? (string) ($main->domain ?? '') : '';
	}
	private function site_snapshot(int $blog_id): array
	{
		$switched = false;
		if (is_multisite() && get_current_blog_id() !== $blog_id) {
			switch_to_blog($blog_id);
			$switched = true;
		}
		$settings = (new Settings())->all();
		$profile  = (new Site_Profile())->get();
		$blogname = (string) get_option('blogname', '');
		if ($switched) {
			restore_current_blog();
		}
		return array(
			'label'        => $this->site_label($blog_id),
			'blogname'     => $blogname,
			'settings'     => $settings,
			'site_profile' => $profile,
		);
	}
	private function reset_current_site(): void
	{
		$options = array(
			Settings::OPTION_KEY,
			'gachireai_site_profile',
			'gachireai_migrated_ec_to_scope',
			'gachi_site_profile',
		);
		foreach ($options as $option) {
			delete_option($option);
		}
		do_action('gachireai_settings_reset');
		wp_clear_scheduled_hook('gachireai_retention_cleanup');
		global $wpdb;
		if (! is_object($wpdb)) {
			return;
		}
		$table_suffixes = array(
			'gachireai_threads',
			'gachireai_comments',
			'gachireai_events',
			'gachireai_candidates',
			'gachireai_genres',
			'gachireai_products',
			'gachireai_prices',
			'gachi_threads',
			'gachi_comments',
			'gachi_events',
			'gachi_candidates',
		);
		foreach ($table_suffixes as $suffix) {
			$table = $wpdb->prefix . $suffix;
			$exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table)));
			if ((string) $table !== (string) $exists) {
				continue;
			}
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- テーブル名は固定文字列。
			$wpdb->query("TRUNCATE TABLE {$table}");
		}
	}
	private function reset_common(): void
	{
		Common_Store::clear();
	}
	private function result(): string
	{
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示のみ（state を変えない）。
		return isset($_GET[self::RESULT_ARG])
			? sanitize_key(wp_unslash((string) $_GET[self::RESULT_ARG]))
			: '';
	}
	private function restore_payload(): ?array
	{
		$payload = get_transient(self::PAYLOAD_TRANSIENT_PREFIX . get_current_user_id());
		return is_array($payload) ? $payload : null;
	}
	private function read_upload(): ?array
	{
		$this->upload_error_reason = '';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し元で検証済み。
		if (! isset($_FILES[self::RESTORE_FILE_FIELD]) || ! is_array($_FILES[self::RESTORE_FILE_FIELD])) {
			$this->upload_error_reason = 'no_file';
			return null;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は呼び出し元で検証済み。
		$file  = (array) $_FILES[self::RESTORE_FILE_FIELD];
		$error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
		if (UPLOAD_ERR_OK !== $error) {
			$this->upload_error_reason = (UPLOAD_ERR_INI_SIZE === $error || UPLOAD_ERR_FORM_SIZE === $error) ? 'too_large' : 'upload_err_' . $error;
			return null;
		}
		$tmp = isset($file['tmp_name']) ? (string) $file['tmp_name'] : '';
		if ('' === $tmp || ! is_readable($tmp)) {
			$this->upload_error_reason = 'no_temp';
			return null;
		}
		if (self::MAX_UPLOAD_BYTES < (int) ($file['size'] ?? 0)) {
			$this->upload_error_reason = 'too_large';
			return null;
		}
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- アップロードの一時ファイル。
		$raw = (string) file_get_contents($tmp);
		if ('' === $raw) {
			$this->upload_error_reason = 'empty';
			return null;
		}
		$data = json_decode($raw, true);
		if (! is_array($data)) {
			$this->upload_error_reason = 'invalid_json';
			return null;
		}
		$payload = $this->validate_payload($data);
		if (null === $payload) {
			$this->upload_error_reason = (self::FORMAT !== (string) ($data['plugin'] ?? '')) ? 'wrong_plugin' : 'empty_sites';
		}
		return $payload;
	}
	private function validate_payload(array $data): ?array
	{
		if (self::FORMAT !== (string) ($data['plugin'] ?? '')) {
			return null;
		}
		$sites = $data['sites'] ?? null;
		if (! is_array($sites) || array() === $sites) {
			return null;
		}
		$normalized = array();
		foreach ($sites as $blog_id => $entry) {
			$blog_id = (int) $blog_id;
			if (0 > $blog_id || ! is_array($entry)) {
				continue;
			}
			$normalized[(string) $blog_id] = array(
				'label'        => isset($entry['label']) && is_scalar($entry['label']) ? sanitize_text_field((string) $entry['label']) : (string) $blog_id,
				'blogname'     => isset($entry['blogname']) && is_scalar($entry['blogname']) ? sanitize_text_field((string) $entry['blogname']) : '',
				'settings'     => isset($entry['settings']) && is_array($entry['settings']) ? $this->sanitize_backup_tree($entry['settings']) : array(),
				'site_profile' => isset($entry['site_profile']) && is_array($entry['site_profile']) ? $this->sanitize_backup_tree($entry['site_profile']) : array(),
			);
		}
		if (array() === $normalized) {
			return null;
		}
		$license = isset($data['license']) && is_array($data['license']) ? $data['license'] : array();
		return array(
			'plugin'         => self::FORMAT,
			'format_version' => (int) ($data['format_version'] ?? 0),
			'app_version'    => isset($data['app_version']) && is_scalar($data['app_version']) ? (string) $data['app_version'] : '',
			'exported_at'    => isset($data['exported_at']) && is_scalar($data['exported_at']) ? (string) $data['exported_at'] : '',
			'license'        => array(
				'key'   => isset($license['key']) && is_scalar($license['key']) ? sanitize_text_field((string) $license['key']) : '',
				'cache' => isset($license['cache']) && is_array($license['cache']) ? $this->sanitize_backup_tree($license['cache']) : array(),
			),
			'sites'          => $normalized,
		);
	}
	private function sanitize_backup_tree(array $value): array
	{
		$out = array();
		foreach ($value as $key => $item) {
			if (is_array($item)) {
				$out[$key] = $this->sanitize_backup_tree($item);
			} elseif (is_string($item)) {
				$out[$key] = sanitize_textarea_field($item);
			} else {
				$out[$key] = $item;
			}
		}
		return $out;
	}
	private function apply_backup(array $payload, array $map, bool $overwrite = false): array
	{
		$sites = isset($payload['sites']) && is_array($payload['sites']) ? $payload['sites'] : array();
		$destinations = is_multisite()
			? array_map('intval', get_sites(array('fields' => 'ids', 'number' => 0)))
			: array(get_current_blog_id());
		sort($destinations);
		$destinations = array_map('strval', $destinations);
		if (is_multisite()) {
			$destinations[] = '0';
		}
		$applied = 0;
		$skipped = 0;
		foreach ($destinations as $dest_id) {
			$source = isset($map[(string) $dest_id]) && is_scalar($map[(string) $dest_id])
				? (string) $map[(string) $dest_id]
				: self::MAP_NONE;
			if (self::MAP_NONE === $source || '' === $source) {
				$skipped++;
				continue;
			}
			if (! isset($sites[$source]) || ! is_array($sites[$source])) {
				$skipped++;
				continue;
			}
			$entry = $sites[$source];
			$normalized = $this->normalize_site(
				isset($entry['settings']) && is_array($entry['settings']) ? $entry['settings'] : array(),
				isset($entry['site_profile']) && is_array($entry['site_profile']) ? $entry['site_profile'] : array()
			);
			if ('0' === (string) $dest_id) {
				$current_common = (new Common_Store())->all();
				$merged_common  = $this->merge_settings($current_common, $normalized['settings'], $overwrite);
				(new Common_Store())->replace_all($merged_common);
				$applied++;
				continue;
			}
			$dest_id  = (int) $dest_id;
			$switched = false;
			if (is_multisite() && get_current_blog_id() !== $dest_id) {
				switch_to_blog($dest_id);
				$switched = true;
			}
			$current = (new Settings())->all();
			$merged  = $this->merge_settings($current, $normalized['settings'], $overwrite);
			(new Settings())->replace_all($merged);
			if ('0' !== (string) $source) {
				(new Site_Profile())->save($normalized['site_profile']);
			}
			if ($switched) {
				restore_current_blog();
			}
			$applied++;
		}
		do_action('gachireai_restore_extra', $payload);
		$this->record_setting_save(__('バックアップのリストア', GACHIREAI_TEXT_DOMAIN));
		return array(
			'applied' => $applied,
			'skipped' => $skipped,
		);
	}
	private function merge_settings(array $dest, array $src, bool $overwrite): array
	{
		if ($overwrite) {
			return $src;
		}
		foreach ($src as $key => $value) {
			$current = $dest[$key] ?? null;
			if ($this->is_empty_setting($current)) {
				$dest[$key] = is_array($value)
					? $this->merge_settings(is_array($current) ? $current : array(), $value, false)
					: $value;
				continue;
			}
			if (is_array($current) && is_array($value)) {
				$dest[$key] = $this->merge_settings($current, $value, false);
			}
		}
		return $dest;
	}
	private function is_empty_setting($value): bool
	{
		return null === $value || '' === $value || (is_array($value) && array() === $value);
	}
	private function normalize_site(array $settings, array $profile): array
	{
		if (isset($settings['ec']) && is_array($settings['ec'])) {
			$ec = $settings['ec'];
			if (! isset($profile['scope']) || ! is_array($profile['scope'])) {
				$profile['scope'] = array();
			}
			foreach (array('category' => 'category', 'keywords' => 'products') as $from => $to) {
				$value = isset($ec[$from]) && is_scalar($ec[$from]) ? trim((string) $ec[$from]) : '';
				if ('' !== $value) {
					$profile['scope'][$to] = $value;
				}
				unset($ec[$from]);
			}
			$settings['ec'] = $ec;
		}
		$groups = array('reddit', 'fivech', 'youtube', 'hackernews', 'mastodon');
		$carry  = array();
		$gachi  = array();
		foreach ($groups as $group) {
			if (! isset($settings[$group]) || ! is_array($settings[$group])) {
				continue;
			}
			$enabled = isset($settings[$group]['enabled']) && is_scalar($settings[$group]['enabled'])
				? trim((string) $settings[$group]['enabled'])
				: '';
			if ('1' === $enabled) {
				$gachi[] = $group;
			}
			unset($settings[$group]['enabled']);
			foreach (array('retention', 'credit') as $key) {
				$value = isset($settings[$group][$key]) && is_scalar($settings[$group][$key])
					? trim((string) $settings[$group][$key])
					: '';
				if ('retention' === $key && 'permanent' === $value) {
					$value = (string) Source_Settings::DEFAULT_RETENTION_DAYS;
				}
				if ('' !== $value && ! isset($carry[$key])) {
					$carry[$key] = $value;
				}
				unset($settings[$group][$key]);
			}
			unset($settings[$group]['period'], $settings[$group]['show_credit']);
		}
		if (array() !== $carry) {
			if (! isset($settings[Source_Settings::GROUP]) || ! is_array($settings[Source_Settings::GROUP])) {
				$settings[Source_Settings::GROUP] = array();
			}
			$settings[Source_Settings::GROUP] = array_merge($carry, $settings[Source_Settings::GROUP]);
		}
		if (array() !== $gachi) {
			if (! isset($settings[Source_Settings::PARTNER_GROUP]) || ! is_array($settings[Source_Settings::PARTNER_GROUP])) {
				$settings[Source_Settings::PARTNER_GROUP] = array();
			}
			$current = isset($settings[Source_Settings::PARTNER_GROUP][Source_Settings::PARTNER_GACHI_KEY])
				&& is_scalar($settings[Source_Settings::PARTNER_GROUP][Source_Settings::PARTNER_GACHI_KEY])
				? trim((string) $settings[Source_Settings::PARTNER_GROUP][Source_Settings::PARTNER_GACHI_KEY])
				: '';
			if ('' === $current) {
				$settings[Source_Settings::PARTNER_GROUP][Source_Settings::PARTNER_GACHI_KEY] = implode(',', $gachi);
			}
		}
		if (isset($settings['article']) && is_array($settings['article'])) {
			unset($settings['article']['post_times']);
		}
		return array(
			'settings'     => $settings,
			'site_profile' => $profile,
		);
	}
}
