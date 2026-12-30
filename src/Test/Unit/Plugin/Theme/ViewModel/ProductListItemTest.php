<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductFilterUrlHyva\Test\Unit\Plugin\Theme\ViewModel;

use Hyva\Theme\ViewModel\ProductListItem as Subject;
use Infrangible\CatalogProductFilterUrl\Helper\Data;
use Infrangible\CatalogProductFilterUrlHyva\Plugin\Theme\ViewModel\ProductListItem;
use PHPUnit\Framework\TestCase;

/**
 * Tests the applied filters in the cache key of the products in product lists.
 */
class ProductListItemTest extends TestCase
{
    /**
     * The applied filters are part of the cache key.
     *
     * @return void
     */
    public function testAddsFiltersToCacheKey(): void
    {
        $this->assertSame(['item', 'color=60&93=60'], $this->getCacheKeyInfo('color=60&93=60'));
    }

    /**
     * The cache key stays the same without applied filters.
     *
     * @return void
     */
    public function testKeepsCacheKeyWithoutFilters(): void
    {
        $this->assertSame(['item'], $this->getCacheKeyInfo(''));
    }

    /**
     * Returns the cache key of a product for the query of the applied filters.
     *
     * @param string $query
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     */
    private function getCacheKeyInfo(string $query): array
    {
        $helper = $this->createStub(Data::class);
        $helper->method('extractQuery')->willReturn($query);

        $plugin = new ProductListItem($helper);

        return $plugin->afterGetItemCacheKeyInfo($this->createStub(Subject::class), ['item']);
    }
}
