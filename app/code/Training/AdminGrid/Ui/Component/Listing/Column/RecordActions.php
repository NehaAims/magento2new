<?php

namespace Training\AdminGrid\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Ui\Component\Listing\Columns\Column;

class RecordActions extends Column
{
    const EDIT_URL = 'customrecord/record/edit';
    const DELETE_URL = 'customrecord/record/delete';

    protected $urlBuilder;

    public function __construct(
        \Magento\Framework\View\Element\UiComponent\ContextInterface $context,
        \Magento\Framework\View\Element\UiComponentFactory $uiComponentFactory,
        UrlInterface $urlBuilder,
        array $components = [],
        array $data = []
    ) {
        $this->urlBuilder = $urlBuilder;

        parent::__construct(
            $context,
            $uiComponentFactory,
            $components,
            $data
        );
    }

    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {

            foreach ($dataSource['data']['items'] as & $item) {

                $id = $item['record_id'];

                $item[$this->getData('name')] = [

                    'edit' => [
                        'href' => $this->urlBuilder->getUrl(
                            self::EDIT_URL,
                            ['id' => $id]
                        ),
                        'label' => __('Edit')
                    ],

                    'delete' => [
                        'href' => $this->urlBuilder->getUrl(
                            self::DELETE_URL,
                            ['id' => $id]
                        ),
                        'label' => __('Delete'),
                        'confirm' => [
                            'title' => __('Delete Record'),
                            'message' => __('Are you sure you want to delete this record?')
                        ]
                    ]
                ];
            }
        }

        return $dataSource;
    }
}