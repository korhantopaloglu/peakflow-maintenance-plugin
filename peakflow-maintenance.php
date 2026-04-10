<?php
/**
 * Plugin Name: Peakflow Maintenance
 * Plugin URI: https://example.com
 * Description: A simple one-page Coming Soon / Maintenance mode plugin.
 * Version: 1.0.0
 * Author: Peakflow
 * License: GPL-2.0-or-later
 * Text Domain: peakflow-maintenance
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PEAKFLOW_MAINTENANCE_VERSION', '1.0.0');
define('PEAKFLOW_MAINTENANCE_FILE', __FILE__);
define('PEAKFLOW_MAINTENANCE_PATH', plugin_dir_path(__FILE__));
define('PEAKFLOW_MAINTENANCE_URL', plugin_dir_url(__FILE__));

require_once PEAKFLOW_MAINTENANCE_PATH . 'includes/class-peakflow-maintenance.php';

Peakflow_Maintenance::boot();
