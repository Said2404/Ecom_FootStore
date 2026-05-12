<?php

namespace App\Twig;

use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class TranslationExtension extends AbstractExtension
{
    public function __construct(private TranslatorInterface $translator)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('translate_category', [$this, 'translateCategory']),
        ];
    }

    /**
     * Traduit le nom d'une catégorie
     */
    public function translateCategory(string $categoryName): string
    {
        $categoryMap = [
            'category.shoes_football' => 'category.shoes_football',
            'category.jerseys' => 'category.jerseys',
            'category.protections' => 'category.protections',
            'category.balls' => 'category.balls',
        ];

        $translationKey = $categoryMap[$categoryName] ?? null;

        if ($translationKey) {
            return $this->translator->trans($translationKey);
        }

        // Fallback: retourner le nom original si pas trouvé
        return $categoryName;
    }
}
