<?php

namespace Training\Blog\Controller\Blog;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Training\Blog\Model\BlogFactory;

class Save extends Action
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

            $data = $this->getRequest()->getPostValue();

            $blog = $this->blogFactory->create();

            if (!empty($data['id'])) {
                $blog->load($data['id']);
            }

            $blog->setData('title', $data['title']);
            $blog->setData('description', $data['description']);
            $blog->setData('created_date',$data['created_at']);

            $blog->save();

            $this->messageManager->addSuccessMessage(
                __('Blog saved successfully.')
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