<?php
/**
 * Created by PhpStorm.
 * User: tj
 * Date: 8/2/19
 * Time: 8:50 PM
 */

namespace Modules\Delivery\Widgets;

use Arrilot\Widgets\AbstractWidget;
use Illuminate\Support\Facades\DB;
use Modules\Delivery\Entities\Delivery;
use Illuminate\Support\Facades\Auth;
class DeliveryStatistics extends AbstractWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $Deliverys = Delivery::with('repayment_schedules')->where('Deliverys.branch_id',auth::user()->branch_id)->where('status','active')->get();
        return theme_view('Delivery::widgets.Delivery_statistics', [
            'config' => $this->config,
            'Deliverys' => $Deliverys
        ]);
    }
}