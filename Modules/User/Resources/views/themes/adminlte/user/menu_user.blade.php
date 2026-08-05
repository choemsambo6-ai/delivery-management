<div class="col-md-2 bg-white shadow-sm rounded p-3">
    <ul class="nav flex-column sidebar-menu sidebar-menus" id="sidebar-menu">
        <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('setting/user/list_user_driver')  || request()->is('express/entry_booking') ? 'active' : '' }}"
                href="{{ url('setting/user/list_user_driver') }}">
                    <i class="fas fa-angle-double-right"></i><span style="font-size:12px">
               List Driver</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('setting/user/list_user_client')  || request()->is('express/entry_booking') ? 'active' : '' }}"
                href="{{ url('setting/user/list_user_client') }}">
                    <i class="fas fa-angle-double-right"></i><span style="font-size:12px">
               List User Client</span>
            </a>
        </li>
         <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('setting/user/other_list')  || request()->is('express/entry_booking') ? 'active' : '' }}"
                href="{{ url('setting/user/other_list') }}">
                    <i class="fas fa-angle-double-right"></i><span style="font-size:12px">
                Other List</span>
            </a>
        </li>
    </ul>
</div>
    
    
     
            
        



