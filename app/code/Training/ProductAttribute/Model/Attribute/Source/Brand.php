<?php
declare(strict_types=1);

namespace Training\ProductAttribute\Model\Attribute\Source;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

class Brand extends AbstractSource
{
    /**
     * Get all options
     *
     * @retrun array
     */
    public function getAllOptions(): array
    {
       if(!$this->_options){
           $this->_options = [
                            [
                    'label' => __('-- Please Select --'),
                    'value' => ''
                ],
               ['label'    => __('Nalli'),     'value' => 'Nalli'],
               ['label'    => __('Pothys'),    'value' => 'Pothys'],
               ['label'    => __('Fabindia'),       'value' => 'Fabindia'],
               ['label'    => __('Kalanjali'),        'value' => 'Kalanjali'],
               ['label'    => __('Biba'),       'value' => 'Biba'],
           ];
       }
       return $this->_options;
    }
}
