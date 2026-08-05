<?php

/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/14/19
 * Time: 2:09 PM
 */

namespace Modules\User\Reports;

class ReportsLinks
{
    protected $links;

    public function __construct() {}

    public function get_links()
    {
        if (auth()->user()->hasPermissionTo('user.reports.index') || auth()->user()->hasPermissionTo('user.reports.performance')) {
            // return [
            //     "report/user" => "ផលិតភាពការងារ",
            // ];
            return [];
        } else {
            return [];
        }

    }
}
