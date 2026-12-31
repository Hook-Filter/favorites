<?php
namespace Favorites\Entities\ProNotices;

/**
* Messages about Favorites Pro, shown only to people who can install plugins, and only in two
* places: the plugin's row on the Plugins screen ("Upgrade to Pro" under its name and "Upgrade to
* Favorites Pro" under its description) and the Pro panel on the settings page
* (Views/settings/settings-pro.php). Nothing is shown anywhere else in the admin.
*
* When Favorites Pro is installed but not active, the Plugins screen links are left out (Pro's own
* row has Activate) and the settings panel offers to activate it instead.
*
* To turn them all off (for client sites, for example):
* add_filter('favorites/pro_notices', '__return_false');
*/
class ProNotices
{
	/**
	* Favorites Pro's page
	*/
	const URL = 'https://hookandfilter.com/plugins/favorites/';

	/**
	* What Favorites Pro needs
	*/
	const PRO_WP = '6.5';
	const PRO_PHP = '8.0';

	/**
	* The Pro page's URL with UTM parameters, so visits can be told apart by where the link was
	* @param string $placement utm_content: plugins-screen, plugins-row-meta or settings
	*/
	public static function url($placement)
	{
		return add_query_arg([
			'utm_source' => 'favorites',
			'utm_medium' => 'plugin',
			'utm_campaign' => 'pro-upgrade',
			'utm_content' => $placement,
		], self::URL);
	}

	/**
	* Whether to show the messages to the current user
	*/
	public static function enabled()
	{
		if ( !current_user_can('install_plugins') ) return false;
		return (bool) apply_filters('favorites/pro_notices', true);
	}

	/**
	* Favorites Pro's plugin file (folder/file.php) if it's installed but not active, or null
	*/
	public static function inactivePro()
	{
		static $file = false;
		if ( $file !== false ) return $file;
		$file = null;
		if ( !function_exists('get_plugins') ) require_once ABSPATH . 'wp-admin/includes/plugin.php';
		foreach ( get_plugins() as $path => $data ){
			$is_pro = ( isset($data['TextDomain']) && $data['TextDomain'] === 'favorites-pro' ) || ( isset($data['Name']) && $data['Name'] === 'Favorites Pro' );
			if ( $is_pro && !is_plugin_active($path) && !is_plugin_active_for_network($path) ) return $file = $path;
		}
		return $file;
	}

	/**
	* Where "Activate Favorites Pro" goes: activates it in one click on single sites (Pro then
	* switches this plugin off), or the Plugins screen on multisite, where it may need network activation
	*/
	public static function activateUrl()
	{
		$file = self::inactivePro();
		if ( !$file || is_multisite() || !current_user_can('activate_plugin', $file) ) return admin_url('plugins.php');
		return wp_nonce_url(admin_url('plugins.php?action=activate&plugin=' . rawurlencode($file)), 'activate-plugin_' . $file);
	}

	/**
	* What this site is missing for Favorites Pro (WordPress 6.5 and PHP 8.0), as a sentence, or null
	*/
	public static function requirementsNote()
	{
		global $wp_version;
		if ( version_compare(PHP_VERSION, self::PRO_PHP, '<') ){
			/* translators: 1: the PHP version Favorites Pro needs, such as 8.0, 2: this site's PHP version */
			return sprintf(__('Favorites Pro needs PHP %1$s or later. This site runs PHP %2$s: ask your host to update it before upgrading.', 'favorites'), self::PRO_PHP, PHP_VERSION);
		}
		if ( version_compare($wp_version, self::PRO_WP, '<') ){
			/* translators: 1: the WordPress version Favorites Pro needs, such as 6.5, 2: this site's WordPress version */
			return sprintf(__('Favorites Pro needs WordPress %1$s or later. This site runs WordPress %2$s: update WordPress before upgrading.', 'favorites'), self::PRO_WP, $wp_version);
		}
		return null;
	}

	/**
	* "Upgrade to Pro" in the plugin's row on the Plugins screen, after Settings
	* (plugin_action_links filter). Not when Pro is installed: its own row has Activate.
	*/
	public static function pluginsScreenLink($links)
	{
		if ( !self::enabled() || self::inactivePro() ) return $links;
		$link = '<a href="' . esc_url(self::url('plugins-screen')) . '" target="_blank" rel="noopener" style="font-weight:600;">' . esc_html__('Upgrade to Pro', 'favorites') . '<span class="screen-reader-text"> ' . esc_html__('(opens in a new tab)', 'favorites') . '</span></a>';
		array_splice($links, 1, 0, [$link]);
		return $links;
	}

	/**
	* "Upgrade to Favorites Pro" in the line under the plugin's description on the Plugins
	* screen (plugin_row_meta filter). Not when Pro is installed, like the link above.
	*/
	public static function pluginsScreenMeta($links, $file)
	{
		if ( !defined('FAVORITES_PLUGIN_FILE') || $file !== plugin_basename(FAVORITES_PLUGIN_FILE) ) return $links;
		if ( !self::enabled() || self::inactivePro() ) return $links;
		$links[] = '<a href="' . esc_url(self::url('plugins-row-meta')) . '" target="_blank" rel="noopener">' . esc_html__('Upgrade to Favorites Pro', 'favorites') . '<span class="screen-reader-text"> ' . esc_html__('(opens in a new tab)', 'favorites') . '</span></a>';
		return $links;
	}
}
