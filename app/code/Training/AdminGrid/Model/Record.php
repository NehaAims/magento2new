<?php

namespace Training\AdminGrid\Model;

use Magento\Framework\Model\AbstractModel;

class Record extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(
            \Training\AdminGrid\Model\ResourceModel\Record::class
        );
    }
}
