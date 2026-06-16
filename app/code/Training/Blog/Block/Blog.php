<?php

namespace Training\Blog\Block;

use Magento\Framework\View\Element\Template;
use Training\Blog\Helper\Data;
use Training\Blog\Model\ResourceModel\Blog\CollectionFactory as CollectionFactory;


class Blog extends Template
{
    protected $helper;
    protected $blogCollectionFactory;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        Data $helper,
        CollectionFactory $blogCollectionFactory,
        array $data = []
    ) {
        $this->helper = $helper;
        $this->blogCollectionFactory = $blogCollectionFactory;
        parent::__construct($context, $data);
    }

  

    // public function __construct(
    //     \Magento\Framework\View\Element\Template\Context $context,
    //     Data $helper,
    //     array $data = []
    // ) {
    //     $this->helper = $helper;
    //     parent::__construct($context, $data);
    // }

    public function isModuleEnabled()
    {
        return $this->helper->isEnabled();
    }

    public function getMessage()
    {
        return "Welcome to Frontend Training Blog";
    }

    public function getBlogs()
    {
        return $this->blogCollectionFactory->create();
    }
}