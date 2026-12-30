<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductFilterUrlHyva\Plugin\Theme\ViewModel;

use Hyva\Theme\ViewModel\ProductListItem as Subject;
use Infrangible\CatalogProductFilterUrl\Helper\Data;

/**
 * Hyvä caches the HTML of every product in product lists; the links in it contain the applied filters, so the HTML is
 * cached for every combination of filters.
 */
class ProductListItem
{
    /**
     * @param Data $helper
     */
    public function __construct(protected Data $helper)
    {
    }

    /**
     * Adds the applied filters to the cache key of the product.
     *
     * @param Subject $subject
     * @param array $result
     * @phpstan-param array<int|string, mixed> $result
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetItemCacheKeyInfo(Subject $subject, array $result): array
    {
        $query = $this->helper->extractQuery();

        if ($query !== '') {
            $result[] = $query;
        }

        return $result;
    }
}
