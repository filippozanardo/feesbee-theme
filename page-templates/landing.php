<?php

/**
 * Template Name: Landing (header e footer ridotti)
 *
 * Landing di campagna: come page.php, ma con header-minimal (logo e accesso) e footer-minimal (note legali),
 * così chi arriva da un annuncio ha una sola strada: la CTA.
 */

declare(strict_types=1);

get_header('minimal');

while (have_posts()) :
    the_post();
    the_content();
endwhile;

get_footer('minimal');
