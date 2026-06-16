<?php

namespace Training\Blog\Block;

use Magento\Framework\View\Element\Template;
use Training\Blog\Model\BlogFactory as BlogFactory;

class Form extends Template
{
    protected $blogFactory;

    public function __construct(
        Template\Context $context,
        BlogFactory $blogFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);

        $this->blogFactory = $blogFactory;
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