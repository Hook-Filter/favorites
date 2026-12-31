<?php 
namespace Favorites;

use Favorites\Config\SettingsRepository;

/**
* Plugin Bootstrap
*/
class Bootstrap 
{
	/**
	* Settings Repository
	* @var object
	*/
	private $settings_repo;

	public function __construct()
	{
		$this->settings_repo = new SettingsRepository;
		add_action( 'init', [$this, 'init']);
		add_action( 'admin_init', [$this, 'adminInit']);
		add_filter( 'plugin_action_links_' . 'favorites/favorites.php', [$this, 'settingsLink']);
		add_filter( 'plugin_action_links_' . plugin_basename(FAVORITES_PLUGIN_FILE), ['Favorites\\Entities\\ProNotices\\ProNotices', 'pluginsScreenLink'], 11);
		add_filter( 'plugin_row_meta', ['Favorites\\Entities\\ProNotices\\ProNotices', 'pluginsScreenMeta'], 10, 2);
	}

	/**
	* Initialize
	*/
	public function init()
	{
		$this->addLocalization();
		global $favorites_name;
		$favorites_name = __('Favorites', 'favorites');
		
		new Config\Settings;
		new Activation\Activate;
		new Activation\Dependencies;
		new Entities\Post\PostHooks;
		new Events\RegisterPublicEvents;
		new Entities\Post\PostMeta;
		new API\Shortcodes\ButtonShortcode;
		new API\Shortcodes\FavoriteCountShortcode;
		new API\Shortcodes\UserFavoritesShortcode;
		new API\Shortcodes\UserFavoriteCount;
		new API\Shortcodes\PostFavoritesShortcode;
		new API\Shortcodes\ClearFavoritesShortcode;
		$this->startSession();
	}

	/**
	* Admin Init
	*/
	public function adminInit()
	{
		new Entities\Post\AdminColumns;
	}

	/**
	* Add a link to the settings on the plugin page
	*/
	public function settingsLink($links)
	{ 
		$settings_link = '<a href="options-general.php?page=simple-favorites">' . __('Settings', 'favorites') . '</a>'; 
		$help_link = '<a href="' . esc_url('https://hookandfilter.com/documentation/favorites/?utm_source=favorites&utm_medium=plugin&utm_campaign=plugin-info&utm_content=plugins-screen') . '" target="_blank" rel="noopener">' . __('Documentation', 'favorites') . '</a>'; 
		array_unshift($links, $help_link); 
		array_unshift($links, $settings_link);
		return $links; 
	}

	/**
	* Localization Domain
	*/
	public function addLocalization()
	{
		load_plugin_textdomain(
			'favorites', 
			false,
			dirname(dirname(plugin_basename( __FILE__ ))) . '/languages' 
		);
	}

	/**
	* Initialize a Session
	*/
	public function startSession()
	{
		if ( $this->settings_repo->saveType() !== 'session' ) return;
		if ( session_status() !== PHP_SESSION_NONE || headers_sent() ) return;
		// Favorites are only written to the session during AJAX requests,
		// so close it immediately elsewhere to avoid blocking REST/loopback requests
		if ( wp_doing_ajax() ){
			session_start();
		} else {
			session_start(['read_and_close' => true]);
		}
	}
}