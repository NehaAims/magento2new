<?php

namespace Training\AdminGrid\Controller\Adminhtml\Record;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Action
{
    protected $resultPageFactory;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        $resultPage = $this->resultPageFactory->create();

        $title = $id ? __('Edit Record #%1', $id) : __('Add New Record');
        $resultPage->getConfig()->getTitle()->prepend($title);

        return $resultPage;
    }
}