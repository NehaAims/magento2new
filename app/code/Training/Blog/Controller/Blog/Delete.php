<?php

namespace Training\Blog\Controller\Blog;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Training\Blog\Model\BlogFactory;

class Delete extends Action
{
    protected $blogFactory;

    public function __construct(
        Context $context,
        BlogFactory $blogFactory
    ) {
        parent::__construct($context);

        $this->blogFactory = $blogFactory;
    }

    public function execute()
    {
        try {

            $id = $this->getRequest()->getParam('id');

            $blog = $this->blogFactory->create();

            $blog->load($id);

            $blog->delete();

            $this->messageManager->addSuccessMessage(
                __('Blog deleted successfully.')
            );

        } catch (\Exception $e) {

            $this->messageManager->addErrorMessage(
                $e->getMessage()
            );
        }

        return $this->_redirect(
            'trainingblog/blog/index'
        );
    }
}