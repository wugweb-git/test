<?php
/**
 * Plugin Name: Wugweb Site Kit, no admin bar stats
 * Description: Stops Site Kit loading its admin bar stats (about 28 scripts) on every page a logged-in user views (owner, 11 Dec 2026: logged-in pages were slow). Stats stay in Site Kit's dashboard.
 */
if (!defined('ABSPATH')) { exit; }
add_filter('googlesitekit_show_admin_bar_menu', '__return_false');
