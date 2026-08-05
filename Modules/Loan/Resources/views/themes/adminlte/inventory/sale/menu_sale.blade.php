<div class="col-md-2 bg-white shadow-sm rounded p-3">
                <ul class="nav flex-column sidebar-menu sidebar-menus" id="sidebar-menu">
                    <li class="nav-item">
                        <a class="nav-link ajax-link {{ request()->is('delivery/order_entry_data_item') ||  request()->is('delivery/addSale')|| request()->is('delivery/menu_sale')  ? 'active' : '' }}"
                            href="{{ url('delivery/order_entry_data_item') }}">
                             <i class="fas fa-angle-double-right"></i><span style="font-size:12px">
                           រៀបចំកញ្ចប់ឥវ៉ាន់</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ajax-link {{ request()->is('delivery/list_print_qrcode') ? 'active' : '' }}"
                            href="{{ url('delivery/list_print_qrcode') }}">
                             <i class="fas fa-angle-double-right"></i><span style="font-size:12px">
                           ព្រីនវិកយត្រ</span>
                        </a>
                    </li>
                </ul>
</div>
    
    
     
            
        



