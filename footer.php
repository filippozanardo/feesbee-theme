<?php

/**
 * Chiusura del documento. Il footer visibile è in template-parts/layout/footer.php
 * (footer-minimal per le landing: get_footer('minimal'); footer-cta se scelto in Impostazioni → Footer).
 *
 * @var array<string, mixed> $args
 */

declare(strict_types=1);

use Feesbee\Support\Settings;

$feesbeeVariant = isset($args['variant']) && is_string($args['variant']) ? $args['variant'] : Settings::footerStyle();
?>
</main>
<?php get_template_part('template-parts/layout/footer', in_array($feesbeeVariant, ['minimal', 'cta'], true) ? $feesbeeVariant : null); ?>
<?php get_template_part('template-parts/components/style-switcher'); ?>
<?php wp_footer(); ?>
</body>
</html>
