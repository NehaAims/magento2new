<?php

namespace Training\CategoryApi\Model;

use Training\CategoryApi\Api\ProductByCategoryInterface;
use Magento\Catalog\Model\CategoryRepository;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;

class ProductByCategory implements ProductByCategoryInterface
{
    protected $categoryRepository;
    protected $productCollectionFactory;

    public function __construct(
        CategoryRepository $categoryRepository,
        CollectionFactory $productCollectionFactory
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->productCollectionFactory = $productCollectionFactory;
    }

    public function getProducts($categoryId)
    {
        $category = $this->categoryRepository->get($categoryId);

        $collection = $this->productCollectionFactory->create();

        $collection->addAttributeToSelect(['name', 'sku', 'price']);

        $collection->addCategoriesFilter([
            'in' => [$categoryId]
        ]);

        $products = [];

        foreach ($collection as $product) {
            $products[] = [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'sku' => $product->getSku(),
                'price' => $product->getPrice()
            ];
        }

        return $products;
    }
}