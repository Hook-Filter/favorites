<div class="wrap">
	<h1><?php _e('Favorites Settings', 'favorites'); ?></h1>

	<h2 class="nav-tab-wrapper">
		<a class="nav-tab <?php if ( $tab == 'general' ) echo 'nav-tab-active'; ?>" href="options-general.php?page=simple-favorites">
			<?php _e('General', 'favorites'); ?>
		</a>
		<a class="nav-tab <?php if ( $tab == 'users' ) echo 'nav-tab-active'; ?>" href="options-general.php?page=simple-favorites&tab=users">
			<?php _e('Users', 'favorites'); ?>
		</a>
		<a class="nav-tab <?php if ( $tab == 'display' ) echo 'nav-tab-active'; ?>" href="options-general.php?page=simple-favorites&tab=display">
			<?php _e('Display & Post Types', 'favorites'); ?>
		</a>
	</h2>

	<?php $favorites_show_pro = Favorites\Entities\ProNotices\ProNotices::enabled(); ?>
	<div class="favorites-settings-layout<?php if ( $favorites_show_pro ) echo ' has-pro'; ?>">
		<form method="post" enctype="multipart/form-data" action="options.php">
			<?php include(Favorites\Helpers::view('settings-' . $tab, 'settings')); ?>
			<?php submit_button(); ?>
		</form>
		<?php if ( $favorites_show_pro ) include(Favorites\Helpers::view('settings-pro', 'settings')); ?>
	</div><!-- .favorites-settings-layout -->
</div><!-- .wrap -->