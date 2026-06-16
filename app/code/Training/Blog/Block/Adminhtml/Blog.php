<?php

namespace Training\Blog\Block\Adminhtml;

use Magento\Backend\Block\Template;

class Blog extends Template
{
    public function getMessage()
    {
        return "Welcome to Training Blog Module";
    }
}