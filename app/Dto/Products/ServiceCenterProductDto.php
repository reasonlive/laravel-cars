<?php

namespace App\Dto\Products;

use App\Imports\ImportStrategy;

class ServiceCenterProductDto
{
    protected array $params = [
        'name_center',
        'brand',
        'parent_category',
        'product_name',
        'sku',
        'product_price',
        'product_discounted_price',
        'short_description',
        'description',
        'characteristics',
        'img',
        'in_stock'
    ];

    public function __construct(array $product)
    {
        $this->params['name_center'] = trim($product['name_center'] ?? '');
        $this->params['brand'] = trim($product['brand'] ?? '');
        $this->params['parent_category'] = trim($product['parent_category'] ?? '');
        $this->params['product_name'] = trim($product['product_name'] ?? '');
        $this->params['sku'] = $product['sku'];
        $this->params['product_price'] = $product['product_price'] ?? 0;
        $this->params['product_discounted_price'] = $product['product_discounted_price'] ?? 0;
        $this->params['description'] = ($product['description'] ?? '') ?: $product['short_description'] ?? '';
        $this->params['characteristics'] = $product['characteristics'] ?? '';
        $this->params['img'] = $product['img'] ?? null;
        $this->params['in_stock'] = ($product['in_stock'] ?? null) ? 1 : 0;
    }

    public function import(ImportStrategy $strategy): void
    {
        $strategy->handleRow($this->params);
    }
}
