@php
    $user = auth()->user() ?? null;
@endphp
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{url('dashboard')}}" class="brand-link">
      <span class="brand-text font-weight-light">Admin System</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="info">
          <a href="#" class="d-block">
            {{ $user->name ?? 'Guest User' }}
          </a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            @foreach($userMenus as $menu)
            @php
                $hasChildren = is_array($menu['sub_menu']);
                $hasActiveChild = false;
                $isParentActive = request()->is(ltrim($menu['url'], '/'));

                if ($hasChildren) {
                    foreach ($menu['sub_menu'] as $child) {
                        if (request()->is(ltrim($child['url'], '/')) || request()->is(ltrim($child['url'], '/').'/*')) {
                            $hasActiveChild = true;
                            break;
                        }
                    }
                }

                $menuIsOpen = $hasActiveChild ? 'menu-is-opening menu-open' : '';
            @endphp
            <li class="nav-item {{ $hasChildren ? 'has-treeview' : '' }} {{ $menuIsOpen }}">
                <a href="{{ $menu['url'] === '#' ? '#' : url($menu['url']) }}" class="nav-link {{ $isParentActive || $hasActiveChild ? 'active' : '' }}">
                    <i class="nav-icon {{ $menu['icon'] }}"></i>
                    <p>
                        {{ $menu['title'] }}
                        @if($hasChildren)
                        <i class="right fas fa-angle-left"></i>
                        @endif
                    </p>
                </a>
                @if($hasChildren)
                <ul class="nav nav-treeview" style="{{ $hasActiveChild ? 'display: block;' : '' }}">
                    @foreach($menu['sub_menu'] as $subMenu)
                        @php
                            $isSubMenuActive = request()->is(ltrim($subMenu['url'], '/')) || request()->is(ltrim($subMenu['url'], '/').'/*');
                        @endphp
                        <li class="nav-item">
                            <a href="{{ $subMenu['url'] === '#' ? '#' : url($subMenu['url']) }}" class="nav-link {{ $isSubMenuActive ? 'active' : '' }}">
                            <i class="{{ $subMenu['icon'] }} nav-icon"></i>
                            <p>{{ $subMenu['title'] }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
                @endif
            </li>
            @endforeach
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
