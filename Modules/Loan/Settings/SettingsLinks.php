<?php

/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/14/19
 * Time: 2:09 PM
 */

namespace Modules\Loan\Settings;

class SettingsLinks
{
    protected $links;

    public function __construct() {}

    public function get_links()
    {
        return [
            // "loan/fund" => 'Fund',
            // "loan/collateral_type" => 'Collateral type',
            // "loan/purpose" => 'Loan purpose',
            'loan/upload_qrcode' => 'QR Code By Branch',
            'delivery/zone' => 'Zone',
            'delivery/zone_type' => 'Zone Type',
            'delivery/reason_cancel' => 'Reason Cancel',
            'delivery/reason_cancel/remark' => 'Remark',
            'delivery/banner' => 'Banner',
            // "delivery/bank" => 'Bank',
            'accounting/end_off_days/index' => 'Exchange',
            'delivery/clear_data' => 'Clear Data',
        ];

    }
}
