<?php
/**
 * Plugin Name: Login Customizer Lite
 * Description: Customize your WordPress login page with logo, background, and color options.
 * Version: 1.0.1
 * Author: Jeet Vaja
 * License: GPLv2 or later
 * Text Domain: login-customizer-lite
 */

if (!defined('ABSPATH')) exit;

class LCL_Main {
    public function __construct() {
        require_once plugin_dir_path(__FILE__) . 'admin/class-lcl-admin.php';
        require_once plugin_dir_path(__FILE__) . 'public/class-lcl-public.php';
        new LCL_Admin();
        new LCL_Public();
    }
}
new LCL_Main();
