<?php

namespace Training\CategoryApi\Api;

interface ProductByCategoryInterface
{
    /**
     * @param int $categoryId
     * @return array
     */
    public function getProducts($categoryId);
}