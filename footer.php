<?php

/**
 * Chiusura del documento. Il footer visibile è in template-parts/layout/footer.php
 * (footer-minimal per le landing: get_footer('minimal')).
 *
 * @var array<string, mixed> $args
 */

declare(strict_types=1);

$feesbeeVariant = isset($args['variant']) && is_string($args['variant']) ? $args['variant'] : 'default';
?>
</main>
<?php get_template_part('template-parts/layout/footer', $feesbeeVariant === 'minimal' ? 'minimal' : null); ?>
<?php get_template_part('template-parts/components/style-switcher'); ?>
<?php wp_footer(); ?>
</body>
</html>
