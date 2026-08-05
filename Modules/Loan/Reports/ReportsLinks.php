<?php

/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/14/19
 * Time: 2:09 PM
 */

namespace Modules\Loan\Reports;

class ReportsLinks
{
    protected $links;

    public function __construct() {}

    public function get_links()
    {
        if (auth()->user()->can('loan.loans.reports.collection_sheet')
        || auth()->user()->can('loan.loans.reports.repayments')
        || auth()->user()->can('loan.loans.reports.arrears')
        || auth()->user()->can('loan.loans.reports.disbursements')) {
            return [
               
            ];
        } else {
            return [];
        }
    }
}
