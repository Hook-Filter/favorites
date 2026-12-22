<?php 
namespace Favorites\Entities\PostType;

use Favorites\Config\SettingsRepository;

class PostTypeRepository 
{
	/**
	* Settings Repository
	*/
	private $settings_repo;
	/**
	* Get all registered post types
	* @since 1.0
	* @return array
	*/
	public function getAllPostTypes($return = 'names', $flat_array = false)
	{
		$args = [
			'public' => true,
			'show_ui' => true
		];
		$post_types = get_post_types($args, $return);
		if ( !$flat_array ) return $post_types;
		$post_types_flat = [];
		foreach ($post_types as $key => $value) {
			$post_types_flat[] = $value;
		}
		return $post_types_flat;
	}

	/**
	* Can this post's data be shown in a user's favorites (lists and AJAX responses)?
	* Requires an allowed status (published by default), a public post type,
	* and a post type with favorites enabled in the plugin settings
	* @param int $post_id
	* @param array $allowed_statuses
	* @return boolean
	*/
	public function isListable($post_id, $allowed_statuses = ['publish'])
	{
		$post_id = intval($post_id);
		if ( $post_id < 1 ) return false;
		$status = get_post_status($post_id);
		if ( !$status || !in_array($status, $allowed_statuses, true) ) return false;
		$post_type = get_post_type($post_id);
		$post_type_object = get_post_type_object($post_type);
		if ( !$post_type_object || !$post_type_object->public ) return false;
		if ( !$this->settings_repo ) $this->settings_repo = new SettingsRepository;
		return ( $this->settings_repo->displayInPostType($post_type) ) ? true : false;
	}
}