<?php
namespace Training\AdminGrid\Model\ResourceModel\Record;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Training\AdminGrid\Model\Record::class,
            \Training\AdminGrid\Model\ResourceModel\Record::class
        );
    }
}