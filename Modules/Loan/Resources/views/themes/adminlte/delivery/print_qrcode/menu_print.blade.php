<div class="col-md-2 bg-white shadow-sm rounded p-3">
                <ul class="nav flex-column sidebar-menu sidebar-menus" id="sidebar-menu">
                    <li class="nav-item">
                        <a class="nav-link ajax-link {{ request()->is('delivery/print_qrcodeblank') ||  request()->is('express/{id}/show_detail')|| request()->is('express/menu') || request()->is('express/entry_booking') ? 'active' : '' }}"
                            href="{{ url('delivery/print_qrcodeblank') }}">
                             <i class="fas fa-angle-double-right"></i><span style="font-size:12px">
                          ព្រីន​ QR</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ajax-link {{ request()->is('delivery/list_history_qrocode') ||  request()->is('express/{id}/show_detail')|| request()->is('express/menu') || request()->is('express/entry_booking') ? 'active' : '' }}"
                            href="{{ url('delivery/list_history_qrocode') }}">
                             <i class="fas fa-angle-double-right"></i><span style="font-size:12px">
                           បញ្ជីព្រីន​ QR</span>
                        </a>
                    </li>
                </ul>
</div>
    
    
     
            
        



