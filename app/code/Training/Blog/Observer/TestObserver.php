<?php

namespace Training\Blog\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class TestObserver implements ObserverInterface
{
    public function execute(Observer $observer)
    {
        file_put_contents(
            BP . '/var/log/training.log',
            "Observer Executed\n",
            FILE_APPEND
        );
    }
}