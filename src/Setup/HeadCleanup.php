<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Contracts\Service;

/**
 * Toglie da <head> quello che il sito non usa (emoji, RSD, generator, oEmbed discovery…).
 */
final class HeadCleanup implements Service
{
    public function register(): void
    {
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'wp_shortlink_wp_head');
        remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');
        remove_action('wp_head', 'wp_oembed_add_discovery_links');
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_styles', 'print_emoji_styles');
        remove_filter('the_content_feed', 'wp_staticize_emoji');
        remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
        add_filter('emoji_svg_url', '__return_false');

        // Il tema non usa gli stili globali/SVG dei blocchi core sul frontend.
        remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');
        add_action('wp_enqueue_scripts', static function (): void {
            wp_dequeue_style('classic-theme-styles');
        }, 20);
    }
}
