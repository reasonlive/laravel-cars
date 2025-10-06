<?php

namespace App\Dto\Products;

use App\Imports\ImportStrategy;

class BitrixProductDto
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

    public function __construct(object $bitrixProduct)
    {
    }

    public function import(ImportStrategy $strategy): void
    {
        $strategy->handleRow($this->params);
    }
}
