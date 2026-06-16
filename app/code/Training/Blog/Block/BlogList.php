<?php

namespace Training\Blog\Block;

use Magento\Framework\View\Element\Template;
use Training\Blog\Helper\Data as BlogHelper;
use Training\Blog\Model\ResourceModel\Blog\CollectionFactory;

class BlogList extends Template
{
    protected $collectionFactory;
    protected $helper;

    public function __construct(
        Template\Context $context,
        BlogHelper $helper,
        CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->helper = $helper;
        $this->collectionFactory = $collectionFactory;
        parent::__construct($context, $data);
    }

    protected function _prepareLayout()
    {
        parent::_prepareLayout();

        $pager = $this->getLayout()->createBlock(
            \Magento\Theme\Block\Html\Pager::class,
            'blog.pager'
        );

        $pager->setAvailableLimit([6 => 6, 12 => 12, 24 => 24]);
        $pager->setCollection($this->getBlogs());

        $this->setChild('pager', $pager);

        return $this;
    }

    public function getBlogs()
    {
        $collection = $this->collectionFactory->create();
        $collection->setPageSize(6);
        $collection->setCurPage($this->getRequest()->getParam('p', 1));
        return $collection;
    }

    public function getMessage()
    {
        return $this->helper->getMessage();
    }
}
