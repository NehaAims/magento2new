<?php

namespace Training\Blog\Block;

use Magento\Framework\View\Element\Template;
use Training\Blog\Model\BlogFactory;

class BlogView extends Template
{
    protected $blogFactory;

    public function __construct(
        Template\Context $context,
        BlogFactory $blogFactory,
        array $data = []
    ) {
        $this->blogFactory = $blogFactory;
        parent::__construct($context, $data);
    }

    public function getBlog()
    {
        $id = $this->getRequest()->getParam('id');
        $blog = $this->blogFactory->create();
        if ($id) {
            $blog->load($id);
        }
        return $blog;
    }
}
