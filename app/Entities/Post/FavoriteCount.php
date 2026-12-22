<?php 
namespace Favorites\Entities\Post;

/**
* Returns the total number of favorites for a post
*/
class FavoriteCount
{
	/**
	* Get the favorite count for a post
	*/
	public function getCount($post_id, $site_id = null)
	{
		$switched = $this->switchToSite($site_id);
		$count = get_post_meta($post_id, 'simplefavorites_count', true);
		if ( $count == '' ) $count = 0;
		if ( $switched ) restore_current_blog();
		return intval($count);
	}

	/**
	* Get the favorite count for all posts in a site
	*/
	public function getAllCount($site_id = null)
	{
		$switched = $this->switchToSite($site_id);
		global $wpdb;
		$query = "SELECT SUM(meta_value) AS favorites_count FROM {$wpdb->prefix}postmeta WHERE meta_key = 'simplefavorites_count'";
		$count = $wpdb->get_var( $query );
		if ( $switched ) restore_current_blog();
		return intval($count);
	}

	/**
	* Switch to the given site, only if it differs from the current site
	* Avoids firing the switch_blog hook unnecessarily
	* @return bool whether a switch occurred (restore_current_blog() must be called if true)
	*/
	private function switchToSite($site_id)
	{
		if ( !is_multisite() || !isset($site_id) || $site_id === '' ) return false;
		$site_id = intval($site_id);
		if ( $site_id < 1 || $site_id === get_current_blog_id() ) return false;
		switch_to_blog($site_id);
		return true;
	}
}