<?php

/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/14/19
 * Time: 2:09 PM
 */

namespace Modules\Accounting\Settings;

class SettingsLinks
{
    protected $links;

    public function __construct() {}

    public function get_links()
    {
        return [

            // "accounting/branch_transfer/configure_transfer" => 'Branch Transfer',
            // "accounting/branch_transfer/branch_transfer_list" => 'Branch Transfer List',
            // "accounting/cash_advance/configure_cash_advance" => 'Cash Advance',
        ];

    }
}
