<?php
/*
Plugin Name: Red Square Plugin
Description: Adds a [red-square] shortcode to display a customizable red square. Includes a settings page with free and premium tiers.
Version: 1.0
Author: Your Name
*/

if (!defined('ABSPATH')) exit;

// Register shortcode
function rsp_red_square_shortcode($atts) {
    $options = get_option('rsp_settings');
    $width = isset($options['width']) ? intval($options['width']) : 100;
    $height = isset($options['height']) ? intval($options['height']) : 100;
    // Premium options (disabled for now)
    $color = 'red';
    $border_radius = '0px';
    $html = '<div style="display:flex;justify-content:center;align-items:center;background:blue;width:100%;height:200px;">
        <div style="width:' . $width . 'px;height:' . $height . 'px;background:' . $color . ';border-radius:' . $border_radius . '"></div>
    </div>';
    return $html;
}
add_shortcode('red-square', 'rsp_red_square_shortcode');

// Add settings page
add_action('admin_menu', function() {
    add_options_page('Red Square Settings', 'Red Square', 'manage_options', 'red-square-settings', 'rsp_settings_page');
});

function rsp_settings_page() {
    $options = get_option('rsp_settings');
    ?>
    <div class="wrap">
        <h1>Red Square Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('rsp_settings_group'); ?>
            <?php do_settings_sections('red-square-settings'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Width (px)</th>
                    <td><input type="number" name="rsp_settings[width]" value="<?php echo esc_attr($options['width'] ?? 100); ?>" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Height (px)</th>
                    <td><input type="number" name="rsp_settings[height]" value="<?php echo esc_attr($options['height'] ?? 100); ?>" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Color <span style="color:gray">(Premium)</span></th>
                    <td><input type="text" value="red" disabled style="background:#eee" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Border Radius <span style="color:gray">(Premium)</span></th>
                    <td><input type="text" value="0px" disabled style="background:#eee" /></td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

add_action('admin_init', function() {
    register_setting('rsp_settings_group', 'rsp_settings');
});
