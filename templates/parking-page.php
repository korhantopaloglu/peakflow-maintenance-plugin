<?php
if (!defined('ABSPATH')) {
    exit;
}

$settings = get_option(Peakflow_Maintenance::OPTION_KEY, array());
$settings = wp_parse_args($settings, array(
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
));

$mode_label = $settings['mode'] === 'maintenance'
    ? __('Under Maintenance', 'peakflow-maintenance')
    : __('Coming Soon', 'peakflow-maintenance');
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html($settings['site_title']); ?></title>
    <link rel="stylesheet" href="<?php echo esc_url(PEAKFLOW_MAINTENANCE_URL . 'assets/css/parking-page.css'); ?>?ver=<?php echo esc_attr(PEAKFLOW_MAINTENANCE_VERSION); ?>">
    <style>
        :root {
            --pf-bg: <?php echo esc_html($settings['background_color']); ?>;
            --pf-text: <?php echo esc_html($settings['text_color']); ?>;
            --pf-accent: <?php echo esc_html($settings['accent_color']); ?>;
        }
        <?php echo wp_strip_all_tags((string) $settings['custom_css']); ?>
    </style>
    <?php wp_head(); ?>
</head>
<body class="pf-body">
    <main class="pf-wrap">
        <div class="pf-card">
            <span class="pf-pill"><?php echo esc_html($mode_label); ?></span>
            <?php if (!empty($settings['logo_url'])) : ?>
                <img class="pf-logo" src="<?php echo esc_url($settings['logo_url']); ?>" alt="<?php echo esc_attr($settings['site_title']); ?>">
            <?php endif; ?>
            <h1 class="pf-title"><?php echo esc_html($settings['headline']); ?></h1>
            <p class="pf-description"><?php echo esc_html($settings['description']); ?></p>

            <?php if (!empty($settings['button_text']) && !empty($settings['button_url'])) : ?>
                <a class="pf-btn" href="<?php echo esc_url($settings['button_url']); ?>">
                    <?php echo esc_html($settings['button_text']); ?>
                </a>
            <?php endif; ?>
        </div>
    </main>
    <?php wp_footer(); ?>
</body>
</html>
