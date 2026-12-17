<?php

declare(strict_types=1);

namespace Feesbee\Seo;

use Feesbee\Contracts\Service;
use Feesbee\PostTypes\Faq;
use Feesbee\Setup\Robots;
use Feesbee\Taxonomies\FaqCategoria;

/**
 * Integrazione con Rank Math SEO: il tema non stampa title, meta, Open Graph né JSON-LD propri,
 * li lascia al plugin e gli passa solo quello che sa lui.
 *
 * - noindex delle pagine con meta _feesbee_noindex (Setup\Robots), anche col plugin attivo;
 * - SoftwareApplication con i piani di "Piani e prezzi" su home e /prezzi/;
 * - FAQPage dalle domande mostrate dai blocchi faq e faq-categories della pagina (una sola per pagina).
 *
 * Senza Rank Math non fa nulla: restano il <title> di WordPress e il robots di Setup\Robots.
 */
final class RankMath implements Service
{
    /** Pagine (percorso) con lo schema SoftwareApplication, oltre alla home. */
    private const array APP_PAGES = ['prezzi'];

    public function register(): void
    {
        if (!defined('RANK_MATH_VERSION')) {
            return;
        }

        add_filter('rank_math/frontend/robots', $this->robots(...));
        add_filter('rank_math/json_ld', $this->jsonLd(...), 99);
        // Organization, WebSite e WebPage su ogni pagina, anche dove lo schema di Rank Math è "nessuno".
        add_filter('rank_math/schema/add_global_entities', '__return_true');
    }

    /**
     * @param array<string, string> $robots
     * @return array<string, string>
     */
    private function robots(array $robots): array
    {
        if (is_singular() && get_post_meta((int) get_queried_object_id(), Robots::META, true) === '1') {
            $robots['index'] = 'noindex';
            $robots['follow'] = 'follow';
        }

        return $robots;
    }

    /**
     * @param array<string, mixed> $data entità del grafo JSON-LD di Rank Math
     * @return array<string, mixed>
     */
    private function jsonLd(array $data): array
    {
        if (!is_singular()) {
            return $data;
        }
        $post = get_queried_object();
        if (!$post instanceof \WP_Post) {
            return $data;
        }

        if (is_front_page() || ($post->post_type === 'page' && in_array(get_page_uri($post), self::APP_PAGES, true))) {
            $app = $this->softwareApplication();
            if ($app !== null) {
                $data['feesbeeApp'] = $app;
            }
        }

        if (!$this->hasFaqPage($data)) {
            $faq = $this->faqPage($post);
            if ($faq !== null) {
                $data['feesbeeFaq'] = $faq;
            }
        }

        return $data;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function softwareApplication(): ?array
    {
        $offers = [];
        $plans = function_exists('get_field') ? get_field('plans', 'option') : null;
        $pricing = get_page_by_path(self::APP_PAGES[0]);
        foreach (is_array($plans) ? $plans : [] as $plan) {
            if (!is_array($plan) || empty($plan['name']) || !is_numeric($plan['price_month'] ?? null)) {
                continue;
            }
            $price = number_format((float) $plan['price_month'], 2, '.', '');
            $offers[] = [
                '@type' => 'Offer',
                'name' => (string) $plan['name'],
                'price' => $price,
                'priceCurrency' => 'EUR',
                'priceSpecification' => [
                    '@type' => 'UnitPriceSpecification',
                    'price' => $price,
                    'priceCurrency' => 'EUR',
                    'billingDuration' => 'P1M',
                    'valueAddedTaxIncluded' => false,
                ],
                'url' => $pricing ? (string) get_permalink($pricing) : home_url('/'),
            ];
        }
        if ($offers === []) {
            return null;
        }

        return [
            '@type' => 'SoftwareApplication',
            '@id' => home_url('/#software'),
            'name' => 'Feesbee',
            'description' => 'Software online per la fatturazione elettronica: fatture attive e passive allo SdI, '
                . 'Sistema Tessera Sanitaria, report e stima delle imposte.',
            'url' => home_url('/'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'inLanguage' => 'it-IT',
            'publisher' => ['@id' => home_url('/#organization')],
            'offers' => $offers,
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    private function hasFaqPage(array $data): bool
    {
        foreach ($data as $entity) {
            if (is_array($entity) && ($entity['@type'] ?? null) === 'FAQPage') {
                return true;
            }
        }

        return false;
    }

    /**
     * Domande dei blocchi feesbee/faq (categoria e numero impostati nel blocco) e feesbee/faq-categories (tutte).
     *
     * @return array<string, mixed>|null
     */
    private function faqPage(\WP_Post $post): ?array
    {
        if (!has_block('feesbee/faq', $post) && !has_block('feesbee/faq-categories', $post)) {
            return null;
        }

        $questions = [];
        foreach (parse_blocks($post->post_content) as $block) {
            $data = (array) ($block['attrs']['data'] ?? []);
            $faqs = match ($block['blockName']) {
                'feesbee/faq' => Faq::posts((int) ($data['category'] ?? 0), (int) ($data['limit'] ?? 6)),
                'feesbee/faq-categories' => $this->categorizedFaqs(),
                default => [],
            };
            foreach ($faqs as $faq) {
                $question = get_the_title($faq);
                $answer = trim(html_entity_decode(wp_strip_all_tags($faq->post_content), ENT_QUOTES, 'UTF-8'));
                if ($question !== '' && $answer !== '' && !isset($questions[$question])) {
                    $questions[$question] = [
                        '@type' => 'Question',
                        'name' => $question,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
                    ];
                }
            }
        }
        if ($questions === []) {
            return null;
        }

        return [
            '@type' => 'FAQPage',
            '@id' => get_permalink($post) . '#faq',
            'mainEntity' => array_values($questions),
        ];
    }

    /**
     * Le FAQ come le mostra faq-categories: per categoria, nell'ordine delle categorie.
     *
     * @return list<\WP_Post>
     */
    private function categorizedFaqs(): array
    {
        $faqs = [];
        $terms = get_terms(['taxonomy' => FaqCategoria::NAME, 'hide_empty' => true]);
        foreach (is_array($terms) ? $terms : [] as $term) {
            array_push($faqs, ...Faq::posts($term->term_id));
        }

        return $faqs;
    }
}
