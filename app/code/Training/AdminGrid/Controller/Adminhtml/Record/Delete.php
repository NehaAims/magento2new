<?php

namespace Training\AdminGrid\Controller\Adminhtml\Record;

use Magento\Backend\App\Action;
use Training\AdminGrid\Model\RecordFactory;
use Training\AdminGrid\Model\ResourceModel\Record;

class Delete extends Action
{
    protected $recordFactory;
    protected $resource;

    public function __construct(
        Action\Context $context,
        RecordFactory $recordFactory,
        Record $resource
    ) {
        parent::__construct($context);

        $this->recordFactory = $recordFactory;
        $this->resource = $resource;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');

        if ($id) {

            try {

                $model = $this->recordFactory->create();

                $this->resource->load($model, $id);

                $this->resource->delete($model);

                $this->messageManager->addSuccessMessage(
                    __('Record deleted successfully.')
                );

            } catch (\Exception $e) {

                $this->messageManager->addErrorMessage(
                    $e->getMessage()
                );
            }
        }

        return $this->_redirect('*/*/');
    }
}