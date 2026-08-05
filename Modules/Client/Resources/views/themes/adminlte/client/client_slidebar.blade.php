<div class="col-md-2 bg-white shadow-sm rounded">
    <ul class="nav flex-column sidebar-menu sidebar-menus" id="sidebar-menu">
         <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('client') ? 'active' : '' }}"
                href="{{ url('client') }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1">Client List</span>
            </a>
        </li>
         <!-- <li class="nav-item">
            <a class="nav-link ajax-link {{ request()->is('inventory/categoryList') ? 'active' : '' }}"
                href="{{ url('inventory/categoryList') }}">
                <i class="fas fa-angle-double-right"></i>
                <span class="p-1"> Product Set Up </span>
            </a>
        </li> -->
    </ul>
</div>
