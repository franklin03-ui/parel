<?php

namespace App\Helpers;

class Helper
{
    public static function updatePageConfig($configs = [])
    {
        return '';
    }

    public static function appClasses()
    {
        return [
            'menuAttributes' => [
            'data-scroll' => 'true',
            'data-active' => 'menu',
               ],
            'layout' => 'contentNavbarLayout'
        ];
    }
}
