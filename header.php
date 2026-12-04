<?php

/**
 * Apertura del documento. L'header visibile è in template-parts/layout/header.php
 * (o header-minimal.php per le landing: get_header('minimal')).
 *
 * @var array<string, mixed> $args
 */

declare(strict_types=1);

$feesbeeVariant = isset($args['variant']) && is_string($args['variant']) ? $args['variant'] : 'default';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#contenuto"><?php esc_html_e('Vai al contenuto', 'feesbee'); ?></a>
<?php get_template_part('template-parts/layout/header', $feesbeeVariant === 'minimal' ? 'minimal' : null); ?>
<main id="contenuto">
