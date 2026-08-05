<?php
/**
 * Created by PhpStorm.
 * User: tj
 * Date: 7/13/19
 * Time: 4:37 PM
 */

namespace Modules\Delivery\Sidebar;

use Nwidart\Menus\MenuBuilder;

class AdminSideBar
{
    protected $menu;

    public function __construct(MenuBuilder $menu)
    {
        $this->menu = $menu;
        $this->get_menu();
    }

    function get_menu()
    {
        $this->menu->dropdown(trans_choice('Delivery::general.Delivery', 2), function ($sub) {
            $sub->url('Delivery', trans_choice('core::general.view', 1) . ' ' . trans_choice('Delivery::general.Delivery', 2), ['icon' => 'fa fa-circle-o']);
            $sub->url('Delivery/application', trans_choice('core::general.view', 1) . ' ' . trans_choice('Delivery::general.application', 2), ['icon' => 'fa fa-circle-o']);

            $sub->url('Delivery/create', trans_choice('core::general.create', 1) . ' ' . trans_choice('Delivery::general.Delivery', 1), ['icon' => 'fa fa-circle-o']);
            $sub->url('Delivery/product', trans_choice('core::general.manage', 1) . ' ' . trans_choice('Delivery::general.Delivery', 1) . ' ' . trans_choice('Delivery::general.product', 2), ['icon' => 'fa fa-circle-o']);
            $sub->url('Delivery/charge', trans_choice('core::general.manage', 1) . ' ' . trans_choice('Delivery::general.Delivery', 1) . ' ' . trans_choice('Delivery::general.charge', 2), ['icon' => 'fa fa-circle-o']);
            
            $sub->url('Delivery/calculator', trans_choice('Delivery::general.Delivery', 1) . ' ' . trans_choice('Delivery::general.calculator', 1), ['icon' => 'fa fa-circle-o']);
        }, ['icon' => 'fa fa-money']);
//        $this->menu->dropdown(trans_choice('Delivery::general.repayment', 2), function ($sub) {
//            $sub->url('repayment', trans_choice('core::general.view', 1) . ' ' . trans_choice('Delivery::general.repayment', 2), ['icon' => 'fa fa-circle-o']);
//            //$sub->url('repayment/create', trans_choice('core::general.create', 1) . ' ' . trans_choice('Delivery::general.repayment', 1), ['icon' => 'fa fa-circle-o']);
//        }, ['icon' => 'fa fa-dollar']);

    }

}