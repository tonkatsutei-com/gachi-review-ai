<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Admin\Common_Tabs;
use Tonkatsutei\Gachi_Review_AI\Admin\Maintenance;
use Tonkatsutei\Gachi_Review_AI\Admin\Screen;
use Tonkatsutei\Gachi_Review_AI\Admin\Tabs;
use Tonkatsutei\Gachi_Review_AI\License\Status;
use Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks\Network_Setup;
use Tonkatsutei\Gachi_Review_AI\Pro\Plugin_Hooks\Sister_Sites;
use Tonkatsutei\Gachi_Review_AI\SiteProfile\Site_Profile;
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
final class Site_Construction extends Screen
{
	public const RESULT_ARG = 'gachireai_maintenance_result';
	private const COMMON_FIELD = 'gachireai_common_mode';
	public static function render_section( array $model ): void
	{
		try {
			$html = ( new Php_Renderer() )->render( 'admin/partials/maintenance-network', $model );
		} catch ( \RuntimeException $e ) {
			return;
		}
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートが HTML を出力し、値は PHP 側でエスケープ済み。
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
	private function result(): string
	{
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示のみ（state を変えない）。
		return isset($_GET[self::RESULT_ARG])
			? sanitize_key(wp_unslash((string) $_GET[self::RESULT_ARG]))
			: '';
	}
	public const ACTION_NETWORK = 'gachireai_maintenance_network';
	private const NONCE_NETWORK = 'gachireai_maintenance_network';
	private const NETWORK_STEP_FIELD = 'gachireai_network_step';
	private const NETWORK_CONFIRM_FIELD = 'gachireai_network_confirm';
	private const NETWORK_SUBDOMAIN_FIELD = 'gachireai_network_subdomain';
	private const NETWORK_ERROR_TRANSIENT = 'gachireai_network_error_';
	private const NETWORK_SECTION_ANCHOR = 'gachireai-section-network';
	public const ACTION_INSTALL_PLUGIN = 'gachireai_maintenance_install_plugin';
	private const NONCE_INSTALL_PLUGIN = 'gachireai_maintenance_install_plugin';
	private const INSTALL_PLUGIN_FIELD = 'gachireai_install_plugin';
	private const PLUGIN_ERROR_TRANSIENT = 'gachireai_plugin_error_';
	public const ACTION_WP_SETTINGS = 'gachireai_maintenance_wp_settings';
	private const NONCE_WP_SETTINGS = 'gachireai_maintenance_wp_settings';
	private const WP_SETTINGS_ERROR_TRANSIENT = 'gachireai_wp_settings_error_';
	public const ACTION_INSTALL_THEME = 'gachireai_maintenance_install_theme';
	private const NONCE_INSTALL_THEME = 'gachireai_maintenance_install_theme';
	private const THEME_ERROR_TRANSIENT = 'gachireai_theme_error_';
	public const ACTION_THEME_SETTINGS = 'gachireai_maintenance_theme_settings';
	private const NONCE_THEME_SETTINGS = 'gachireai_maintenance_theme_settings';
	private const THEME_SETTINGS_ERROR_TRANSIENT = 'gachireai_theme_settings_error_';
	public function handle_network_setup(): void
	{
		$this->require_manager(self::NONCE_NETWORK);
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は require_manager で検証済み。
		$confirmed = isset($_POST[self::NETWORK_CONFIRM_FIELD])
			&& '1' === sanitize_key(wp_unslash((string) $_POST[self::NETWORK_CONFIRM_FIELD]));
		if (! $confirmed) {
			$this->redirect('network_unconfirmed', array(), self::NETWORK_SECTION_ANCHOR);
		}
		if (! Status::capabilities()->can_use_multisite()) {
			$this->redirect('network_not_pro', array(), self::NETWORK_SECTION_ANCHOR);
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は require_manager で検証済み。
		$step = isset($_POST[self::NETWORK_STEP_FIELD])
			? sanitize_key(wp_unslash((string) $_POST[self::NETWORK_STEP_FIELD]))
			: '';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は require_manager で検証済み。
		$subdomain = isset($_POST[self::NETWORK_SUBDOMAIN_FIELD])
			&& '1' === sanitize_key(wp_unslash((string) $_POST[self::NETWORK_SUBDOMAIN_FIELD]));
		$setup  = new Network_Setup();
		$result = 'network_error';
		if ('allow' === $step || 'apply' === $step) {
			if (! $subdomain && $setup->subdirectory_disallowed()) {
				set_transient(
					self::NETWORK_ERROR_TRANSIENT . get_current_user_id(),
					esc_html__('このサイトには公開から1か月以上経過した投稿があるため、サブディレクトリ型は選択できません。サブドメイン型を選んでください。', GACHIREAI_TEXT_DOMAIN),
					300
				);
				$this->redirect('network_error', array(), self::NETWORK_SECTION_ANCHOR);
			}
			try {
				$setup->record_and_deactivate_plugins();
				$setup->write_allow_multisite();
				$setup->create_network($subdomain);
				$setup->write_constants_and_htaccess();
				$result = 'network_done';
			} catch (\Throwable $e) {
				$setup->restore_deactivated_plugins();
				set_transient(
					self::NETWORK_ERROR_TRANSIENT . get_current_user_id(),
					mb_substr(trim($e->getMessage()), 0, 500),
					300
				);
			}
		} else {
			set_transient(
				self::NETWORK_ERROR_TRANSIENT . get_current_user_id(),
				esc_html__('手順の指定が不正です。', GACHIREAI_TEXT_DOMAIN),
				300
			);
		}
		$this->redirect($result, array(), self::NETWORK_SECTION_ANCHOR);
	}
	public function handle_install_plugin(): void
	{
		$this->require_manager(self::NONCE_INSTALL_PLUGIN);
		if (! current_user_can('install_plugins')) {
			$this->redirect('plugin_no_permission');
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce は require_manager で検証済み。
		$slug = isset($_POST[self::INSTALL_PLUGIN_FIELD])
			? sanitize_key(wp_unslash((string) $_POST[self::INSTALL_PLUGIN_FIELD]))
			: '';
		$definitions = $this->plugin_definitions();
		if (! isset($definitions[$slug])) {
			$this->redirect('plugin_invalid');
		}
		$result = 'plugin_error';
		try {
			$plugin_file = $this->install_and_activate_plugin($definitions[$slug]);
			$this->enable_plugin_auto_update($plugin_file);
			$updated = $this->update_plugin_if_available($plugin_file);
			$this->record_setting_save(
				sprintf(
					/* translators: %s: プラグイン名 */
					$updated
						/* translators: the placeholders in this string are replaced with values. */
						? __('「%s」のインストール・更新', GACHIREAI_TEXT_DOMAIN)
						/* translators: the placeholders in this string are replaced with values. */
						: __('「%s」のインストール', GACHIREAI_TEXT_DOMAIN),
					$definitions[$slug]['name']
				)
			);
			$result = $updated ? 'plugin_updated' : 'plugin_done';
		} catch (\Throwable $e) {
			set_transient(
				self::PLUGIN_ERROR_TRANSIENT . get_current_user_id(),
				mb_substr(trim($e->getMessage()), 0, 500),
				300
			);
		}
		$this->redirect($result, array('plugin' => $slug));
	}
	public function handle_wp_settings(): void
	{
		$this->require_manager(self::NONCE_WP_SETTINGS);
		if ($this->is_common_request()) {
			$this->redirect('wp_settings_unavailable');
		}
		try {
			$this->apply_wp_settings();
			$this->record_setting_save(__('WordPress設定', GACHIREAI_TEXT_DOMAIN));
			$this->redirect('wp_settings_done');
		} catch (\Throwable $e) {
			set_transient(
				self::WP_SETTINGS_ERROR_TRANSIENT . get_current_user_id(),
				mb_substr(trim($e->getMessage()), 0, 500),
				300
			);
			$this->redirect('wp_settings_error');
		}
	}
	public function handle_install_theme(): void
	{
		$this->require_manager(self::NONCE_INSTALL_THEME);
		if (! current_user_can('install_themes') || ! current_user_can('switch_themes')) {
			$this->redirect('theme_no_permission');
		}
		$result = 'theme_error';
		try {
			if ($this->is_cocoon_active()) {
				$this->redirect('theme_already_active');
			}
			$this->install_and_activate_theme();
			$updated = $this->update_theme_if_available();
			$this->record_setting_save(
				$updated
					? __('推奨テーマ（Cocoon）のインストール・更新', GACHIREAI_TEXT_DOMAIN)
					: __('推奨テーマ（Cocoon）のインストール', GACHIREAI_TEXT_DOMAIN)
			);
			$result = $updated ? 'theme_updated' : 'theme_done';
		} catch (\Throwable $e) {
			set_transient(
				self::THEME_ERROR_TRANSIENT . get_current_user_id(),
				mb_substr(trim($e->getMessage()), 0, 500),
				300
			);
		}
		$this->redirect($result);
	}
	public function handle_theme_settings(): void
	{
		$this->require_manager(self::NONCE_THEME_SETTINGS);
		if ($this->is_common_request()) {
			$this->redirect('theme_settings_unavailable');
		}
		try {
			$this->apply_theme_settings();
			$this->record_setting_save(__('推奨テーマ（Cocoon）の推奨設定', GACHIREAI_TEXT_DOMAIN));
			$this->redirect('theme_settings_done');
		} catch (\Throwable $e) {
			set_transient(
				self::THEME_SETTINGS_ERROR_TRANSIENT . get_current_user_id(),
				mb_substr(trim($e->getMessage()), 0, 500),
				300
			);
			$this->redirect('theme_settings_error');
		}
	}
	public function apply_wp_settings(): void
	{
		if (! in_array('ja', get_available_languages(), true)) {
			if (! function_exists('wp_download_language_pack')) {
				require_once ABSPATH . 'wp-admin/includes/translation-install.php';
			}
			require_once ABSPATH . 'wp-admin/includes/file.php'; 
			if (function_exists('wp_download_language_pack')) {
				wp_download_language_pack('ja');
			}
		}
		update_option('WPLANG', 'ja');
		update_option('timezone_string', 'Asia/Tokyo');
		update_option('date_format', 'Y年n月j日');
		update_option('time_format', 'g:i A');
		update_option('start_of_week', 1);
		update_option('blog_public', 1);
		update_option('default_pingback_flag', 0);
		update_option('default_ping_status', 'closed');
		update_option('default_comment_status', 'closed');
		update_option('require_name_email', 1);
		update_option('comment_registration', 1);
		update_option('comments_notify', 0);
		update_option('moderation_notify', 0);
		update_option('comment_moderation', 1);
		update_option('comment_previously_approved', 0);
		update_option('permalink_structure', $this->permalink_structure());
		flush_rewrite_rules();
		Sister_Sites::ensure_installed();
	}
	private function permalink_structure(): string
	{
		return is_multisite() ? '/blog/%postname%/' : '/%postname%/';
	}
	public function apply_theme_settings(): void
	{
		set_theme_mod('all_thumbnail_visible', 1);
		set_theme_mod('facebook_ogp_enable', 0);
		$top_eyecatch_url = $this->top_eyecatch_url();
		if ('' !== $top_eyecatch_url) {
			set_theme_mod('ogp_home_image_url', $top_eyecatch_url);
		}
		set_theme_mod('analytics_admin_include', 0);
		set_theme_mod('single_comment_visible', 0);
		set_theme_mod('page_comment_visible', 0);
		set_theme_mod('eyecatch_visible', 0);
		set_theme_mod('auto_post_thumbnail_enable', 0);
		if ('' !== $top_eyecatch_url) {
			set_theme_mod('no_image_url', $top_eyecatch_url);
		}
		set_theme_mod('admin_list_author_visible', 0);
		set_theme_mod('admin_list_comments_visible', 0);
		set_theme_mod('admin_list_post_id_visible', 0);
		set_theme_mod('admin_list_word_count_visible', 0);
		set_theme_mod('admin_list_memo_visible', 0);
		set_theme_mod('featured_image_from_title_enable', 0);
	}
	private function top_eyecatch_url(): string
	{
		$site_images = (new Site_Profile())->get_site_images();
		$id          = isset($site_images['top_eyecatch']) && is_scalar($site_images['top_eyecatch'])
			? absint((string) $site_images['top_eyecatch'])
			: 0;
		if (0 < $id) {
			$base_id  = (int) get_post_meta($id, '_gachireai_image_base_attachment_id', true);
			$image_id = 0 < $base_id ? $base_id : $id;
			$url      = wp_get_attachment_image_url($image_id, 'full');
			if (is_string($url) && '' !== $url) {
				return $url;
			}
		}
		return '';
	}
	public function is_cocoon_active(): bool
	{
		return 0 === strpos(get_stylesheet(), 'cocoon')
			|| 0 === strpos(get_template(), 'cocoon');
	}
	public function install_and_activate_plugin(array $definition): string
	{
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		if (file_exists(ABSPATH . 'wp-admin/includes/class-automatic-upgrader-skin.php')) {
			require_once ABSPATH . 'wp-admin/includes/class-automatic-upgrader-skin.php';
		}
		$plugin_file = $this->find_plugin_file($definition);
		if ('' === $plugin_file) {
			$skin = class_exists('\Automatic_Upgrader_Skin')
				? new \Automatic_Upgrader_Skin()
				: new \WP_Upgrader_Skin();
			$upgrader  = new \Plugin_Upgrader($skin);
			$installed = $upgrader->install($definition['zip']);
			if (is_wp_error($installed)) {
				throw new \RuntimeException($installed->get_error_message());
			}
			if (true !== $installed) {
				throw new \RuntimeException(esc_html__('プラグインをインストールできませんでした。', GACHIREAI_TEXT_DOMAIN));
			}
			$errors = method_exists($skin, 'get_errors') ? $skin->get_errors() : null;
			if ($errors instanceof \WP_Error && $errors->has_errors()) {
				throw new \RuntimeException($errors->get_error_message());
			}
			$plugin_file = $upgrader->plugin_info();
			if (! is_string($plugin_file) || '' === $plugin_file) {
				throw new \RuntimeException(esc_html__('インストールしたプラグインのメインファイルを特定できませんでした。', GACHIREAI_TEXT_DOMAIN));
			}
		}
		$is_active = is_plugin_active($plugin_file)
			|| (is_multisite() && is_plugin_active_for_network($plugin_file));
		if (! $is_active) {
			$activated = activate_plugin($plugin_file, '', is_multisite(), false);
			if (is_wp_error($activated)) {
				throw new \RuntimeException($activated->get_error_message());
			}
		}
		return $plugin_file;
	}
	public function enable_plugin_auto_update(string $plugin_file): void
	{
		$basename     = plugin_basename($plugin_file);
		$auto_updates = (array) get_site_option('auto_update_plugins', array());
		if (in_array($basename, $auto_updates, true)) {
			return;
		}
		$auto_updates[] = $basename;
		update_site_option('auto_update_plugins', array_values(array_unique($auto_updates)));
	}
	public function update_plugin_if_available(string $plugin_file): bool
	{
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		require_once ABSPATH . 'wp-admin/includes/update.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		if (file_exists(ABSPATH . 'wp-admin/includes/class-automatic-upgrader-skin.php')) {
			require_once ABSPATH . 'wp-admin/includes/class-automatic-upgrader-skin.php';
		}
		delete_site_transient('update_plugins');
		wp_update_plugins();
		$current = get_site_transient('update_plugins');
		if (! is_object($current) || ! isset($current->response[$plugin_file])) {
			return false;
		}
		$skin = class_exists('\Automatic_Upgrader_Skin')
			? new \Automatic_Upgrader_Skin()
			: new \WP_Upgrader_Skin();
		$upgrader = new \Plugin_Upgrader($skin);
		$updated  = $upgrader->upgrade($plugin_file);
		if (is_wp_error($updated)) {
			throw new \RuntimeException($updated->get_error_message());
		}
		if (true !== $updated) {
			throw new \RuntimeException(esc_html__('プラグインを更新できませんでした。', GACHIREAI_TEXT_DOMAIN));
		}
		$is_active = is_plugin_active($plugin_file)
			|| (is_multisite() && is_plugin_active_for_network($plugin_file));
		if (! $is_active) {
			$activated = activate_plugin($plugin_file, '', is_multisite(), false);
			if (is_wp_error($activated)) {
				throw new \RuntimeException($activated->get_error_message());
			}
		}
		return true;
	}
	public function install_and_activate_theme(): void
	{
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/theme.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		if (file_exists(ABSPATH . 'wp-admin/includes/class-automatic-upgrader-skin.php')) {
			require_once ABSPATH . 'wp-admin/includes/class-automatic-upgrader-skin.php';
		}
		foreach ($this->theme_definitions() as $definition) {
			if ($this->theme_exists($definition['stylesheet'])) {
				continue;
			}
			$skin = class_exists('\Automatic_Upgrader_Skin')
				? new \Automatic_Upgrader_Skin()
				: new \WP_Upgrader_Skin();
			$upgrader  = new \Theme_Upgrader($skin);
			$installed = $upgrader->install($definition['zip']);
			if (is_wp_error($installed)) {
				throw new \RuntimeException($installed->get_error_message());
			}
			if (true !== $installed) {
				throw new \RuntimeException(
					sprintf(
						/* translators: %s: テーマ名 */
						esc_html__('「%s」をインストールできませんでした。', GACHIREAI_TEXT_DOMAIN),
						$definition['name']
					)
				);
			}
			$errors = method_exists($skin, 'get_errors') ? $skin->get_errors() : null;
			if ($errors instanceof \WP_Error && $errors->has_errors()) {
				throw new \RuntimeException($errors->get_error_message());
			}
		}
		if ($this->theme_exists('cocoon-child-master') && 'cocoon-child-master' !== get_stylesheet()) {
			switch_theme('cocoon-child-master');
		}
	}
	private function theme_exists(string $stylesheet): bool
	{
		if (! function_exists('wp_get_theme')) {
			require_once ABSPATH . 'wp-admin/includes/theme.php';
		}
		return wp_get_theme($stylesheet)->exists();
	}
	private function theme_definitions(): array
	{
		return array(
			array(
				'name'       => 'Cocoon',
				'zip'        => 'https://wp-cocoon.com/download/8442/',
				'stylesheet' => 'cocoon-master',
			),
			array(
				'name'       => 'Cocoon Child',
				'zip'        => 'https://wp-cocoon.com/download/726/',
				'stylesheet' => 'cocoon-child-master',
			),
		);
	}
	public function update_theme_if_available(): bool
	{
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/theme.php';
		require_once ABSPATH . 'wp-admin/includes/update.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		if (file_exists(ABSPATH . 'wp-admin/includes/class-automatic-upgrader-skin.php')) {
			require_once ABSPATH . 'wp-admin/includes/class-automatic-upgrader-skin.php';
		}
		delete_site_transient('update_themes');
		wp_update_themes();
		$current = get_site_transient('update_themes');
		$themes  = is_object($current) && isset($current->response) && is_array($current->response)
			? $current->response
			: array();
		$updated = false;
		foreach ($this->theme_definitions() as $definition) {
			$stylesheet = $definition['stylesheet'];
			if (! isset($themes[$stylesheet])) {
				continue;
			}
			$skin = class_exists('\Automatic_Upgrader_Skin')
				? new \Automatic_Upgrader_Skin()
				: new \WP_Upgrader_Skin();
			$upgrader = new \Theme_Upgrader($skin);
			$result   = $upgrader->upgrade($stylesheet);
			if (is_wp_error($result)) {
				throw new \RuntimeException($result->get_error_message());
			}
			if (true !== $result) {
				throw new \RuntimeException(
					sprintf(
						/* translators: %s: テーマ名 */
						esc_html__('「%s」を更新できませんでした。', GACHIREAI_TEXT_DOMAIN),
						$definition['name']
					)
				);
			}
			$updated = true;
		}
		if ($this->theme_exists('cocoon-child-master') && 'cocoon-child-master' !== get_stylesheet()) {
			switch_theme('cocoon-child-master');
		}
		return $updated;
	}
	private function recommended_plugins_model(): array
	{
		$groups = array(
			'tonkatsutei' => array(
				'group_title' => esc_html__('ton活亭の無料プラグイン', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(),
			),
			'external'    => array(
				'group_title' => esc_html__('社外製のプラグイン', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(),
			),
		);
		foreach ($this->plugin_definitions() as $definition) {
			$group = 'tonkatsutei' === $definition['group'] ? 'tonkatsutei' : 'external';
			$state = $this->plugin_state($definition);
			$groups[$group]['items'][] = array(
				'item_slug'        => esc_attr($definition['slug']),
				'item_name'        => esc_html($definition['name']),
				'item_description' => esc_html($definition['description']),
				'item_state_label' => esc_html($this->plugin_state_label($state)),
			);
		}
		$groups = array_values(
			array_filter(
				$groups,
				static function (array $group): bool {
					return array() !== $group['items'];
				}
			)
		);
		return array(
			'recommended_plugins_title'         => esc_html__('推奨プラグイン', GACHIREAI_TEXT_DOMAIN),
			'recommended_plugins_description'   => esc_html__('当プラグインと組み合わせて使うことを推奨するプラグインです。［インストール］を押すと、インストール・有効化・自動更新の有効化・更新チェック（更新があれば更新）をまとめて行います（マルチサイトではサイトネットワークで有効化します）。', GACHIREAI_TEXT_DOMAIN),
			'recommended_plugins_action_url'    => esc_url(admin_url('admin-post.php')),
			'recommended_plugins_hidden_fields' => $this->hidden_fields(self::ACTION_INSTALL_PLUGIN, self::NONCE_INSTALL_PLUGIN),
			'recommended_plugins_field'         => esc_attr(self::INSTALL_PLUGIN_FIELD),
			'recommended_plugins_groups'        => $groups,
			'recommended_plugins_install_label' => esc_html__('インストール', GACHIREAI_TEXT_DOMAIN),
			'recommended_plugins_disabled'      => false,
			'free_disabled_note'                => esc_html__('無料版ではご利用いただけません。', GACHIREAI_TEXT_DOMAIN),
			'recommended_plugins_messages'      => $this->recommended_plugins_messages(),
		);
	}
	private function settings_legend(): array
	{
		return array(
			array('legend_text' => esc_html__('凡例 : ☑ ON , ☐ OFF', GACHIREAI_TEXT_DOMAIN)),
		);
	}
	private function wp_settings_model(): array
	{
		$hidden = array(
			'wp_settings_visible'         => '',
			'wp_settings_title'           => '',
			'wp_settings_recommend_label' => '',
			'wp_settings_description'     => '',
			'wp_settings_action_url'      => '',
			'wp_settings_hidden_fields'   => array(),
			'wp_settings_button_label'    => '',
			'wp_settings_messages'        => array(),
			'wp_settings_details_title'   => '',
			'wp_settings_legend'          => array(),
			'wp_settings_groups'          => array(),
		);
		if ($this->common_mode) {
			return $hidden;
		}
		return array(
			'wp_settings_visible'         => '1',
			'wp_settings_title'           => esc_html__('WordPress設定', GACHIREAI_TEXT_DOMAIN),
			'wp_settings_recommend_label' => esc_html__('推奨設定', GACHIREAI_TEXT_DOMAIN),
			'wp_settings_description'     => esc_html__("当プラグイン向けのWordPress設定をワンボタンで一括設定します。\n推奨設定の内容をここで個別に変更することはできませんので、必要に応じて後で個別に変更するか、この機能を使わずに独自に設定してください。", GACHIREAI_TEXT_DOMAIN),
			'wp_settings_action_url'      => esc_url(admin_url('admin-post.php')),
			'wp_settings_hidden_fields'   => $this->hidden_fields(self::ACTION_WP_SETTINGS, self::NONCE_WP_SETTINGS),
			'wp_settings_button_label'    => esc_html__('一括設定', GACHIREAI_TEXT_DOMAIN),
			'wp_settings_messages'        => $this->wp_settings_messages(),
			'wp_settings_details_title'   => esc_html__('設定内容', GACHIREAI_TEXT_DOMAIN),
			'wp_settings_toggle_closed'   => esc_html__('設定内容を見る ▼', GACHIREAI_TEXT_DOMAIN),
			'wp_settings_toggle_open'     => esc_html__('設定内容を閉じる ▲', GACHIREAI_TEXT_DOMAIN),
			'wp_settings_legend'          => $this->settings_legend(),
			'wp_settings_groups'          => $this->wp_settings_definitions(),
		);
	}
	private function theme_model(): array
	{
		$hidden = array(
			'theme_visible'                => '',
			'theme_title'                  => '',
			'theme_description'            => '',
			'theme_install_label'          => '',
			'theme_install_description'    => '',
			'theme_install_action_url'     => '',
			'theme_install_hidden_fields'  => array(),
			'theme_install_button_label'   => '',
			'theme_install_messages'       => array(),
			'theme_settings_label'         => '',
			'theme_settings_description'   => '',
			'theme_settings_action_url'    => '',
			'theme_settings_hidden_fields' => array(),
			'theme_settings_button_label'  => '',
			'theme_settings_messages'      => array(),
			'theme_details_label'          => '',
			'theme_settings_legend'        => array(),
			'theme_settings_groups'        => array(),
			'theme_disabled'               => false,
			'free_disabled_note'           => '',
		);
		if ($this->common_mode) {
			return $hidden;
		}
		return array(
			'theme_visible'                => '1',
			'theme_title'                  => esc_html__('推奨テーマ（Cocoon）', GACHIREAI_TEXT_DOMAIN),
			'theme_description'            => esc_html__('無料でありながら、有料テーマに匹敵するほどの高い機能性とコストパフォーマンスを誇る、国内で圧倒的な人気を持つテーマです。', GACHIREAI_TEXT_DOMAIN),
			'theme_install_label'          => esc_html__('インストール', GACHIREAI_TEXT_DOMAIN),
			'theme_install_description'    => esc_html__('公式サイトからダウンロードしてインストールおよび有効化まで自動で一括処理します。', GACHIREAI_TEXT_DOMAIN),
			'theme_install_action_url'     => esc_url(admin_url('admin-post.php')),
			'theme_install_hidden_fields'  => $this->hidden_fields(self::ACTION_INSTALL_THEME, self::NONCE_INSTALL_THEME),
			'theme_install_button_label'   => esc_html__('インストール', GACHIREAI_TEXT_DOMAIN),
			'theme_install_messages'       => $this->theme_install_messages(),
			'theme_settings_label'         => esc_html__('推奨設定', GACHIREAI_TEXT_DOMAIN),
			'theme_settings_description'   => esc_html__("当プラグイン向けの推奨設定に一括変更します。\n最低限の設定であり、全項目を設定する訳ではありませんので、必要に応じて個別に設定してください。\n尚、Cocoonのバックアップ&リストア機能を使えば、お気に入りの設定を他サイトで再現できお勧めです。", GACHIREAI_TEXT_DOMAIN),
			'theme_settings_action_url'    => esc_url(admin_url('admin-post.php')),
			'theme_settings_hidden_fields' => $this->hidden_fields(self::ACTION_THEME_SETTINGS, self::NONCE_THEME_SETTINGS),
			'theme_settings_button_label'  => esc_html__('実行', GACHIREAI_TEXT_DOMAIN),
			'theme_settings_messages'      => $this->theme_settings_messages(),
			'theme_details_label'          => esc_html__('設定内容', GACHIREAI_TEXT_DOMAIN),
			'theme_toggle_closed'          => esc_html__('設定内容を見る ▼', GACHIREAI_TEXT_DOMAIN),
			'theme_toggle_open'            => esc_html__('設定内容を閉じる ▲', GACHIREAI_TEXT_DOMAIN),
			'theme_settings_legend'        => $this->settings_legend(),
			'theme_settings_groups'        => $this->theme_settings_definitions(),
			'theme_disabled'               => false,
			'free_disabled_note'           => esc_html__('無料版ではご利用いただけません。', GACHIREAI_TEXT_DOMAIN),
		);
	}
	private function wp_settings_definitions(): array
	{
		return array(
			array(
				'group_title' => esc_html__('一般', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('サイトの言語 : 日本語', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('タイムゾーン : 東京', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('日付形式 : Y年n月j日', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('時刻形式 : g:i A', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('週の始まり : 月曜日', GACHIREAI_TEXT_DOMAIN)),
				),
				'subgroups'   => array(),
			),
			array(
				'group_title' => esc_html__('表示設定', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('☐ 検索エンジンがサイトをインデックスしないようにする', GACHIREAI_TEXT_DOMAIN)),
				),
				'subgroups'   => array(),
			),
			array(
				'group_title' => esc_html__('ディスカッション', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('☐ 投稿中からリンクしたすべてのブログへの通知を試みる', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ 新しい投稿に対し他のブログからの通知（ピンバック・トラックバック）を受け付ける', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ 新しい投稿へのコメントを許可する', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☑ コメントの投稿者の名前とメールアドレスの入力を必須にする', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☑ ユーザー登録してログインしたユーザーのみコメントをつけられるようにする', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ コメントが投稿されたとき', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ コメントがモデレーションのために保留されたとき', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☑ コメントの手動承認を必須にする', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ すでに承認されたコメントの投稿者のコメントを許可し、それ以外のコメントを承認待ちにする', GACHIREAI_TEXT_DOMAIN)),
				),
				'subgroups'   => array(),
			),
			array(
				'group_title' => esc_html__('パーマリンク', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array(
						'item_text' => sprintf(
							/* translators: 1: シングルサイトの URL プレビュー 2: マルチサイトの URL プレビュー */
							esc_html__('（シングルサイト）%1$s　（マルチサイト）%2$s', GACHIREAI_TEXT_DOMAIN),
							esc_url(home_url('/%postname%/')),
							esc_url(home_url('/blog/%postname%/'))
						),
					),
				),
				'subgroups'   => array(),
			),
		);
	}
	private function theme_settings_definitions(): array
	{
		return array(
			array(
				'group_title' => esc_html__('全体', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('☑ サイト全体のサムネイルを表示する', GACHIREAI_TEXT_DOMAIN)),
				),
			),
			array(
				'group_title' => esc_html__('OGP', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('☐ OGPタグを挿入する', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('ホームイメージ : トップページのアイキャッチ画像', GACHIREAI_TEXT_DOMAIN)),
				),
			),
			array(
				'group_title' => esc_html__('アクセス解析・認証', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('☐ サイト管理者も含めてアクセス解析する', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ コメントを表示する', GACHIREAI_TEXT_DOMAIN)),
				),
			),
			array(
				'group_title' => esc_html__('固定ページ', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('☐ コメントを表示する', GACHIREAI_TEXT_DOMAIN)),
				),
			),
			array(
				'group_title' => esc_html__('画像', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('☐ 本文上にアイキャッチを表示する', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ アイキャッチ自動設定を有効にする（※投稿・固定ページのみ）', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('NO IMAGE画像 : トップページのアイキャッチ画像', GACHIREAI_TEXT_DOMAIN)),
				),
			),
			array(
				'group_title' => esc_html__('管理者画面', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('☐ 投稿者を表示する', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ コメントを表示する', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ IDを表示する', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ 文字数を表示する', GACHIREAI_TEXT_DOMAIN)),
					array('item_text' => esc_html__('☐ メモの内容を表示する', GACHIREAI_TEXT_DOMAIN)),
				),
			),
			array(
				'group_title' => esc_html__('エディター', GACHIREAI_TEXT_DOMAIN),
				'items'       => array(
					array('item_text' => esc_html__('☐ 「タイトルからアイキャッチを生成する」機能を有効にする', GACHIREAI_TEXT_DOMAIN)),
				),
			),
		);
	}
	private function wp_settings_messages(): array
	{
		$result = $this->result();
		if ('wp_settings_done' === $result) {
			return array(
				$this->message('success', esc_html__('WordPress の設定を一括で適用しました。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('wp_settings_unavailable' === $result) {
			return array(
				$this->message('warning', esc_html__('WordPress の設定はサイトごとに異なるため、共通設定からは実行できません。各サイトのメンテナンスタブで実行してください。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('wp_settings_error' === $result) {
			$error = get_transient(self::WP_SETTINGS_ERROR_TRANSIENT . get_current_user_id());
			delete_transient(self::WP_SETTINGS_ERROR_TRANSIENT . get_current_user_id());
			return array(
				$this->message(
					'error',
					'' !== (string) $error
						? esc_html((string) $error)
						: esc_html__('WordPress の設定を適用できませんでした。', GACHIREAI_TEXT_DOMAIN)
				),
			);
		}
		return array();
	}
	private function theme_install_messages(): array
	{
		$result = $this->result();
		if ('theme_already_active' === $result) {
			return array(
				$this->message('info', esc_html__('Cocoon はすでに有効化されています。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('theme_updated' === $result) {
			return array(
				$this->message('success', esc_html__('Cocoon をインストール・有効化し、最新版へ更新しました。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('theme_done' === $result) {
			return array(
				$this->message('success', esc_html__('Cocoon をインストールし、子テーマを有効化しました。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('theme_no_permission' === $result) {
			return array(
				$this->message('error', esc_html__('テーマをインストール・有効化する権限がありません。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('theme_error' === $result) {
			$error = get_transient(self::THEME_ERROR_TRANSIENT . get_current_user_id());
			delete_transient(self::THEME_ERROR_TRANSIENT . get_current_user_id());
			return array(
				$this->message(
					'error',
					'' !== (string) $error
						? esc_html((string) $error)
						: esc_html__('テーマのインストール・有効化に失敗しました。', GACHIREAI_TEXT_DOMAIN)
				),
			);
		}
		return array();
	}
	private function theme_settings_messages(): array
	{
		$result = $this->result();
		if ('theme_settings_done' === $result) {
			return array(
				$this->message('success', esc_html__('Cocoon の推奨設定を一括で適用しました。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('theme_settings_unavailable' === $result) {
			return array(
				$this->message('warning', esc_html__('テーマの設定はサイトごとに異なるため、共通設定からは実行できません。各サイトのメンテナンスタブで実行してください。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('theme_settings_error' === $result) {
			$error = get_transient(self::THEME_SETTINGS_ERROR_TRANSIENT . get_current_user_id());
			delete_transient(self::THEME_SETTINGS_ERROR_TRANSIENT . get_current_user_id());
			return array(
				$this->message(
					'error',
					'' !== (string) $error
						? esc_html((string) $error)
						: esc_html__('Cocoon の推奨設定を適用できませんでした。', GACHIREAI_TEXT_DOMAIN)
				),
			);
		}
		return array();
	}
	public function plugin_definitions(): array
	{
		return array(
			'image-size-manager'     => array(
				'slug'        => 'image-size-manager',
				'group'       => 'tonkatsutei',
				'name'        => 'Image Size Manager',
				'description' => __("自動生成される解像度違いの大量の画像で、サーバー容量を圧迫しないように制限するプラグイン。\nただし表示速度の適正化とはトレードになります。", GACHIREAI_TEXT_DOMAIN),
				'zip'         => 'https://membership.tonkatsutei.com/tools/image_size_manager/image_size_manager.zip',
				'folder'      => 'image-size-manager',
			),
			'disable-auto-shaping'   => array(
				'slug'        => 'disable-auto-shaping',
				'group'       => 'tonkatsutei',
				'name'        => 'Disable Auto Shaping',
				'description' => __('WordPressのお節介な文字変換で、文字化けなどの事故を防止するプラグイン。', GACHIREAI_TEXT_DOMAIN),
				'zip'         => 'https://membership.tonkatsutei.com/tools/VOD/dl/Disable_Auto_Shaping.zip',
				'folder'      => 'Disable_Auto_Shaping',
			),
			'ad-changer-by-category' => array(
				'slug'        => 'ad-changer-by-category',
				'group'       => 'tonkatsutei',
				'name'        => 'Ad Changer By Category',
				'description' => __("WordPressのカテゴリーごとにアフィリエイト広告を一括管理できるプラグイン。\nガチレビュー.AIではカテゴリーが自動生成されるために使いどころは難しいかも。", GACHIREAI_TEXT_DOMAIN),
				'zip'         => 'https://membership.tonkatsutei.com/tools/Ad-Changer-By-Category/dl/ad-changer-by-category.zip',
				'folder'      => 'ad-changer-by-category',
			),
			'id-guard'               => array(
				'slug'        => 'id-guard',
				'group'       => 'tonkatsutei',
				'name'        => 'ID Guard',
				'description' => __('ログインIDの流出を防ぐセキュリティプラグイン。', GACHIREAI_TEXT_DOMAIN),
				'zip'         => 'https://membership.tonkatsutei.com/tools/Id_Guard/Id_Guard.zip',
				'folder'      => 'Id_Guard',
			),
			'google-site-kit'        => array(
				'slug'        => 'google-site-kit',
				'group'       => 'external',
				'name'        => 'Site Kit by Google',
				'description' => __("Googleの複数サービスを一括管理できる無料のGoogle公式プラグイン。\n（Googleアナリティクス、Googleサーチコンソール、Googleアドセンス、PageSpeed Insights、Googleタグマネージャーなど）", GACHIREAI_TEXT_DOMAIN),
				'zip'         => 'https://downloads.wordpress.org/plugin/google-site-kit.1.190.0.zip',
				'folder'      => 'google-site-kit',
			),
		);
	}
	private function plugin_state(array $definition): string
	{
		$plugin_file = $this->find_plugin_file($definition);
		if ('' === $plugin_file) {
			return 'not_installed';
		}
		if (is_plugin_active($plugin_file)) {
			return 'active';
		}
		if (is_multisite() && is_plugin_active_for_network($plugin_file)) {
			return 'active';
		}
		return 'inactive';
	}
	private function plugin_state_label(string $state): string
	{
		switch ($state) {
			case 'active':
				return __('有効化済み', GACHIREAI_TEXT_DOMAIN);
			case 'inactive':
				return __('インストール済み（未使用）', GACHIREAI_TEXT_DOMAIN);
		}
		return __('未インストール', GACHIREAI_TEXT_DOMAIN);
	}
	private function find_plugin_file(array $definition): string
	{
		if (! function_exists('get_plugins')) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		$plugins = get_plugins();
		$folders = array($definition['folder'], $definition['slug']);
		foreach (array_keys($plugins) as $plugin_file) {
			$folder = dirname((string) $plugin_file);
			if (in_array($folder, $folders, true)) {
				return (string) $plugin_file;
			}
		}
		foreach ($plugins as $plugin_file => $data) {
			$name = isset($data['Name']) && is_scalar($data['Name']) ? trim((string) $data['Name']) : '';
			if ('' !== $name && false !== mb_strpos($name, $definition['name'])) {
				return (string) $plugin_file;
			}
		}
		return '';
	}
	private function recommended_plugins_messages(): array
	{
		$result = $this->result();
		if ('' === $result) {
			return array();
		}
		$name = $this->result_plugin_name();
		if ('plugin_updated' === $result) {
			return array(
				$this->message(
					'success',
					sprintf(
						/* translators: %s: プラグイン名 */
						esc_html__('「%s」をインストール・有効化・更新し、自動更新を有効にしました。', GACHIREAI_TEXT_DOMAIN),
						'' !== $name ? esc_html($name) : esc_html__('プラグイン', GACHIREAI_TEXT_DOMAIN)
					)
				),
			);
		}
		if ('plugin_done' === $result) {
			return array(
				$this->message(
					'success',
					sprintf(
						/* translators: %s: プラグイン名 */
						esc_html__('「%s」をインストール・有効化し、自動更新を有効にしました。', GACHIREAI_TEXT_DOMAIN),
						'' !== $name ? esc_html($name) : esc_html__('プラグイン', GACHIREAI_TEXT_DOMAIN)
					)
				),
			);
		}
		if ('plugin_invalid' === $result) {
			return array(
				$this->message('error', esc_html__('インストールするプラグインの指定が不正です。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('plugin_no_permission' === $result) {
			return array(
				$this->message('error', esc_html__('プラグインをインストールする権限がありません。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('plugin_error' === $result) {
			$error = get_transient(self::PLUGIN_ERROR_TRANSIENT . get_current_user_id());
			delete_transient(self::PLUGIN_ERROR_TRANSIENT . get_current_user_id());
			return array(
				$this->message(
					'error',
					'' !== (string) $error
						? esc_html((string) $error)
						: esc_html__('プラグインのインストール・有効化に失敗しました。', GACHIREAI_TEXT_DOMAIN)
				),
			);
		}
		return array();
	}
	private function result_plugin_name(): string
	{
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 表示のみ（state を変えない）。
		$slug = isset($_GET['plugin']) ? sanitize_key(wp_unslash((string) $_GET['plugin'])) : '';
		if ('' === $slug) {
			return '';
		}
		$definitions = $this->plugin_definitions();
		return isset($definitions[$slug]) ? $definitions[$slug]['name'] : '';
	}
	private function network_setup_model(): array
	{
		$hidden = array(
			'network_visible'             => '',
			'network_title'               => '',
			'network_description'         => '',
			'network_show_not_pro'        => '',
			'network_pro_notice'          => '',
			'network_status_label'        => '',
			'network_paths_note'          => '',
			'network_show_network_setup'  => '',
			'network_network_setup_url'   => '',
			'network_network_setup_label' => '',
			'network_network_setup_guide' => '',
			'network_show_form'           => '',
			'network_action_url'          => '',
			'network_hidden_fields'       => array(),
			'network_step_field'          => '',
			'network_step_value'          => '',
			'network_button_label'        => '',
			'network_messages'            => array(),
			'network_confirm_title'       => '',
			'network_confirm_description' => '',
			'network_confirm_label'       => '',
			'network_confirm_name'        => '',
			'network_confirm_button'      => '',
			'network_cancel_label'        => '',
			'network_complete'            => '',
			'network_complete_message'    => '',
			'network_server_note'         => '',
			'network_show_subdomain'      => '',
			'network_subdomain_name'      => '',
			'network_subdomain_checked'   => '',
			'network_subdir_checked'      => '',
			'network_subdir_disabled'     => '',
			'network_subdir_note'         => '',
			'network_subdir_note_second'  => '',
			'network_subdomain_label'     => '',
			'network_subdir_label'        => '',
		);
		if ($this->common_mode) {
			return $hidden;
		}
		$is_pro            = Status::capabilities()->can_use_multisite();
		$setup             = new Network_Setup();
		$state             = $setup->state();
		$subdir_disallowed = $setup->subdirectory_disallowed();
		$wp_config = (string) $setup->wp_config_path();
		$model = array(
			'network_visible'             => '1',
			'network_title'               => esc_html__('マルチサイト化', GACHIREAI_TEXT_DOMAIN),
			'network_description'         => esc_html__("このサイトをマルチサイト（ネットワーク）に切り替えます。\n有効化中のプラグインの無効化・再有効化、ネットワークテーブルの作成、wp-config.php と .htaccess の編集をまとめて代行します（1 回の実行で完了します）。", GACHIREAI_TEXT_DOMAIN),
			'network_show_not_pro'        => $is_pro ? '' : '1',
			'network_pro_notice'          => esc_html__('マルチサイト化は PRO ライセンスでのみ利用できます。', GACHIREAI_TEXT_DOMAIN),
			'network_status_label'        => esc_html($this->network_status_label($state)),
			'network_paths_note'          => esc_html($this->network_paths_note($setup, $wp_config)),
			'network_show_network_setup'  => '',
			'network_network_setup_url'   => '',
			'network_network_setup_label' => '',
			'network_network_setup_guide' => '',
			'network_show_form'           => '',
			'network_action_url'          => esc_url(admin_url('admin-post.php')),
			'network_hidden_fields'       => $this->hidden_fields(self::ACTION_NETWORK, self::NONCE_NETWORK),
			'network_step_field'          => esc_attr(self::NETWORK_STEP_FIELD),
			'network_step_value'          => '',
			'network_button_label'        => '',
			'network_show_subdomain'      => '',
			'network_subdomain_name'      => esc_attr(self::NETWORK_SUBDOMAIN_FIELD),
			'network_subdomain_checked'   => '',
			'network_subdir_checked'      => '',
			'network_subdir_disabled'     => '',
			'network_subdir_note'         => '',
			'network_subdir_note_second'  => '',
			'network_subdomain_label'     => esc_html__('サブドメイン型', GACHIREAI_TEXT_DOMAIN),
			'network_subdir_label'        => esc_html__('サブディレクトリ型', GACHIREAI_TEXT_DOMAIN),
			'network_messages'            => $this->network_messages(),
			'network_confirm_title'       => esc_html__('実行の前に確認してください', GACHIREAI_TEXT_DOMAIN),
			'network_confirm_description' => '',
			'network_confirm_label'       => esc_html__('リスクを理解しました', GACHIREAI_TEXT_DOMAIN),
			'network_confirm_name'        => esc_attr(self::NETWORK_CONFIRM_FIELD),
			'network_confirm_button'      => '',
			'network_cancel_label'        => esc_html__('キャンセル', GACHIREAI_TEXT_DOMAIN),
			'network_complete'            => '',
			'network_complete_message'    => esc_html__('既にマルチサイト化が完了しています。', GACHIREAI_TEXT_DOMAIN),
			'network_server_note'         => esc_html__('サブドメイン型は DNS／SSL が別途必要です（サーバー側の設定はこのプラグインでは行いません）。', GACHIREAI_TEXT_DOMAIN),
		);
		if (Network_Setup::STATE_COMPLETE === $state) {
			$model['network_complete']     = '1';
			$model['network_show_not_pro'] = '';
			$model['network_button_label'] = esc_html__('マルチサイト化を実行', GACHIREAI_TEXT_DOMAIN);
			return $model;
		}
		if (! $is_pro) {
			return $model;
		}
		$model['network_show_form']      = '1';
		$model['network_step_value']     = 'allow';
		$model['network_button_label']   = esc_html__('マルチサイト化を実行', GACHIREAI_TEXT_DOMAIN);
		$model['network_confirm_button'] = esc_html__('実行する', GACHIREAI_TEXT_DOMAIN);
		if (Network_Setup::STATE_TABLES_EXIST === $state) {
			$model['network_confirm_description'] = esc_html__('wp-config.php に 6 つの定数（MULTISITE など）を追記し、.htaccess をマルチサイト用のリライトルールに置き換えます。反映後は再ログインが必要です。書き込み前に wp-config.php と .htaccess を手動でバックアップすることを推奨します。', GACHIREAI_TEXT_DOMAIN);
		} else {
			$model['network_show_subdomain']      = '1';
			$model['network_subdir_checked']      = $subdir_disallowed ? '' : '1';
			$model['network_subdomain_checked']   = $subdir_disallowed ? '1' : '';
			$model['network_subdir_disabled']     = $subdir_disallowed ? 'disabled' : '';
			$model['network_subdir_note']         = $subdir_disallowed
				? esc_html__('このサイトには公開から1か月以上経過した投稿があります。', GACHIREAI_TEXT_DOMAIN)
				: '';
			$model['network_subdir_note_second']  = $subdir_disallowed
				? esc_html__('WordPress の仕様により、サブディレクトリ型は選択できません。', GACHIREAI_TEXT_DOMAIN)
				: '';
			$model['network_confirm_description'] = esc_html__("有効化中のプラグインを無効化し、wp-config.php への定数の追記・ネットワークテーブルの作成・.htaccess の反映をまとめて行います（完了後にプラグインをサイトネットワークで再度有効化します）。\n反映後は再ログインが必要です。書き込み前に wp-config.php と .htaccess を手動でバックアップすることを推奨します。", GACHIREAI_TEXT_DOMAIN);
		}
		return $model;
	}
	private function network_status_label(string $state): string
	{
		switch ($state) {
			case Network_Setup::STATE_ALLOW_DEFINED:
				return __('現在の状態: WP_ALLOW_MULTISITE まで追記済み（［実行］でネットワーク作成まで完了します）', GACHIREAI_TEXT_DOMAIN);
			case Network_Setup::STATE_TABLES_EXIST:
				return __('現在の状態: ネットワークテーブル作成済み（［実行］で定数と .htaccess を反映します）', GACHIREAI_TEXT_DOMAIN);
			case Network_Setup::STATE_COMPLETE:
				return __('現在の状態: マルチサイト化が完了しています', GACHIREAI_TEXT_DOMAIN);
		}
		return __('現在の状態: 未着手', GACHIREAI_TEXT_DOMAIN);
	}
	private function network_paths_note(Network_Setup $setup, string $wp_config): string
	{
		$wp_ok = $setup->is_wp_config_writable() ? __('書き込み可', GACHIREAI_TEXT_DOMAIN) : __('書き込み不可', GACHIREAI_TEXT_DOMAIN);
		$ht_ok = $setup->is_htaccess_writable() ? __('書き込み可', GACHIREAI_TEXT_DOMAIN) : __('書き込み不可', GACHIREAI_TEXT_DOMAIN);
		return sprintf(
			/* translators: 1: wp-config.php のパス 2: 状態 3: .htaccess のパス 4: 状態 */
			__('対象ファイル: %1$s（%2$s）／ %3$s（%4$s）', GACHIREAI_TEXT_DOMAIN),
			'' !== $wp_config ? $wp_config : __('不明', GACHIREAI_TEXT_DOMAIN),
			$wp_ok,
			$setup->htaccess_path(),
			$ht_ok
		);
	}
	private function network_messages(): array
	{
		$result = $this->result();
		if ('network_done' === $result) {
			return array(
				$this->message('success', esc_html__("マルチサイト化を実行しました。再ログインするとマルチサイトとして動作します。\n無効化したプラグインはサイトネットワークで自動的に再有効化します。サブドメイン型の場合は、DNS／SSL の設定も別途確認してください。", GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('network_unconfirmed' === $result) {
			return array(
				$this->message('error', esc_html__('「リスクを理解しました」にチェックを入れてから実行してください。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('network_not_pro' === $result) {
			return array(
				$this->message('error', esc_html__('マルチサイト化は PRO ライセンスでのみ実行できます。', GACHIREAI_TEXT_DOMAIN)),
			);
		}
		if ('network_error' === $result) {
			$error = get_transient(self::NETWORK_ERROR_TRANSIENT . get_current_user_id());
			delete_transient(self::NETWORK_ERROR_TRANSIENT . get_current_user_id());
			return array(
				$this->message(
					'error',
					'' !== (string) $error
						? esc_html((string) $error)
						: esc_html__('マルチサイト化に失敗しました。', GACHIREAI_TEXT_DOMAIN)
				),
			);
		}
		return array();
	}
	public function model(): array
	{
		$model = array();
		$model = array_merge($model, $this->network_setup_model());
		$model = array_merge($model, $this->recommended_plugins_model());
		$model = array_merge($model, $this->wp_settings_model());
		$model = array_merge($model, $this->theme_model());
		return $model;
	}
}
