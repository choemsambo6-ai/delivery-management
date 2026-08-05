<div class="col-md-2 bg-white shadow-sm rounded">
    <ul class="nav flex-column sidebar-menu sidebar-menus" id="sidebar-menu">
         <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/categoryList') ? 'active' : '' }}"
                href="{{ url('inventory/categoryList?customer_id='.$_GET['customer_id']) }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">{{ trans_choice('inventory::general.product_category',1) }}</span>
            </a>
        </li>
         <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/inventoryList') ? 'active' : '' }}"
                href="{{ url('inventory/inventoryList?customer_id='.$_GET['customer_id']) }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1"> {{ trans_choice('inventory::general.proudct_list',1) }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/item_supplier') ? 'active' : '' }}"
                href="{{ url('inventory/item_supplier?customer_id='.$_GET['customer_id']) }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">{{ trans_choice('inventory::general.list_supplier',1) }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/item_store') ? 'active' : '' }}"
                href="{{ url('inventory/item_store?customer_id='.$_GET['customer_id']) }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">{{ trans_choice('inventory::general.list_warehouse',1) }}</span>
            </a>
        </li>

        <!-- <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/group') ? 'active' : '' }}"
                href="{{ url('inventory/group') }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">{{ trans('loan::general.group') }}</span>
            </a>
        </li> -->
       
        <!-- <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/add_item_batch') ? 'active' : '' }}"
                href="{{ url('inventory/add_item_batch') }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">{{ trans('loan::general.add_item_batch') }}</span>
            </a>
        </li> -->

       

        <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/units') ? 'active' : '' }}"
                href="{{ url('inventory/units?customer_id='.$_GET['customer_id']) }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">{{ trans_choice('inventory::general.units',1) }}</span>
            </a>
        </li>

        <!-- <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/discount') ? 'active' : '' }}"
                href="{{ url('inventory/discount') }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">{{ trans('loan::general.discount') }}</span>
            </a>
        </li> -->

        <!-- <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/setProductAlert') ? 'active' : '' }}"
                href="{{ url('inventory/setProductAlert') }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">{{ trans('loan::general.setProductAlert') }}</span>
            </a>
        </li> -->

        <!-- <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/setProductExpire') ? 'active' : '' }}"
                href="{{ url('inventory/setProductExpire') }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">{{ trans('loan::general.setProductExpire') }}</span>
            </a>
        </li> -->
    </ul>
</div>
