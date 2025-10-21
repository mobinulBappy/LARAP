 <!-- Dashboards -->
 
   <!-- <li class="menu-item active open">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>
                <span class="badge rounded-pill bg-danger ms-auto">5</span>
              </a>
              <ul class="menu-sub">
                <li class="menu-item active">
                  <a href="index.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">Analytics</div>
                  </a>
                </li>
              </ul>
            </li> -->
 
         <li class="menu-item {{ request()->routeIs('dashboard') ? 'active open':'' }}">
              <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>
              </a>
            </li>

            <!-- Layouts -->
            <li class="menu-item {{ request()->routeIs('category.index') ? 'active open':'' }}">
              <a href="{{ route('category.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-layout"></i>
                <div class="text-truncate" data-i18n="Layouts">Categories</div>
              </a>
            </li>

            <li class="menu-item {{ request()->routeIs('product.*') ? 'active open':'' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Dashboards">Products</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('product.create') ? 'active':'' }}">
                  <a href="{{ route('product.create') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">Add Product</div>
                  </a>
                </li>
                  <li class="menu-item {{ request()->routeIs('product.index') ? 'active':'' }}">
                  <a href="{{ route('product.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">Product List</div>
                  </a>
                </li>
              </ul>
            </li>

           <li class="menu-item {{ request()->routeIs('customer.index') ? 'active open':'' }}">
              <a href="{{ route('customer.index') }}" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Dashboards">Customers</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('customer.index') ? 'active':'' }}">
                  <a href="{{ route('customer.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">Customer Lists</div>
                  </a>
                </li>
              </ul>
            </li> 

             <li class="menu-item {{ request()->routeIs('admin.index') ? 'active open':'' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Dashboards">Admin</div>
              </a>
               <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.index') ? 'active':'' }}">
                  <a href="{{ route('admin.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">User Lists</div>
                  </a>
                </li>
              </ul>
            </li>