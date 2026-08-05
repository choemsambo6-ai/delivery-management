<?php
/**
 * Created by PhpStorm.
 * User: tj
 * Date: 8/2/19
 * Time: 8:50 PM
 */

namespace Modules\Delivery\Widgets;

use Arrilot\Widgets\AbstractWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Delivery\Charts\DeliveryCollectionOverviewBarChart;
use Modules\Delivery\Entities\Delivery;
use Modules\Delivery\Entities\DeliveryRepaymentSchedule;

class DeliveryCollectionOverview extends AbstractWidget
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
        $repayment_schedules = DeliveryRepaymentSchedule::join("Deliverys", "Deliverys.id", "Delivery_repayment_schedules.Delivery_id")
            ->selectRaw('Delivery_repayment_schedules.*')
            ->whereBetween('due_date', [Carbon::today()->startOfMonth(), Carbon::today()->endOfMonth()])
            ->where('Deliverys.status', 'active')
            ->get();
        $chart = new DeliveryCollectionOverviewBarChart();
        $labels = [];
        $start_date = Carbon::today()->subYearsNoOverflow(1);
        $expected = [];
        $actual = [];
        for ($i = 0; $i < 13; $i++) {
            $data = DeliveryRepaymentSchedule::join("Deliverys", "Deliverys.id", "Delivery_repayment_schedules.Delivery_id")
                ->whereBetween('due_date', [$start_date->startOfMonth()->format("Y-m-d"), $start_date->endOfMonth()->format("Y-m-d")])
                ->where('Deliverys.status', 'active')
                ->selectRaw('Delivery_repayment_schedules.*')
                ->get();
            $payments = 0 + $data->sum('principal_repaid_derived') + $data->sum('interest_repaid_derived') + $data->sum('fees_repaid_derived') + $data->sum('penalties_repaid_derived');
            $target = 0 + $data->sum('principal') + $data->sum('interest') + $data->sum('fees') + $data->sum('penalties');
            array_push($expected, round($target, 2));
            array_push($actual, round($payments, 2));
            array_push($labels, $start_date->format("M") . " " . $start_date->format("Y"));
            $start_date = $start_date->addMonthsNoOverflow(1);
        }
        $chart->labels(array_values($labels))->labelsRotation(-30);
        $chart->title(trans_choice('Delivery::general.collection', 1) . ' ' . trans_choice('Delivery::general.overview', 1));
        $chart->label(trans_choice('Delivery::general.amount', 1));
        $chart->dataset(trans_choice('Delivery::general.expected', 1), 'line', array_values($expected))->color('red');
        $chart->dataset(trans_choice('Delivery::general.actual', 1), 'line', array_values($actual))->color('green');

        return theme_view('Delivery::widgets.Delivery_collection_overview', [
            'config' => $this->config,
            'repayment_schedules' => $repayment_schedules,
            'chart' => $chart
        ]);
    }
}