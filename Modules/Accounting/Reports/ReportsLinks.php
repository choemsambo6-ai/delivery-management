<?php

/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/14/19
 * Time: 2:09 PM
 */

namespace Modules\Accounting\Reports;

class ReportsLinks
{
    protected $links;

    public function __construct() {}

    public function get_links()
    {
        if (auth()->user()->can('accounting.reports.income_statement') || auth()->user()->can('accounting.reports.trial_balance')
        || auth()->user()->can('accounting.reports.balance_sheet') || auth()->user()->can('accounting.reports.ledger')) {
            return [
                'report/accounting' => 'ហិរញ្ញវត្ថុ',
            ];
        } else {
            return [];
        }

    }
}
