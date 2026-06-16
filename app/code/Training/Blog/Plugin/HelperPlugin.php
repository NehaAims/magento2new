<?php

namespace Training\Blog\Plugin;

class HelperPlugin
{

    // After Plugin

    // public function afterGetMessage(
    //     $subject,
    //     $result
    // ) {
    //     return $result . ' - Plugin Working';
    // }

    // Before Plugin

    // public function beforeGetMessage(
    //     $subject
    // )
    // {
    //     echo "Before Plugin Running<br>";
    // }


    // Around Plugin

    public function aroundGetMessage(
        $subject,
        $proceed
    )
    {
        return "Original Method Blocked";
    }
}