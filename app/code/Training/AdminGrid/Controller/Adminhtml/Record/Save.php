<?php

namespace Training\AdminGrid\Controller\Adminhtml\Record;

use Magento\Backend\App\Action;
use Training\AdminGrid\Model\RecordFactory;
use Training\AdminGrid\Model\ResourceModel\Record as RecordResource;

class Save extends Action
{
    protected $recordFactory;
    protected $recordResource;

    public function __construct(
        Action\Context $context,
        RecordFactory $recordFactory,
        RecordResource $recordResource
    ) {
        parent::__construct($context);
        $this->recordFactory = $recordFactory;
        $this->recordResource = $recordResource;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();

        try {
            // Remove empty record_id to allow auto-increment
            if (isset($data['record_id']) && empty($data['record_id'])) {
                unset($data['record_id']);
            }

            if (!empty($data['created_at'])) {
                $data['created_at'] = date(
                    'Y-m-d',
                    strtotime($data['created_at'])
                );
            }

            unset($data['form_key']);

            $model = $this->recordFactory->create();
            $model->setData($data);

            $this->recordResource->save($model);

            $this->messageManager->addSuccessMessage(
                __('Record saved successfully.')
            );

        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(
                $e->getMessage()
            );
        }
        return $this->_redirect('*/*/');
    }
}