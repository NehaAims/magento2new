<?php
namespace Training\AdminGrid\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Record extends AbstractDb
{
    protected function _construct()
    {
        $this->_init(
            'training_custom_records',
            'record_id'
        );
    }
}