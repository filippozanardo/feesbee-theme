<?php

/**
 * Casella del consenso privacy per i moduli. Link: pagina privacy di WordPress, altrimenti /privacy-policy/.
 *
 * @var array<string, mixed> $args  text
 */

declare(strict_types=1);

$url = get_privacy_policy_url() ?: home_url('/privacy-policy/');
?>
<label class="flex items-start gap-3 text-sm leading-relaxed"><input type="checkbox" name="consenso" value="sì" required class="mt-0.5 size-5 accent-[#1F1D1A]"> <span><?php esc_html_e('Ho letto e accetto la', 'feesbee'); ?> <a href="<?= esc_url($url) ?>" class="font-semibold underline">Privacy Policy</a>.</span></label>
