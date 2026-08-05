<?php

/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/14/19
 * Time: 2:09 PM
 */

namespace Modules\Client\Settings;

class SettingsLinks
{
    protected $links;

    public function __construct() {}

    public function get_links()
    {
        return [
            // "client/client_type" => 'Client type',
            // "client/title" => 'Title',
            // "client/profession" => 'Profession',
            // "client/client_relationship" => 'Client relationship',
            // "client/client_identification_type" => 'Client type',
        ];

    }
}
