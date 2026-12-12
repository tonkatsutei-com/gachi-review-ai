<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Affiliate\Connection_Status;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Ec_Clients;
use Tonkatsutei\Gachi_Review_AI\Affiliate\Rakuten_Client;
use Tonkatsutei\Gachi_Review_AI\Common\Store as Common_Store;
use Tonkatsutei\Gachi_Review_AI\Ec\Genre_Catalog;
use Tonkatsutei\Gachi_Review_AI\Ec\Product_Selector;
use Tonkatsutei\Gachi_Review_AI\Image\Image_Clients;
use Tonkatsutei\Gachi_Review_AI\Policy\Features;
use Tonkatsutei\Gachi_Review_AI\Llm\Llm_Clients;
use Tonkatsutei\Gachi_Review_AI\Llm\Manager;
use Tonkatsutei\Gachi_Review_AI\Llm\Model_Catalog;
use Tonkatsutei\Gachi_Review_AI\Settings;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Profile;
final class Api_Affiliate extends Screen
{
	public const TAB_LLM = 'llm';
	public const TAB_ASP = 'asp';
	private const KEY_LLM     = 'llm';
	private const KEY_RAKUTEN = 'rakuten';
	private const KEY_AMAZON  = 'amazon';
	private const EXCLUSIVE_GROUP_AMAZON = 'amazon-backend';
	private const KEY_YAHOO   = 'yahoo';
	private const KEY_EC = 'ec';
	private const KEY_JEV = 'jev';
	private const KEY_IMAGE = 'image';
	private const ACTIONS = array(
		self::KEY_LLM     => 'save_llm',
		self::KEY_JEV     => 'save_jev',
		self::KEY_IMAGE   => 'save_image_ai',
		self::KEY_EC      => 'save_ec',
		self::KEY_RAKUTEN => 'save_rakuten',
		self::KEY_AMAZON  => 'save_amazon',
		self::KEY_YAHOO   => 'save_yahoo',
	);
	private const NONCE_ACTION = 'gachireai_save_settings';
	public const AJAX_ACTIONS = array(
		self::KEY_LLM     => 'gachireai_save_llm',
		self::KEY_JEV     => 'gachireai_save_jev',
		self::KEY_IMAGE   => 'gachireai_save_image_ai',
		self::KEY_EC      => 'gachireai_save_ec',
		self::KEY_RAKUTEN => 'gachireai_save_rakuten',
		self::KEY_AMAZON  => 'gachireai_save_amazon',
		self::KEY_YAHOO   => 'gachireai_save_yahoo',
	);
	private const ACTION_FIELD = 'gachireai_action';
	private const SAVED_ARG = 'gachireai_settings_saved';
	private const TESTED_ARG = 'gachireai_settings_tested';
	private const TEST_TRANSIENT_PREFIX = 'gachireai_api_test_';
	private const TEST_MESSAGE_MAX = 300;
	private const TEST_PROMPT = '「OK」とだけ返してください。';
	private const TEST_MAX_TOKENS = 1024;
	private const TEST_TIMEOUT = 30;
	private bool $use_common = false;
	public function render(): void
	{
		if (! current_user_can('manage_options')) {
			return;
		}
		$this->render_template('admin/api-affiliate', $this->model($this->current_tab()));
	}
	public function maybe_save(): void
	{
		if (wp_doing_ajax()) {
			return;
		}
		if (isset($_POST[self::COPY_FIELD])) {
			$copy = sanitize_key(wp_unslash((string) $_POST[self::COPY_FIELD]));
			if (is_multisite()
				&& in_array($copy, Settings::COMMON_GROUPS, true)
				&& array_key_exists($copy, self::ACTIONS)) {
				if (! current_user_can('manage_options')) {
					wp_die(
						esc_html__('この操作を行う権限がありません。', GACHIREAI_TEXT_DOMAIN),
						esc_html__('gachi-review-ai', GACHIREAI_TEXT_DOMAIN),
						array('response' => 403)
					);
				}
				check_admin_referer(self::NONCE_ACTION);
				$this->add_pending_copy($copy);
				wp_safe_redirect(Tabs::url($this->tab_of($copy)));
				exit;
			}
		}
		if (! isset($_POST[self::ACTION_FIELD])) {
			return;
		}
		$posted = sanitize_key(wp_unslash((string) $_POST[self::ACTION_FIELD]));
		$key    = array_search($posted, self::ACTIONS, true);
		if (! is_string($key)) {
			return;
		}
		if (! current_user_can('manage_options')) {
			wp_die(
				esc_html__('この操作を行う権限がありません。', GACHIREAI_TEXT_DOMAIN),
				esc_html__('gachi-review-ai', GACHIREAI_TEXT_DOMAIN),
				array('response' => 403)
			);
		}
		check_admin_referer(self::NONCE_ACTION);
		$result = $this->save_and_test($key);
		if ($result['saved']) {
			$this->record_setting_save(Tabs::label($this->tab_of($key)));
		}
		set_transient(
			self::TEST_TRANSIENT_PREFIX . get_current_user_id(),
			$result['test'],
			60
		);
		$args = array(self::TESTED_ARG => '1');
		if ($result['saved']) {
			$args[self::SAVED_ARG] = '1';
		}
		wp_safe_redirect(Tabs::url($this->tab_of($key), $args));
		exit;
	}
	private function save_and_test(string $key): array
	{
		if (in_array($key, array(self::KEY_AMAZON, self::KEY_YAHOO), true) && ! Ec_Clients::has($key)) {
			return array(
				'test'  => array(
					'type'    => 'error',
					'message' => __('この設定は保存できませんでした。', GACHIREAI_TEXT_DOMAIN),
				),
				'saved' => false,
			);
		}
		delete_transient( self::TEST_TRANSIENT_PREFIX . get_current_user_id() );
		$this->use_common = $this->apply_common_switch($key);
		if (self::KEY_LLM === $key) {
			return $this->finish_save($key, $this->save_llm_form());
		}
		$extra = Api_Extra_Clients::save($key, $this);
		if (null !== $extra) {
			return $this->finish_save($key, $extra);
		}
		if (in_array($key, array(self::KEY_JEV, self::KEY_IMAGE), true)) {
			return array(
				'test'  => array(
					'type'    => 'error',
					'message' => __('この設定は保存できませんでした。', GACHIREAI_TEXT_DOMAIN),
				),
				'saved' => false,
			);
		}
		if (self::KEY_EC === $key) {
			return $this->finish_save($key, $this->save_ec_form());
		}
		$settings = new Settings();
		$posted   = $this->posted($key);
		$current = $this->use_common
			? (array) ( new Common_Store() )->get($key, array())
			: (array) $settings->get($key, array());
		if (self::KEY_YAHOO === $key) {
			unset($current['affiliate_id']);
		}
		$source = $this->use_common ? $current : $posted;
		$clean  = $this->sanitize($key, $source, $current);
		if (self::KEY_AMAZON === $key) {
			$clean = $this->normalize_amazon_backend($clean);
		}
		$test  = $this->test($key, $clean, $source);
		$saved = ('error' !== $test['type']) && $this->is_implemented($key);
		if ($saved) {
			if (! $this->use_common) {
				$settings->set($key, array_merge($current, $clean));
			}
			if (! empty($test['connected'])) {
				Connection_Status::mark_verified($key, $settings);
			} else {
				Connection_Status::mark_unverified($key, $settings);
			}
		}
		return $this->finish_save(
			$key,
			array(
				'test'  => $test,
				'saved' => $saved,
			)
		);
	}
	private function finish_save(string $key, array $result): array {
		if (! empty($result['saved'])) {
			$this->clear_pending_copy($key);
		}
		return $result;
	}
	private function save_ec_form(): array
	{
		$settings = new Settings();
		$posted   = $this->posted(self::KEY_EC);
		$current  = (array) $settings->get(self::KEY_EC, array());
		$old_ec   = (string) ($current['ec'] ?? '');
		$clean    = $this->sanitize(self::KEY_EC, $posted, $current);
		$clean['selection'] = Product_Selector::normalize_selection(
			$this->current_ec(),
			(string) ($clean['selection'] ?? ''),
			$settings
		);
		$settings->set(self::KEY_EC, array_merge($current, $clean));
		$new_ec = (string) ($clean['ec'] ?? $old_ec);
		if ('' !== $new_ec && $old_ec !== $new_ec) {
			$notice = $this->ec_changed_category_notice($new_ec);
			if (null !== $notice) {
				return array(
					'test'  => $notice,
					'saved' => true,
				);
			}
		}
		return array(
			'test'  => array(
				'type'    => 'success',
				'message' => '',
			),
			'saved' => true,
		);
	}
	private function ec_changed_category_notice(string $ec): ?array
	{
		$scope = (new Site_Profile())->get_scope();
		$type  = (string) ($scope['site_type'] ?? Site_Profile::DEFAULT_SITE_TYPE);
		$text  = (string) ($scope['category'] ?? '');
		$foreign = array();
		if ('general' !== $type && '' !== trim($text)) {
			$foreign = (new Genre_Catalog())->foreign_entries($ec, $text);
		}
		if (! self::needs_ec_category_notice($type, $text, array() !== $foreign)) {
			return null;
		}
		return array(
			'type'    => 'warning',
			'message' => sprintf(
				/* translators: %s: 変更後のメインEC の表示名 */
				__('「サイト設定」>「取り扱い商品」>「カテゴリー」に、%s以外のカテゴリーが設定されています。', GACHIREAI_TEXT_DOMAIN),
				Product_Selector::ec_label($ec)
			),
			'links'   => array(
				array(
					'url'   => esc_url(Tabs::url(Tabs::TAB_SITE) . '#gachireai-section-scope'),
					'label' => esc_html__('🔗カテゴリー編集画面', GACHIREAI_TEXT_DOMAIN),
				),
			),
		);
	}
	private static function needs_ec_category_notice(string $site_type, string $category, bool $has_foreign): bool
	{
		if ('general' === $site_type) {
			return false;
		}
		if ('' === trim($category)) {
			return false;
		}
		return $has_foreign;
	}
	private function save_llm_form(): array
	{
		$settings  = new Settings();
		$posted    = $this->posted(self::KEY_LLM);
		$providers = Model_Catalog::providers();
		$common_store = $this->use_common ? new Common_Store() : null;
		$entries      = $common_store ? $common_store->llm_entries() : $settings->llm_entries();
		$current = array();
		foreach (array_keys($providers) as $provider) {
			$entry = (array) ($entries[$provider] ?? array());
			$current['api_key_' . $provider] = (string) ($entry['api_key'] ?? '');
			$current['model_' . $provider]   = (string) ($entry['model'] ?? '');
		}
		$source = $this->use_common ? $current : $posted;
		$clean  = $this->form(self::KEY_LLM)->sanitize($source, $current);
		foreach (array_keys($providers) as $provider) {
			$entry = array(
				'provider' => (string) $provider,
				'api_key'  => Settings::trim_secret((string) ($clean['api_key_' . $provider] ?? '')),
				'model'    => Settings::trim_secret((string) ($clean['model_' . $provider] ?? '')),
			);
			if ('' === $entry['api_key'] && '' === $entry['model']) {
				unset($entries[$provider]);
			} else {
				$entries[$provider] = $entry;
			}
		}
		$checked = $this->sanitize_llm_active($posted);
		$active  = (string) ( $common_store ? $common_store->get('llm.active', '') : $settings->get('llm.active', '') );
		if ('' !== $checked && isset($entries[$checked])) {
			$active = $checked;
		}
		if ('' === $active || ! isset($entries[$active]) || ! array_key_exists($active, $providers)) {
			$active = '';
			foreach (array_keys($providers) as $provider) {
				if (isset($entries[$provider]) && '' !== (string) ($entries[$provider]['api_key'] ?? '')) {
					$active = (string) $provider;
					break;
				}
			}
			if ('' === $active) {
				$first  = array_key_first($providers);
				$active = is_string($first) ? $first : '';
			}
		}
		$target_id = '' !== $checked ? $checked : $active;
		$target    = (array) ($entries[$target_id] ?? array());
		$test      = $this->test_llm(
			array(
				'provider' => $target_id,
				'api_key'  => (string) ($target['api_key'] ?? ''),
				'model'    => (string) ($target['model'] ?? ''),
			)
		);
		if ('error' === $test['type']) {
			return array(
				'test'  => $test,
				'saved' => false,
			);
		}
		if (! $this->use_common) {
			$settings->save_llm($entries, $active);
		}
		$connected = 'error' !== (string) $test['type'] && '' !== (string) ($target['api_key'] ?? '');
		$this->record_verified(self::KEY_LLM, $connected, $settings);
		return array(
			'test'  => $test,
			'saved' => true,
		);
	}
	private function record_verified(string $group, bool $connected, Settings $settings): void
	{
		if ($connected) {
			Connection_Status::mark_verified($group, $settings);
		} else {
			Connection_Status::mark_unverified($group, $settings);
		}
	}
	private function sanitize_llm_active(array $posted): string
	{
		$active = isset($posted['active']) && is_scalar($posted['active']) ? (string) $posted['active'] : '';
		return '' !== $active && array_key_exists($active, Model_Catalog::providers()) ? $active : '';
	}
	public function ajax_save_llm(): void
	{
		$this->ajax_save(self::KEY_LLM);
	}
	public function ajax_save_jev(): void
	{
		$this->ajax_save(self::KEY_JEV);
	}
	public function ajax_save_image(): void
	{
		$this->ajax_save(self::KEY_IMAGE);
	}
	public function ajax_save_rakuten(): void
	{
		$this->ajax_save(self::KEY_RAKUTEN);
	}
	public function ajax_save_amazon(): void
	{
		$this->ajax_save(self::KEY_AMAZON);
	}
	public function ajax_save_yahoo(): void
	{
		$this->ajax_save(self::KEY_YAHOO);
	}
	public function ajax_save_ec(): void
	{
		$this->ajax_save(self::KEY_EC);
	}
	private function ajax_save(string $key): void
	{
		$this->guard_ajax(self::NONCE_ACTION);
		$result = $this->save_and_test($key);
		if ($result['saved']) {
			$this->record_setting_save(Tabs::label($this->tab_of($key)));
		}
		$messages = array();
		if ('' !== trim((string) $result['test']['message'])) {
			$message              = $this->message((string) $result['test']['type'], esc_html((string) $result['test']['message']));
			$message['msg_links'] = (array) ($result['test']['links'] ?? array());
			$messages[]           = $message;
		}
		if (! $this->is_implemented($key)) {
			$footer = $messages;
		} elseif ($result['saved']) {
			$footer = array_merge(
				$messages,
				array($this->message('success', esc_html__('保存しました。', GACHIREAI_TEXT_DOMAIN)))
			);
		} else {
			$footer = array_merge(
				$messages,
				array($this->message('error', esc_html__('接続テストに失敗したため、保存しませんでした。', GACHIREAI_TEXT_DOMAIN)))
			);
		}
		$footer = $this->attach_contact_links($footer);
		$extra = array();
		if (self::TAB_ASP === $this->tab_of($key) && self::KEY_EC !== $key) {
			try {
				$extra['ec_form_html'] = $this->render_template_string(
					'admin/api-affiliate-form',
					$this->form_fields(self::KEY_EC)
				);
			} catch (\Throwable $e) {
				$extra['ec_form_html'] = '';
			}
		}
		$this->send_form_html(
			fn(): string => $this->render_template_string(
				'admin/api-affiliate-form',
				$this->form_fields($key, array(), $footer)
			),
			$extra
		);
	}
	private function attach_contact_links(array $messages): array
	{
		$email = 'info@tonkatsutei.com';
		foreach ($messages as $index => $message) {
			$text = (string) ($message['msg_text'] ?? '');
			if (! str_contains($text, $email)) {
				continue;
			}
			$messages[$index]['msg_text'] = trim(str_replace($email, '', $text));
			$messages[$index]['msg_links'] = array(
				array(
					'url'   => esc_url('mailto:' . $email),
					'label' => esc_html($email),
				),
			);
		}
		return $messages;
	}
	private function posted(string $key): array
	{
		return isset($_POST[$key]) && is_array($_POST[$key])
			? (array) wp_unslash($_POST[$key])
			: array();
	}
	private function sanitize(string $key, array $raw, array $current): array
	{
		return $this->form($key)->sanitize($raw, $current);
	}
	private function normalize_amazon_backend(array $clean): array
	{
		$free = ! empty($clean[Ec_Clients::AMAZON_USE_FREE_CREATORS]);
		if ($free && empty($clean[Ec_Clients::AMAZON_USE_CREATORS])) {
			$clean[Ec_Clients::AMAZON_USE_FREE_CREATORS] = '1';
			$clean[Ec_Clients::AMAZON_USE_CREATORS]           = '';
			return $clean;
		}
		$clean[Ec_Clients::AMAZON_USE_FREE_CREATORS] = '';
		$clean[Ec_Clients::AMAZON_USE_CREATORS]           = '1';
		return $clean;
	}
	private function test(string $key, array $values, array $posted = array()): array
	{
		$extra = Api_Extra_Clients::test($key, $values);
		if (null !== $extra) {
			return $extra;
		}
		if (in_array($key, array(self::KEY_JEV, self::KEY_IMAGE), true)) {
			return array(
				'type'    => 'warning',
				'message' => __('この設定は保存できませんでした。', GACHIREAI_TEXT_DOMAIN),
			);
		}
		switch ($key) {
			case self::KEY_RAKUTEN:
				return $this->test_rakuten($values);
			case self::KEY_AMAZON:
				return Ec_Clients::test( 'amazon', $values );
			case self::KEY_YAHOO:
				return $this->test_yahoo($values, $posted);
		}
		return $this->test_llm($values);
	}
	public function test_llm(array $llm): array
	{
		$api_key = (string) ($llm['api_key'] ?? '');
		if ('' === $api_key) {
			return array(
				'type'    => 'warning',
				'message' => __('API キーが未設定です。入力してから接続テストを実行してください。', GACHIREAI_TEXT_DOMAIN),
			);
		}
		try {
			$provider = Manager::provider($llm);
			$response = Manager::generate(
				$provider,
				__('接続テストです。', GACHIREAI_TEXT_DOMAIN),
				self::TEST_PROMPT,
				array(
					'temperature' => 0.0,
					'max_tokens'  => self::TEST_MAX_TOKENS,
					'timeout'     => self::TEST_TIMEOUT,
				)
			);
			$content = trim((string) ($response['content'] ?? ''));
			$finish  = (string) ($response['finish_reason'] ?? '');
			$model   = (string) ($llm['model'] ?? '');
			$model   = '' !== $model ? $model : __('既定モデル', GACHIREAI_TEXT_DOMAIN);
			if ('' === $content) {
				return array(
					'type'    => 'warning',
					'message' => sprintf(
						/* translators: 1: モデル名 2: 応答の終了理由（finish_reason） */
						__('接続は成功しましたが、応答本文が空でした（モデル: %1$s / finish_reason: %2$s）。推論モデルは推論にもトークンを使うため、モデルを変えるか max_tokens を増やしてください。', GACHIREAI_TEXT_DOMAIN),
						$model,
						'' !== $finish ? $finish : __('不明', GACHIREAI_TEXT_DOMAIN)
					),
				);
			}
			return array(
				'type'    => 'success',
				'message' => __('接続テストに成功しました。', GACHIREAI_TEXT_DOMAIN),
			);
		} catch (\Throwable $e) {
			return array(
				'type'    => 'error',
				'message' => sprintf(
					/* translators: %s: エラーメッセージ */
					__('接続テストに失敗しました: %s', GACHIREAI_TEXT_DOMAIN),
					$this->scrub($e->getMessage(), $api_key)
				),
			);
		}
	}
	private function scrub(string $message, string ...$secrets): string
	{
		foreach ($secrets as $secret) {
			if ('' !== $secret) {
				$message = str_replace($secret, '***', $message);
			}
		}
		return mb_substr(trim($message), 0, self::TEST_MESSAGE_MAX);
	}
	private function form_keys(string $tab): array
	{
		if (self::TAB_ASP === $tab) {
			$keys = array(self::KEY_EC, self::KEY_RAKUTEN);
			if (Ec_Clients::has(Product_Selector::EC_AMAZON)) {
				$keys[] = self::KEY_AMAZON;
			}
			if (Ec_Clients::has(Product_Selector::EC_YAHOO)) {
				$keys[] = self::KEY_YAHOO;
			}
			return $keys;
		}
		$keys = array(self::KEY_LLM);
		if (Llm_Clients::is_available(Llm_Clients::ROLE_JUDGE_CLIENT)) {
			$keys[] = self::KEY_JEV;
		}
		if (Image_Clients::is_available(Image_Clients::ROLE_MANAGER)) {
			$keys[] = self::KEY_IMAGE;
		}
		return $keys;
	}
	public static function llm_section_key(): string
	{
		return self::KEY_LLM;
	}
	private function tab_of(string $key): string
	{
		return in_array($key, array(self::KEY_EC, self::KEY_RAKUTEN, self::KEY_AMAZON, self::KEY_YAHOO), true)
			? self::TAB_ASP
			: self::TAB_LLM;
	}
	private function is_implemented(string $key): bool
	{
		return self::KEY_LLM === $key
			|| self::KEY_JEV === $key
			|| self::KEY_IMAGE === $key
			|| in_array($key, array(self::KEY_EC, self::KEY_RAKUTEN, self::KEY_AMAZON, self::KEY_YAHOO), true);
	}
	private function action(string $key): string
	{
		return (string) (self::ACTIONS[$key] ?? '');
	}
	private function ajax_action(string $key): string
	{
		return (string) (self::AJAX_ACTIONS[$key] ?? '');
	}
	private function secret_keys(string $key): array
	{
		$extra = Api_Extra_Clients::secret_keys($key);
		if (array() !== $extra) {
			return $extra;
		}
		if (self::KEY_LLM === $key) {
			$keys = array();
			foreach (array_keys(Model_Catalog::providers()) as $provider) {
				$keys[] = 'api_key_' . $provider;
			}
			return $keys;
		}
		if (self::KEY_RAKUTEN === $key) {
			return array('access_key');
		}
		if (self::KEY_AMAZON === $key) {
			return array(Ec_Clients::AMAZON_CLIENT_SECRET);
		}
		return array();
	}
	private function field_keys(string $key): array
	{
		$extra = Api_Extra_Clients::field_keys($key);
		if (array() !== $extra) {
			return $extra;
		}
		if (self::KEY_LLM === $key) {
			$keys = array('active');
			foreach (array_keys(Model_Catalog::providers()) as $provider) {
				$keys[] = 'api_key_' . $provider;
				$keys[] = 'model_' . $provider;
			}
			return $keys;
		}
		if (self::KEY_EC === $key) {
			return array('ec', 'selection');
		}
		if (self::KEY_RAKUTEN === $key) {
			return array('application_id', 'access_key', 'affiliate_id', 'site_url');
		}
		if (self::KEY_AMAZON === $key) {
			return array(
				Ec_Clients::AMAZON_USE_FREE_CREATORS,
				Ec_Clients::AMAZON_USE_CREATORS,
				Ec_Clients::AMAZON_CLIENT_ID,
				Ec_Clients::AMAZON_CLIENT_SECRET,
				Ec_Clients::AMAZON_VERSION,
				'partner_tag',
			);
		}
		if (self::KEY_YAHOO === $key) {
			return array('client_id', 'affiliate_code');
		}
		return array();
	}
	private function field_prefix(string $key): string
	{
		return $key;
	}
	private function stored_values(string $key, ?Settings $store = null): array
	{
		$settings = $store ?? new Settings();
		$extra = Api_Extra_Clients::stored_values($key, $settings);
		if (null !== $extra) {
			return $extra;
		}
		if (self::KEY_LLM === $key) {
			$entries = $settings->llm_entries();
			$values  = array('active' => $settings->active_llm_id());
			foreach (array_keys(Model_Catalog::providers()) as $provider) {
				$entry = (array) ($entries[$provider] ?? array());
				$values['api_key_' . $provider] = (string) ($entry['api_key'] ?? '');
				$values['model_' . $provider]   = (string) ($entry['model'] ?? '');
			}
			return $values;
		}
		if (self::KEY_EC === $key) {
			return array_merge((array) $settings->get(self::KEY_EC, array()), $this->posted(self::KEY_EC));
		}
		if (self::KEY_AMAZON === $key) {
			$values = (array) $settings->get($key, array());
			if (! isset($values[Ec_Clients::AMAZON_USE_FREE_CREATORS]) && ! isset($values[Ec_Clients::AMAZON_USE_CREATORS])) {
				$values[Ec_Clients::AMAZON_USE_FREE_CREATORS] = '1';
			}
			return $values;
		}
		return (array) $settings->get($key, array());
	}
	private function current_ec(): string
	{
		$posted = $this->posted(self::KEY_EC);
		$ec     = isset($posted['ec']) && is_scalar($posted['ec']) ? (string) $posted['ec'] : '';
		if ('' === $ec) {
			$ec = (string) (new Settings())->get(self::KEY_EC . '.ec', '');
		}
		$ec = Product_Selector::normalize_ec($ec);
		if (! Ec_Clients::has($ec)) {
			$ec = Product_Selector::EC_RAKUTEN;
		}
		return $ec;
	}
	private function current_tab(): string
	{
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示の切替のみ（state を変えない）。
		$tab = isset($_GET['tab']) ? sanitize_key(wp_unslash((string) $_GET['tab'])) : '';
		return in_array($tab, $this->tab_slugs(), true) ? $tab : self::TAB_LLM;
	}
	private function tab_slugs(): array
	{
		return array(self::TAB_LLM, self::TAB_ASP);
	}
	private function section_title(string $key): string
	{
		$extra = Api_Extra_Clients::title($key);
		if ('' !== $extra) {
			return $extra;
		}
		switch ($key) {
			case self::KEY_LLM:
				return __('文章生成AI', GACHIREAI_TEXT_DOMAIN);
			case self::KEY_EC:
				return __('メインEC', GACHIREAI_TEXT_DOMAIN);
			case self::KEY_RAKUTEN:
				return __('楽天市場', GACHIREAI_TEXT_DOMAIN);
			case self::KEY_AMAZON:
				return __('Amazon', GACHIREAI_TEXT_DOMAIN);
			case self::KEY_YAHOO:
				return __('Yahoo!ショッピング', GACHIREAI_TEXT_DOMAIN);
		}
		return '';
	}
	private function section_description(string $key): string
	{
		if (self::KEY_LLM === $key) {
			return __('記事の生成に使う文章生成AIの設定です。', GACHIREAI_TEXT_DOMAIN);
		}
		$extra = Api_Extra_Clients::description($key);
		if ('' !== $extra) {
			return $extra;
		}
		if (self::KEY_EC === $key) {
			return __('記事にする商品を選ぶ元の EC（ショッピングサイト）と、商品の選び方（優先順）を決めます。', GACHIREAI_TEXT_DOMAIN);
		}
		if (self::KEY_AMAZON === $key) {
			return __('Amazon の商品データの取得方法を選びます。', GACHIREAI_TEXT_DOMAIN);
		}
		if (self::KEY_YAHOO === $key) {
			return __("Yahoo!ショッピング の設定です。\n1キーあたりの利用上限の目安: 50,000リクエスト/日、1クエリー/秒", GACHIREAI_TEXT_DOMAIN);
		}
		return '';
	}
	private function model(string $tab): array
	{
		$forms      = array();
		$head_forms = array();
		foreach ($this->form_keys($tab) as $key) {
			$form = $this->form_fields($key);
			if (self::KEY_EC === $key) {
				$head_forms[] = $form;
				continue;
			}
			$forms[] = $form;
		}
		return array(
			'page_title'    => esc_html(Tabs::label($tab)),
			'notices'       => $this->notices($tab),
			'tabs'          => $this->tab_nav(),
			'head_forms'    => $head_forms,
			'forms'         => $forms,
		);
	}
	private function notices(string $tab): array
	{
		$notices = array();
		$status  = $this->status_notice($tab);
		if (null !== $status) {
			$notices[] = $status;
		}
		return $notices;
	}
	private function status_notice(string $tab): ?array
	{
		if (self::TAB_LLM === $tab) {
			$llm = (new Settings())->active_llm();
			if ('' === (string) $llm['api_key']) {
				return $this->notice(
					'warning',
					esc_html__('使用するAIの API キーが未設定です。', GACHIREAI_TEXT_DOMAIN)
				);
			}
			return null;
		}
		$selector = new Product_Selector();
		if (Product_Selector::AVAILABILITY_READY === $selector->availability()) {
			return null;
		}
		return $this->notice(
			'warning',
			sprintf(
				/* translators: %s: 選べない理由 */
				esc_html__('メインEC をまだ選べません: %s', GACHIREAI_TEXT_DOMAIN),
				esc_html($selector->unavailable_message())
			)
		);
	}
	private function form_fields(string $key, array $block_messages = array(), array $form_messages = array()): array
	{
		$values = $this->stored_values($key);
		if ($this->has_pending_copy($key)) {
			$values = array_replace($values, $this->stored_values($key, new Common_Store()));
		}
		return array(
			'form_action'    => esc_url(Tabs::url($this->tab_of($key))),
			'form_id'        => esc_attr('gachireai-form-' . $key),
			'hidden_fields'  => array(
				array(
					'name'  => esc_attr(self::ACTION_FIELD),
					'value' => esc_attr($this->action($key)),
				),
				array(
					'name'  => esc_attr('_wpnonce'),
					'value' => esc_attr(wp_create_nonce(self::NONCE_ACTION)),
				),
			),
			'sections'       => $this->sections($key, $values, $block_messages, $form_messages),
			'submit_label'   => '',
			'submit_action'  => '',
			'submit_testing' => false,
			'form_messages'  => array(),
		);
	}
	private function save_button(string $key): array
	{
		$btn_disabled = Api_Extra_Clients::is_disabled($key);
		return array(
			'btn_name'     => '',
			'btn_value'    => '',
			'btn_label'    => esc_html__('保存', GACHIREAI_TEXT_DOMAIN),
			'btn_primary'  => true,
			'btn_disabled' => $btn_disabled,
			'btn_title'    => '',
			'btn_action'   => esc_attr($this->ajax_action($key)),
			'btn_testing'  => $this->is_implemented($key) && self::KEY_EC !== $key,
		);
	}
	private function section_note(string $key): string
	{
		return Api_Extra_Clients::section_note($key);
	}
	private function common_disabled_overrides(string $key, array $keys, array $overrides): array
	{
		if (! is_multisite() || ! in_array($key, Settings::COMMON_GROUPS, true)) {
			return $overrides;
		}
		$use_common = (new Settings())->uses_common($key) && ! $this->has_pending_copy($key);
		foreach ($keys as $k) {
			$overrides[$k] = array_merge((array) ($overrides[$k] ?? array()), array('common_target' => $key));
			if ($use_common) {
				$overrides[$k] = array_merge((array) $overrides[$k], array('field_disabled' => true));
			}
		}
		return $overrides;
	}
	private function sections(string $key, array $values, array $block_messages, array $form_messages): array
	{
		if (Connection_Status::is_revoked($key)) {
			$form_messages[] = $this->message('warning', esc_html(Connection_Status::revocation_message()));
		}
		if (! $this->is_implemented($key)) {
			return array(
				array(
					'title'            => esc_html($this->section_title($key)),
					'description'      => esc_html__('この事業者は器のみです（設定項目は実装時に追加します）。', GACHIREAI_TEXT_DOMAIN),
					'section_key'      => esc_attr($key),
					'section_switch'   => $this->common_switch_model($key),
					'blocks'           => array(),
					'section_buttons'  => array($this->save_button($key)),
					'section_note'     => $this->section_note($key),
					'section_messages' => $form_messages,
				),
			);
		}
		$blocks = array();
		foreach ($this->block_definitions($key) as $block) {
			$blocks[] = array(
				'block_title'    => esc_html((string) ($block['title'] ?? '')),
				'fields'         => $this->form($key)->build_list(
					$this->display_values($key, $values),
					(array) ($block['keys'] ?? array()),
					$this->field_prefix($key),
					$this->common_disabled_overrides($key, (array) ($block['keys'] ?? array()), $this->secret_overrides($key, $values))
				),
				'block_buttons'  => array(),
				'block_messages' => $block_messages,
			);
		}
		return array(
			array(
				'title'            => esc_html($this->section_title($key)),
				'description'      => esc_html($this->section_description($key)),
				'section_key'      => esc_attr($key),
				'section_switch'   => $this->common_switch_model($key),
				'blocks'           => $blocks,
				'section_buttons'  => array($this->save_button($key)),
				'section_note'     => $this->section_note($key),
				'section_messages' => $form_messages,
			),
		);
	}
	private function block_definitions(string $key): array
	{
		if (self::KEY_AMAZON === $key) {
			return array(
				array(
					'title' => __('API設定', GACHIREAI_TEXT_DOMAIN),
					'keys'  => array(
						Ec_Clients::AMAZON_USE_FREE_CREATORS,
						Ec_Clients::AMAZON_USE_CREATORS,
						Ec_Clients::AMAZON_CLIENT_ID,
						Ec_Clients::AMAZON_CLIENT_SECRET,
						Ec_Clients::AMAZON_VERSION,
					),
				),
				array(
					'title' => __('アフィリエイト設定', GACHIREAI_TEXT_DOMAIN),
					'keys'  => array('partner_tag'),
				),
			);
		}
		return array(
			array(
				'title' => '',
				'keys'  => $this->field_keys($key),
			),
		);
	}
	private function display_values(string $key, array $values): array
	{
		if (self::KEY_AMAZON === $key) {
			$values[Ec_Clients::AMAZON_VERSION] = Ec_Clients::amazon_normalize_version();
		}
		return $values;
	}
	private function secret_overrides(string $key, array $values): array
	{
		return array();
	}
	private function test_rakuten(array $values): array
	{
		return (new Rakuten_Client())->test($values);
	}
	private function test_yahoo(array $values, array $posted = array()): array
	{
		return Ec_Clients::test( 'yahoo', $values, $posted );
	}
	private function definitions(string $key): array
	{
		if (in_array($key, array(self::KEY_AMAZON, self::KEY_YAHOO), true) && ! Ec_Clients::has($key)) {
			return array();
		}
		$extra = Api_Extra_Clients::definitions($key);
		if (array() !== $extra) {
			return $extra;
		}
		switch ($key) {
			case self::KEY_LLM:
				return $this->definitions_llm();
			case self::KEY_EC:
				return $this->definitions_ec();
			case self::KEY_RAKUTEN:
				return $this->definitions_rakuten();
			case self::KEY_AMAZON:
				return $this->definitions_amazon();
			case self::KEY_YAHOO:
				return $this->definitions_yahoo();
		}
		return array();
	}
	private function definitions_llm(): array
	{
		$providers   = Model_Catalog::providers();
		$definitions = array(
			'active' => array(
				'label'       => __('使用するAI', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'radio',
				'options'     => $providers,
				'driver'      => 'llm_provider',
				'description' => __('記事の生成に使うAIを選びます。', GACHIREAI_TEXT_DOMAIN),
			),
		);
		foreach (array_keys($providers) as $provider) {
			$provider = (string) $provider;
			$definitions['api_key_' . $provider] = array(
				'label'       => __('API キー', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'text',
				'max'         => 200,
				'description' => __('記事の生成に使う AI の API キーです。', GACHIREAI_TEXT_DOMAIN),
				'row_depends' => array(
					'on'     => 'llm_provider',
					'values' => array($provider),
				),
			);
			$definitions['model_' . $provider] = array(
				'label'       => __('モデル', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'datalist',
				'max'         => 100,
				'options'     => Model_Catalog::models($provider),
				'placeholder' => Model_Catalog::default_model($provider),
				'row_depends' => array(
					'on'     => 'llm_provider',
					'values' => array($provider),
				),
				'description' => sprintf(
					/* translators: %s: 既定モデル */
					__('空欄なら既定モデル（%s）を使います。', GACHIREAI_TEXT_DOMAIN),
					Model_Catalog::default_model($provider)
				),
			);
		}
		return $definitions;
	}
	private function definitions_ec(): array
	{
		$ec       = $this->current_ec();
		$settings = new Settings();
		$ec_options  = array();
		$ec_disabled = array();
		foreach (
			array(
				Product_Selector::EC_RAKUTEN => __('楽天市場', GACHIREAI_TEXT_DOMAIN),
				Product_Selector::EC_YAHOO   => __('Yahoo!ショッピング', GACHIREAI_TEXT_DOMAIN),
				Product_Selector::EC_AMAZON  => __('Amazon', GACHIREAI_TEXT_DOMAIN),
			) as $slug => $label
		) {
			if (! Features::capabilities()->can_use_ec($slug)) {
				if ( Features::capabilities()->is_free_distribution() ) {
					continue;
				}
				$ec_options[$slug] = Features::capabilities()->unavailable_ec_label($label);
				$ec_disabled[] = $slug;
				continue;
			}
			$state = Product_Selector::availability_of($slug, $settings);
			if (Product_Selector::AVAILABILITY_READY === $state) {
				$ec_options[$slug] = $label;
				continue;
			}
			if (Product_Selector::AVAILABILITY_UNSUPPORTED === $state) {
				$ec_options[$slug] = sprintf(
					/* translators: %s: EC の表示名 */
					__('%s（準備中）', GACHIREAI_TEXT_DOMAIN),
					$label
				);
			} elseif (Product_Selector::AVAILABILITY_MISSING_AFFILIATE === $state) {
				$ec_options[$slug] = sprintf(
					/* translators: %s: EC の表示名 */
					__('%s（アフィリエイトID/コード未設定）', GACHIREAI_TEXT_DOMAIN),
					$label
				);
			} elseif (Product_Selector::AVAILABILITY_MISSING_CONFIG === $state) {
				$ec_options[$slug] = sprintf(
					/* translators: %s: EC の表示名 */
					__('%s（APIキー未設定）', GACHIREAI_TEXT_DOMAIN),
					$label
				);
			} else {
				$ec_options[$slug] = sprintf(
					/* translators: %s: EC の表示名 */
					__('%s（未接続）', GACHIREAI_TEXT_DOMAIN),
					$label
				);
			}
			$ec_disabled[] = $slug;
		}
		$selection_options = array();
		$option_ec         = array();
		foreach (array(Product_Selector::EC_RAKUTEN, Product_Selector::EC_YAHOO, Product_Selector::EC_AMAZON) as $slug) {
			if (! Features::capabilities()->can_use_ec($slug)) {
				continue;
			}
			foreach (Product_Selector::selection_options($slug, $settings) as $value => $label) {
				$selection_options[(string) $value] = $label;
				$option_ec[(string) $value]         = $slug;
			}
		}
			$ec_descriptions = array(
				Product_Selector::EC_RAKUTEN => Product_Selector::selection_description(Product_Selector::EC_RAKUTEN, $settings),
			);
			if (Ec_Clients::has(Product_Selector::EC_YAHOO)) {
				$ec_descriptions[Product_Selector::EC_YAHOO] = Product_Selector::selection_description(Product_Selector::EC_YAHOO, $settings);
			}
			if (Ec_Clients::has(Product_Selector::EC_AMAZON)) {
				$ec_descriptions[Product_Selector::EC_AMAZON] = Product_Selector::selection_description(Product_Selector::EC_AMAZON, $settings);
			}
			return array(
				'ec'        => array(
					'label'       => __('メインEC', GACHIREAI_TEXT_DOMAIN),
					'type'        => 'radio',
					'options'     => $ec_options,
					'disabled'    => $ec_disabled,
					'default'     => Product_Selector::EC_RAKUTEN,
					'driver'      => 'ec',
					'description' => __('商品を選ぶ元にする EC です。', GACHIREAI_TEXT_DOMAIN),
				),
				'selection' => array(
					'label'           => __('商品の選び方', GACHIREAI_TEXT_DOMAIN),
					'type'            => 'radio',
					'options'         => $selection_options,
					'option_ec'       => $option_ec,
					'option_depends'  => 'ec',
					'default'         => Product_Selector::selection_default($ec, $settings),
					'ec_descriptions' => $ec_descriptions,
				),
			);
		}
	private function definitions_amazon(): array
	{
		$free_amzn_disabled = ! Ec_Clients::amazon_free_amzn_has_usable_service();
		$definitions = array(
			Ec_Clients::AMAZON_USE_FREE_CREATORS => array(
				'label'           => __('Free AMZN Creators API', GACHIREAI_TEXT_DOMAIN),
				'type'            => 'checkbox',
				'options'         => array('1' => __('使用する', GACHIREAI_TEXT_DOMAIN)),
				'exclusive'       => true,
				'exclusive_group' => self::EXCLUSIVE_GROUP_AMAZON,
				'disabled'        => $free_amzn_disabled ? array('1') : array(),
				'description'     => __('Amazon公式APIをまだ使えない方はこちらをご利用ください。先に連携サービスの設定が必要です。[AMZN]が付いているサービスを最低一つ有効にすることでチェックできるようになります。', GACHIREAI_TEXT_DOMAIN),
			),
			'partner_tag' => array(
				'label'       => __('パートナータグ（アソシエイトタグ）', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'text',
				'max'         => 100,
				'description' => __('アソシエイトのトラッキング ID（例: example-22）です。メインECに選ぶにも、検索ボタンを出すのにも必要です。※パートナータグの正しさは接続テストでは検証できません。', GACHIREAI_TEXT_DOMAIN),
			),
		);
		$definitions[Ec_Clients::AMAZON_USE_CREATORS] = array(
			'label'           => __('Creators API', GACHIREAI_TEXT_DOMAIN),
			'type'            => 'checkbox',
			'options'         => array('1' => __('使用する', GACHIREAI_TEXT_DOMAIN)),
			'exclusive'       => true,
			'exclusive_group' => self::EXCLUSIVE_GROUP_AMAZON,
			'description'     => __('Amazon公式API Creators API（旧 PA-API 5.0 の後継）を使います。', GACHIREAI_TEXT_DOMAIN),
		);
		$definitions[Ec_Clients::AMAZON_CLIENT_ID] = array(
			'label'       => __('Credential ID', GACHIREAI_TEXT_DOMAIN),
			'type'        => 'text',
			'max'         => 200,
			'description' => __('Amazon アソシエイトの「CreatorsAPI」タブで作成した資格情報の ID です。メインECに選ぶには（Credential Secret と合わせて）必要です。接続テストで正しさを検証できます。', GACHIREAI_TEXT_DOMAIN),
		);
		$definitions[Ec_Clients::AMAZON_CLIENT_SECRET] = array(
			'label'       => __('Credential Secret', GACHIREAI_TEXT_DOMAIN),
			'type'        => 'text',
			'max'         => 200,
			'description' => __('Credential ID と対になる秘密の値です。メインECに選ぶには（Credential ID と合わせて）必要です。接続テストで正しさを検証できます。', GACHIREAI_TEXT_DOMAIN),
		);
		$definitions[Ec_Clients::AMAZON_VERSION] = array(
			'label'       => __('Credential version', GACHIREAI_TEXT_DOMAIN),
			'type'        => 'select',
			'options'     => Ec_Clients::amazon_version_options(),
			'default'     => '3.3',
			'description' => __('資格情報の作成時に割り当てられた version です（Amazon.co.jp は 3.3 固定）。', GACHIREAI_TEXT_DOMAIN),
		);
		return $definitions;
	}
	private function definitions_yahoo(): array
	{
		return array(
			'client_id'    => array(
				'label'       => __('Client ID（アプリケーションID）', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'text',
				'max'         => 200,
				'description' => __('Yahoo!デベロッパーネットワークで発行した Client ID です（ショッピングAPI の利用権限が必要）。メインECに選ぶには（アフィリエイトコードと合わせて）必要です。接続テストで正しさを検証できます。', GACHIREAI_TEXT_DOMAIN),
			),
			'affiliate_code' => array(
				'label'       => __('アフィリエイトコード（バリューコマース）', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'textarea',
				'rows'        => 3,
				'max'         => 300,
				'normalize'   => static function ($value): string {
					return Ec_Clients::yahoo_extract_affiliate_url((string) $value);
				},
				'description' => __('バリューコマースの「自由テキストリンク」の HTML をそのまま貼り付けます。メインECに選ぶにも、検索ボタンを出すのにも必要です（sid 単体では動きません）。※アフィリエイトコードの正しさは接続テストでは検証できません（商品URLがアフィリエイトURLに置き換わるかまでは確認します）。', GACHIREAI_TEXT_DOMAIN),
			),
		);
	}
	private function definitions_rakuten(): array
	{
		return array(
			'application_id' => array(
				'label'       => __('アプリケーションID', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'text',
				'max'         => 100,
				'description' => __('楽天ウェブサービスのアプリケーションIDです。メインECに選ぶには（アクセスキーと合わせて）必要です。接続テストで正しさを検証できます。', GACHIREAI_TEXT_DOMAIN),
			),
			'access_key'     => array(
				'label'       => __('アクセスキー', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'text',
				'max'         => 200,
				'description' => __('楽天ウェブサービスのアクセスキーです。メインECに選ぶには（アプリケーションIDと合わせて）必要です。接続テストで正しさを検証できます。', GACHIREAI_TEXT_DOMAIN),
			),
			'affiliate_id'   => array(
				'label'       => __('アフィリエイトID', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'text',
				'max'         => 100,
				'description' => __('楽天アフィリエイトID です。メインECに選ぶにも、検索ボタンを出すのにも必要です。※アフィリエイトIDの正しさは接続テストでは検証できません。', GACHIREAI_TEXT_DOMAIN),
			),
			'site_url'       => array(
				'label'       => __('サイトURL（Referer / Origin）', GACHIREAI_TEXT_DOMAIN),
				'type'        => 'text',
				'max'         => 200,
				'placeholder' => __('例: https://example.com（空欄なら自サイトのURL）', GACHIREAI_TEXT_DOMAIN),
				'description' => __("楽天アプリの「許可されたWebサイト」に登録したドメインまたはURLです。\n空欄なら、このサイトのURLをセットします。", GACHIREAI_TEXT_DOMAIN),
			),
		);
	}
	private function form(string $key): Form
	{
		return new Form($this->definitions($key));
	}
	public function extra_posted(string $key): array
	{
		return $this->posted($key);
	}
	public function extra_form(string $key): Form
	{
		return $this->form($key);
	}
	public function extra_use_common(): bool
	{
		return $this->use_common;
	}
	public function extra_finish_save(string $key, array $result): array
	{
		return $this->finish_save($key, $result);
	}
	public function extra_record_verified(string $group, bool $connected, Settings $settings): void
	{
		$this->record_verified($group, $connected, $settings);
	}
}
