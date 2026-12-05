<?php
/**
 * Clean uninstall handler for Ultra Fast Companion.
 *
 * @package Ultra_Fast_Companion
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'ultra_fast_companion_options' );
