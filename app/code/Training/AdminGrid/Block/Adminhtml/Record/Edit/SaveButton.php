<?php

namespace Training\AdminGrid\Block\Adminhtml\Record\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class SaveButton implements ButtonProviderInterface
{
    public function getButtonData()
    {
        return [
            'label' => __('Save Record'),
            'class' => 'save primary',
            'sort_order' => 90,
            'data_attribute' => [
                'mage-init' => [
                    'button' => ['event' => 'save']
                ]
            ]
        ];
    }
}