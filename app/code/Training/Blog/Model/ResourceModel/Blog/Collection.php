<?php

namespace Training\Blog\Model\ResourceModel\Blog;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Training\Blog\Model\Blog::class,
            \Training\Blog\Model\ResourceModel\Blog::class
        );
    }
}