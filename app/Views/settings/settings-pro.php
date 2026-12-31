<?php
/**
* The Favorites Pro panel beside the settings (only for users who can install plugins: see
* Entities/ProNotices/ProNotices.php)
*/
use Favorites\Entities\ProNotices\ProNotices;
$favorites_pro_inactive = ProNotices::inactivePro();
$favorites_pro_requirements = ProNotices::requirementsNote();
?>
<div class="favorites-settings-pro">
	<h3>Favorites Pro</h3>
	<h4><?php esc_html_e('Everything in Favorites, plus:', 'favorites'); ?></h4>
	<ul>
		<li><?php esc_html_e('Lists: “Gift ideas”, “Want to read”, or lists you define', 'favorites'); ?></li>
		<li><?php esc_html_e('Private share links for any list', 'favorites'); ?></li>
		<li><?php esc_html_e('WooCommerce wishlists, with a My Account tab and “Add all to cart”', 'favorites'); ?></li>
		<li><?php esc_html_e('Blocks for everything, and a Favorites Query Loop', 'favorites'); ?></li>
		<li><?php esc_html_e('A button for each post type', 'favorites'); ?></li>
		<li><?php esc_html_e('Reports on what visitors save, and a Trending block', 'favorites'); ?></li>
		<li><?php esc_html_e('Favorites saved while logged out, added to the account at login', 'favorites'); ?></li>
		<li><?php esc_html_e('Faster: no jQuery, one request per page, and accurate counts on busy sites', 'favorites'); ?></li>
	</ul>
	<?php if ( $favorites_pro_inactive ) : ?>
	<p class="favorites-settings-pro-button"><a href="<?php echo esc_url(ProNotices::activateUrl()); ?>" class="button button-primary button-hero"><?php esc_html_e('Activate Favorites Pro', 'favorites'); ?></a></p>
	<p class="favorites-settings-pro-note"><?php esc_html_e('Favorites Pro is installed. Activating it replaces this version, and your settings and favorites carry over.', 'favorites'); ?></p>
	<?php else : ?>
	<p class="favorites-settings-pro-button"><a href="<?php echo esc_url(ProNotices::url('settings')); ?>" target="_blank" rel="noopener" class="button button-primary button-hero"><?php esc_html_e('Upgrade to Pro', 'favorites'); ?><span class="screen-reader-text"> <?php esc_html_e('(opens in a new tab)', 'favorites'); ?></span></a></p>
	<p class="favorites-settings-pro-note"><?php esc_html_e('Your settings and favorites carry over when you upgrade, and your theme’s favorites code keeps working.', 'favorites'); ?></p>
	<?php endif; ?>
	<?php if ( $favorites_pro_requirements ) : ?>
	<p class="favorites-settings-pro-note favorites-settings-pro-requirements"><?php echo esc_html($favorites_pro_requirements); ?></p>
	<?php endif; ?>
</div><!-- .favorites-settings-pro -->
