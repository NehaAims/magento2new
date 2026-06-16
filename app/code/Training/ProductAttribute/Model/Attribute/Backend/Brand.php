<?php
declare(strict_types=1);

namespace Training\ProductAttribute\Model\Attribute\Backend;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\Backend\AbstractBackend;
use Magento\Framework\Exception\LocalizedException;

class Brand extends AbstractBackend
{
    /**
     * @param Product @object
     * @throws LocalizedException
     */
    public function validate($object)
    {
        $value =$object->getData($this->getAttribute()->getAttributeCode());
        // Be sure to validate that your ID number it is likely to be different

        // if (($object->getAttributeSetId() == 9) && ($value == 'fur')) {
        //     throw new LocalizedException(__('Bottoms cannot be fur'));
        // }
    }
}
