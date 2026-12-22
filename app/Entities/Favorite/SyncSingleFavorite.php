<?php 
namespace Favorites\Entities\Favorite;

use Favorites\Entities\User\UserRepository;
use Favorites\Helpers;

/**
* Sync a single favorite to a given save type
*/
class SyncSingleFavorite 
{
	/**
	* The Post ID
	*/
	private $post_id;

	/**
	* The Site ID
	*/
	private $site_id;

	/**
	* The Group ID
	*/
	private $group_id;

	/**
	* User Repository
	*/
	private $user;

	public function __construct($post_id, $site_id, $group_id = 1)
	{
		$this->user = new UserRepository;
		$this->post_id = $post_id;
		$this->site_id = $site_id;
		$this->group_id = $group_id;
	}

	/**
	* Sync a Session Favorite
	*/
	public function session()
	{
		if ( $this->user->isFavorite($this->post_id, $this->site_id) ) return $_SESSION['simplefavorites'] = $this->removeFavorite();
		return $_SESSION['simplefavorites'] = $this->addFavorite();
	}

	/**
	* Sync a Cookie Favorite
	*/
	public function cookie()
	{
		if ( $this->user->isFavorite($this->post_id, $this->site_id) ){
			$favorites = $this->removeFavorite();
			setcookie( 'simplefavorites', json_encode( $favorites ), time() + apply_filters( 'simplefavorites_cookie_expiration_interval', 31556926 ), '/' );
			return;
		}
		$favorites = $this->addFavorite();
		setcookie( 'simplefavorites', json_encode( $favorites ), time() + apply_filters( 'simplefavorites_cookie_expiration_interval', 31556926 ), '/' );
		return;
	}

	/**
	* Update User Meta (logged in only)
	*/
	public function updateUserMeta($favorites)
	{
		if ( !is_user_logged_in() ) return;
		update_user_meta( intval(get_current_user_id()), 'simplefavorites', $favorites );
	}

	/**
	* Remove a Favorite
	*/
	private function removeFavorite()
	{
		$favorites = $this->user->getAllFavorites($this->site_id);
		if ( !is_array($favorites) ) $favorites = [];

		foreach($favorites as $key => $site_favorites){
			if ( !is_array($site_favorites) || !isset($site_favorites['site_id']) ) continue;
			if ( $site_favorites['site_id'] !== $this->site_id ) continue;
			if ( !isset($site_favorites['posts']) || !is_array($site_favorites['posts']) ){
				$favorites[$key]['posts'] = [];
			} else {
				foreach($site_favorites['posts'] as $k => $fav){
					if ( $fav == $this->post_id ) unset($favorites[$key]['posts'][$k]);
				}
			}
			if ( !Helpers::groupsExist($site_favorites) ) continue;
			foreach( $site_favorites['groups'] as $group_key => $group){
				if ( !is_array($group) || !isset($group['group_id']) ) continue;
				if ( $group['group_id'] !== $this->group_id ) continue;
				if ( !isset($group['posts']) || !is_array($group['posts']) ){
					$favorites[$key]['groups'][$group_key]['posts'] = [];
					continue;
				}
				foreach ( $group['posts'] as $k => $g_post_id ){
					if ( $g_post_id == $this->post_id ) unset($favorites[$key]['groups'][$group_key]['posts'][$k]);
				}
			}
		}
		$this->updateUserMeta($favorites);
		return $favorites;
	}

	/**
	* Add a Favorite
	*/
	private function addFavorite()
	{
		$favorites = $this->user->getAllFavorites($this->site_id);
		if ( !is_array($favorites) ) $favorites = [];
		if ( !Helpers::siteExists($this->site_id, $favorites) ){
			$favorites[] = [
				'site_id' => $this->site_id,
				'posts' => []
			];
		}
		// Loop through each site's favorites, continue if not the correct site id
		foreach($favorites as $key => $site_favorites){
			if ( !is_array($site_favorites) || !isset($site_favorites['site_id']) ) continue;
			if ( $site_favorites['site_id'] !== $this->site_id ) continue;
			if ( !isset($favorites[$key]['posts']) || !is_array($favorites[$key]['posts']) ) $favorites[$key]['posts'] = [];
			$favorites[$key]['posts'][] = $this->post_id;

			// Add the default group if it doesn't exist yet
			if ( !Helpers::groupsExist($site_favorites) ){
				$favorites[$key]['groups'] = [
					[
						'group_id' => 1,
						'site_id' => $this->site_id,
						'group_name' => __('Default List', 'favorites'),
						'posts' => array()
					]
				];
			}
			foreach( $favorites[$key]['groups'] as $group_key => $group){
				if ( !is_array($group) || !isset($group['group_id']) ) continue;
				if ( $group['group_id'] != $this->group_id ) continue;
				if ( !isset($group['posts']) || !is_array($group['posts']) ) $favorites[$key]['groups'][$group_key]['posts'] = [];
				$favorites[$key]['groups'][$group_key]['posts'][] = $this->post_id;
			}
		}
		$this->updateUserMeta($favorites);
		return $favorites;
	}
}