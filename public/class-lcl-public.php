<?php
if (!defined('ABSPATH')) exit;

class LCL_Public {

    private $option_name = 'lcl_settings';

    public function __construct() {
        add_action('login_enqueue_scripts', array($this, 'enqueue_styles'));
    }

    public function enqueue_styles() {
        wp_enqueue_style('lcl-login-css', plugin_dir_url(__FILE__) . 'css/login.css');

        $s = get_option($this->option_name, []);
        $bg   = isset($s['bg_color']) ? $s['bg_color'] : '#000000';
        $logo = isset($s['logo']) ? $s['logo'] : '';
        $btn  = isset($s['btn_color']) ? $s['btn_color'] : '#000000';

        $custom_css = "
            body.login {background-color: {$bg};}
            .login h1 a {background-image: url('{$logo}') !important; background-size: contain !important; width:200px !important; height:80px !important;}
            .wp-core-ui .button-primary {background: {$btn} !important; border-color: {$btn} !important;}
        ";
        wp_add_inline_style('lcl-login-css', $custom_css);
    }
}
