
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
               @if(!empty($logo=$company_logo))
                    <img class="brand-image img-circle elevation-3" src="{{asset('uploads/'.$logo)}}"
                        srcset="{{asset('uploads/'.$logo)}} 2x"
                        alt="logo">
                    <span class="brand-text font-weight-light" style="color:white;">{{ $company_name }}</span>
                @else
                    <span class="brand-text font-weight-light">{{ $company_name }}</span>
                @endif
        </div>
    </div>
    <div class="sidebar" style="margin-top:-20px;">       
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="true">
            @php
                $lang =  'name_'.app()->getLocale();
                $currentPath = request()->path();
                $activeParentId = null;
                $activeMenuId = null;
                $activeUrlLength = -1;

                foreach ($menus as $menuParent) {
                    foreach (collect([$menuParent])->merge($menuParent->children) as $menuItem) {
                        $menuUrl = trim($menuItem->url, '/');

                        if ($menuUrl === '') {
                            continue;
                        }

                        if (
                            ($currentPath === $menuUrl || str_starts_with($currentPath, $menuUrl.'/')) &&
                            (strlen($menuUrl) > $activeUrlLength || (strlen($menuUrl) === $activeUrlLength && !empty($menuItem->parent_id)))
                        ) {
                            $activeUrlLength = strlen($menuUrl);
                            $activeMenuId = $menuItem->id;
                            $activeParentId = !empty($menuItem->parent_id) ? $menuItem->parent_id : $menuItem->id;
                        }
                    }
                }
            @endphp    
            @foreach($menus as $parent)
                    @if($parent->children->count()==0)
                        @if(!empty($parent->permissions))
                            @can($parent->permissions)
                                <li class="nav-item">
                                    <a href="{{url($parent->url)}}" class="nav-link @if($activeMenuId === $parent->id) active @endif">
                                        <i class="nav-icon fas {{$parent->icon}}" style="font-size:12px"></i>
                                        <p>
                                            {{$parent->$lang}}
                                        </p>
                                    </a>
                                </li>
                            @endcan
                        @else
                            <li class="nav-item">
                                <a href="{{url($parent->url)}}" class="nav-link @if($activeMenuId === $parent->id) active @endif">
                                    <i class="nav-icon fas {{$parent->icon}}" style="font-size:12px"></i>
                                    <p>
                                        {{$parent->$lang}}
                                    </p>
                                </a>
                            </li>
                        @endif
                    @else
                        @if(!empty($parent->permissions))
                            @can($parent->permissions)
                                <li class="nav-item has-treeview @if($activeParentId === $parent->id) menu-open @endif">
                                    <a href="#" class="nav-link @if($activeParentId === $parent->id) active @endif">
                                        <i class="nav-icon fas {{$parent->icon}}" style="font-size:12px"></i>
                                        <p>
                                            {{$parent->$lang}}
                                            <i class="right fas fa-angle-left"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        @foreach($parent->children as $child)
                                            @if(!empty($child->permissions))
                                                @can($child->permissions)
                                                    <li class="nav-item">
                                                        <a href="{{url($child->url)}}" class="nav-link @if($activeMenuId === $child->id) active @endif">
                                                            <i class="nav-icon fas {{$child->icon}}" style="font-size:10px"></i>
                                                            <p>
                                                                {{$child->$lang}}
                                                            </p>
                                                        </a>
                                                    </li>
                                                @endcan
                                            @else
                                                <li class="nav-item">
                                                    <a href="{{url($child->url)}}" class="nav-link @if($activeMenuId === $child->id) active @endif">
                                                        <i class="nav-icon fas {{$child->icon}}" style="font-size:10px"></i>
                                                        <p>
                                                            {{$child->$lang}}
                                                        </p>
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </li>
                            @endcan
                        @else
                            <li class="nav-item has-treeview @if($activeParentId === $parent->id) menu-open @endif">
                                <a href="#" class="nav-link @if($activeParentId === $parent->id) active @endif">
                                    <i class="nav-icon fas {{$parent->icon}}" style="font-size:12px"></i>
                                    <p>
                                        {{$parent->$lang}}
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @foreach($parent->children as $child)
                                        @if(!empty($child->permissions))
                                            @can($child->permissions)
                                                <li class="nav-item">
                                                    <a href="{{url($child->url)}}" class="nav-link @if($activeMenuId === $child->id) active @endif">
                                                        <i class="nav-icon fas {{$child->icon}}" style="font-size:10px"></i>
                                                        <p>
                                                            {{$child->$lang}}
                                                        </p>
                                                    </a>
                                                </li>
                                            @endcan
                                        @else
                                            <li class="nav-item">
                                                <a  href="{{url($child->url)}}" class="nav-link @if($activeMenuId === $child->id) active @endif">
                                                    <i class="nav-icon fas {{$child->icon}}" style="font-size:10px"></i>
                                                    <p>
                                                        {{$child->$lang}}
                                                    </p>
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>
                        @endif
                    @endif
                @endforeach
            </ul>
        </nav>
    </div>
    <!-- /.sidebar -->
</aside>
