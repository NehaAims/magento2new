<?php

namespace Training\Blog\Model;

use Training\Blog\Helper\Data;

class CustomData extends Data
{
    public function getMessage()
    {
        return "Hello Training Blog";
    }
}