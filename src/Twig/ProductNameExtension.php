<?php

namespace App\Twig;

use App\Entity\Product;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Symfony\Component\HttpFoundation\RequestStack;

class ProductNameExtension extends AbstractExtension
{
    public function __construct(private RequestStack $requestStack)
    {
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('localizedName', [$this, 'getLocalizedName']),
        ];
    }

    public function getLocalizedName(Product $product): string
    {
        $locale = $this->requestStack->getCurrentRequest()?->getLocale() ?? 'fr';
        
        if ($locale === 'en') {
            return $product->getNameEn() ?? $product->getNameFr() ?? '';
        }
        
        return $product->getNameFr() ?? '';
    }
}
