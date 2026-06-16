<?php

namespace Training\AdminGrid\Ui\DataProvider;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Training\AdminGrid\Model\ResourceModel\Record\CollectionFactory;

class RecordDataProvider extends AbstractDataProvider
{
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();

        parent::__construct(
            $name,
            $primaryFieldName,
            $requestFieldName,
            $meta,
            $data
        );
    }

    public function getData()
    {
        return $this->collection->toArray();
    }
}