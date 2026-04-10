<?php

if (!defined('ABSPATH')) {
    exit;
}

class Peakflow_Maintenance
{
    const OPTION_KEY = 'peakflow_maintenance_settings';

    /**
     * Boot plugin.
     *
     * @return void
     */
    public static function boot()
    {
        $instance = new self();
        $instance->register_hooks();
    }

    /**
     * Register WordPress hooks.
     *
     * @return void
     */
    public function register_hooks()
    {
        register_activation_hook(PEAKFLOW_MAINTENANCE_FILE, array($this, 'activate'));

        add_action('admin_menu', array($this, 'register_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('template_redirect', array($this, 'maybe_render_parking_page'), 0);
    }

    /**
     * Create default settings on activation.
     *
     * @return void
     */
    public function activate()
    {
        $settings = get_option(self::OPTION_KEY, array());
        update_option(self::OPTION_KEY, wp_parse_args($settings, $this->get_default_settings()));
    }

    /**
     * Default plugin settings.
     *
     * @return array<string,mixed>
     */
    private function get_default_settings()
    {
        return array(
            'enabled'          => 0,
            'mode'             => 'coming_soon',
            'site_title'       => get_bloginfo('name'),
            'headline'         => __('We are launching soon', 'peakflow-maintenance'),
            'description'      => __('Our website is being polished. Please check back shortly.', 'peakflow-maintenance'),
            'button_text'      => '',
            'button_url'       => '',
            'background_color' => '#0f172a',
            'text_color'       => '#e2e8f0',
            'accent_color'     => '#22d3ee',
            'logo_url'         => '',
            'custom_css'       => '',
            'noindex'          => 1,
        );
    }

    /**
     * Get current settings merged with defaults.
     *
     * @return array<string,mixed>
     */
    private function get_settings()
    {
        $settings = get_option(self::OPTION_KEY, array());
        return wp_parse_args($settings, $this->get_default_settings());
    }

    /**
     * Register admin settings page.
     *
     * @return void
     */
    public function register_admin_menu()
    {
        add_options_page(
            __('Peakflow Maintenance', 'peakflow-maintenance'),
            __('Peakflow Maintenance', 'peakflow-maintenance'),
            'manage_options',
            'peakflow-maintenance',
            array($this, 'render_settings_page')
        );
    }

    /**
     * Register settings and fields.
     *
     * @return void
     */
    public function register_settings()
    {
        register_setting(
            'peakflow_maintenance_group',
            self::OPTION_KEY,
            array($this, 'sanitize_settings')
        );

        add_settings_section(
            'peakflow_maintenance_main',
            __('Parking Page Settings', 'peakflow-maintenance'),
            '__return_false',
            'peakflow-maintenance'
        );

        $fields = array(
            'enabled'          => __('Enable Parking Page', 'peakflow-maintenance'),
            'mode'             => __('Mode', 'peakflow-maintenance'),
            'site_title'       => __('Browser/Page Title', 'peakflow-maintenance'),
            'headline'         => __('Main Heading', 'peakflow-maintenance'),
            'description'      => __('Description', 'peakflow-maintenance'),
            'button_text'      => __('Button Text (optional)', 'peakflow-maintenance'),
            'button_url'       => __('Button URL (optional)', 'peakflow-maintenance'),
            'logo_url'         => __('Logo URL (optional)', 'peakflow-maintenance'),
            'background_color' => __('Background Color', 'peakflow-maintenance'),
            'text_color'       => __('Text Color', 'peakflow-maintenance'),
            'accent_color'     => __('Accent Color', 'peakflow-maintenance'),
            'custom_css'       => __('Custom CSS', 'peakflow-maintenance'),
            'noindex'          => __('Noindex / Nofollow', 'peakflow-maintenance'),
        );

        foreach ($fields as $key => $label) {
            add_settings_field(
                'peakflow_maintenance_' . $key,
                $label,
                array($this, 'render_field'),
                'peakflow-maintenance',
                'peakflow_maintenance_main',
                array('key' => $key)
            );
        }
    }

    /**
     * Sanitize settings before saving.
     *
     * @param array<string,mixed> $input Input settings.
     * @return array<string,mixed>
     */
    public function sanitize_settings($input)
    {
        $defaults = $this->get_default_settings();
        $output   = array();

        $output['enabled']          = empty($input['enabled']) ? 0 : 1;
        $output['mode']             = (isset($input['mode']) && in_array($input['mode'], array('coming_soon', 'maintenance'), true)) ? $input['mode'] : $defaults['mode'];
        $output['site_title']       = sanitize_text_field($input['site_title'] ?? $defaults['site_title']);
        $output['headline']         = sanitize_text_field($input['headline'] ?? $defaults['headline']);
        $output['description']      = sanitize_textarea_field($input['description'] ?? $defaults['description']);
        $output['button_text']      = sanitize_text_field($input['button_text'] ?? '');
        $output['button_url']       = esc_url_raw($input['button_url'] ?? '');
        $output['logo_url']         = esc_url_raw($input['logo_url'] ?? '');
        $output['background_color'] = sanitize_hex_color($input['background_color'] ?? '') ?: $defaults['background_color'];
        $output['text_color']       = sanitize_hex_color($input['text_color'] ?? '') ?: $defaults['text_color'];
        $output['accent_color']     = sanitize_hex_color($input['accent_color'] ?? '') ?: $defaults['accent_color'];
        $output['custom_css']       = wp_strip_all_tags($input['custom_css'] ?? '');
        $output['noindex']          = empty($input['noindex']) ? 0 : 1;

        return $output;
    }

    /**
     * Render a settings field based on field key.
     *
     * @param array<string,string> $args Field args.
     * @return void
     */
    public function render_field($args)
    {
        $key      = $args['key'];
        $settings = $this->get_settings();
        $name     = self::OPTION_KEY . '[' . $key . ']';
        $value    = $settings[$key];

        switch ($key) {
            case 'enabled':
            case 'noindex':
                printf(
                    '<label><input type="checkbox" name="%1$s" value="1" %2$s /> %3$s</label>',
                    esc_attr($name),
                    checked(1, (int) $value, false),
                    esc_html__('Enabled', 'peakflow-maintenance')
                );
                break;

            case 'mode':
                ?>
                <select name="<?php echo esc_attr($name); ?>">
                    <option value="coming_soon" <?php selected($value, 'coming_soon'); ?>><?php esc_html_e('Coming Soon', 'peakflow-maintenance'); ?></option>
                    <option value="maintenance" <?php selected($value, 'maintenance'); ?>><?php esc_html_e('Maintenance', 'peakflow-maintenance'); ?></option>
                </select>
                <?php
                break;

            case 'description':
            case 'custom_css':
                printf(
                    '<textarea name="%1$s" rows="%2$d" cols="50" class="large-text code">%3$s</textarea>',
                    esc_attr($name),
                    $key === 'custom_css' ? 8 : 4,
                    esc_textarea((string) $value)
                );
                break;

            case 'background_color':
            case 'text_color':
            case 'accent_color':
                printf(
                    '<input type="text" name="%1$s" value="%2$s" class="regular-text" placeholder="#000000" />',
                    esc_attr($name),
                    esc_attr((string) $value)
                );
                break;

            default:
                printf(
                    '<input type="text" name="%1$s" value="%2$s" class="regular-text" />',
                    esc_attr($name),
                    esc_attr((string) $value)
                );
                break;
        }
    }

    /**
     * Render settings page.
     *
     * @return void
     */
    public function render_settings_page()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Peakflow Maintenance', 'peakflow-maintenance'); ?></h1>
            <p><?php esc_html_e('Configure a clean one-page Coming Soon or Maintenance screen.', 'peakflow-maintenance'); ?></p>
            <form method="post" action="options.php">
                <?php
                settings_fields('peakflow_maintenance_group');
                do_settings_sections('peakflow-maintenance');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Decide whether we should show parking page.
     *
     * @return bool
     */
    private function should_bypass()
    {
        if (is_admin() || wp_doing_ajax() || wp_doing_cron() || (defined('REST_REQUEST') && REST_REQUEST)) {
            return true;
        }

        if (is_user_logged_in() && current_user_can('manage_options')) {
            return true;
        }

        return false;
    }

    /**
     * Render frontend maintenance page.
     *
     * @return void
     */
    public function maybe_render_parking_page()
    {
        $settings = $this->get_settings();

        if (empty($settings['enabled']) || $this->should_bypass()) {
            return;
        }

        if (!empty($settings['noindex'])) {
            header('X-Robots-Tag: noindex, nofollow', true);
        }

        nocache_headers();

        if ($settings['mode'] === 'maintenance') {
            status_header(503);
        } else {
            status_header(200);
        }

        $template_file = PEAKFLOW_MAINTENANCE_PATH . 'templates/parking-page.php';

        if (file_exists($template_file)) {
            include $template_file;
        } else {
            echo esc_html__('Maintenance mode is enabled.', 'peakflow-maintenance');
        }
        exit;
    }
}
