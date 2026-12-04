<?php

declare(strict_types=1);

namespace Feesbee\Navigation;

/**
 * Voce di menu già pronta per i template (niente WP_Post nei template).
 */
final readonly class MenuItem
{
    /**
     * @param list<string> $classes
     * @param list<MenuItem> $children
     */
    public function __construct(
        public int $id,
        public string $title,
        public string $url,
        public string $description = '',
        public array $classes = [],
        public string $target = '',
        public bool $current = false,
        public array $children = [],
    ) {
    }

    public function hasChildren(): bool
    {
        return $this->children !== [];
    }

    public function hasClass(string $class): bool
    {
        return in_array($class, $this->classes, true);
    }

    /**
     * Layout del pannello mega menu, dalle "Classi CSS" della voce di primo livello:
     * mega-columns (default), mega-cards, mega-links.
     */
    public function megaLayout(): string
    {
        foreach (['mega-cards', 'mega-links', 'mega-columns'] as $layout) {
            if ($this->hasClass($layout)) {
                return $layout;
            }
        }

        return 'mega-columns';
    }

    public function linkAttrs(): string
    {
        $attrs = $this->target === '_blank' ? ' target="_blank" rel="noopener"' : '';

        return $attrs . ($this->current ? ' aria-current="page"' : '');
    }

    /**
     * @param list<MenuItem> $children
     */
    public function withChildren(array $children): self
    {
        return new self(
            $this->id,
            $this->title,
            $this->url,
            $this->description,
            $this->classes,
            $this->target,
            $this->current,
            $children,
        );
    }
}
