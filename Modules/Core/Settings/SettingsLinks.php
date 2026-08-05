<?php

/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/14/19
 * Time: 2:09 PM
 */

namespace Modules\Core\Settings;

class SettingsLinks
{
    protected $links;

    public function __construct() {}

    public function get_links()
    {
        return [
            'currency' => 'Currency',
            'payment_type' => 'Payment type',
        ];

    }
}
