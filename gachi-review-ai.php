<?php
/**
 * Plugin Name:       ガチレビュー.AI
 * Description:       商品リサーチから口コミ収集、レビュー記事の生成を、AIを使って自動化します。
 * Version:           1.5.47
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Tonkatsutei
 * License:           GPL-2.0-or-later
 * Text Domain:       gachi-review-ai
 *
 * @package gachi-review-ai
 */
declare(strict_types=1);
if (!defined('ABSPATH')) {
	exit;
}
require_once __DIR__ . '/includes/version.php';
define('GACHIREAI_PLUGIN_FILE', __FILE__);
define('GACHIREAI_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GACHIREAI_PLUGIN_URL', plugin_dir_url(__FILE__));
define('GACHIREAI_TEXT_DOMAIN', 'gachi-review-ai');
define('GACHIREAI_DB_VERSION', '1.13.0');
require_once GACHIREAI_PLUGIN_DIR . 'includes/bootstrap.php';
register_activation_hook(__FILE__, array('Tonkatsutei\Gachi_Review_AI\Activator', 'activate'));
add_action(
	'plugins_loaded',
	static function () {
		\Tonkatsutei\Gachi_Review_AI\Pro\Bootstrap::init_provider();
		\Tonkatsutei\Gachi_Review_AI\Plugin::instance()->init();
		\Tonkatsutei\Gachi_Review_AI\Pro\Bootstrap::init();
	}
);
