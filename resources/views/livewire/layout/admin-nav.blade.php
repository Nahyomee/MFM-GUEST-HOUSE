<nav class="sidebar-nav scroll-sidebar" data-simplebar>
    <ul id="sidebarnav">
    
      <li class="sidebar-item mt-4">
        <a class="sidebar-link" href="{{ route('admin.dashboard') }}"  aria-expanded="false">
          <span>
            <i class="ti ti-aperture"></i>
          </span>
          <span class="hide-menu">Dashboard</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.frontdesk')}}" aria-expanded="false">
          <span>
            <i class="ti ti-edit"></i>
          </span>
          <span class="hide-menu">Front Desk</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.guests')}}" aria-expanded="false">
          <span>
            <i class="ti ti-users"></i>
          </span>
          <span class="hide-menu">Guests</span>
        </a>
      </li> 
      <li class="sidebar-item">
        <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
          <span>
            <i class="ti ti-home-2"></i>
          </span>
          <span class="hide-menu">Rooms</span>
        </a>
        <ul aria-expanded="false" class="collapse first-level">
          <li class="sidebar-item">
            <a href="{{route('admin.room-types')}}" class="sidebar-link">
              <i class="ti ti-aperture"></i>
              <span class="hide-menu">Room Types</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="{{route('admin.rooms')}}" class="sidebar-link">
              <i class="ti ti-shopping-cart"></i>
              <span class="hide-menu">Rooms</span>
            </a>
          </li>
        </ul>
      </li> 
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.services')}}" aria-expanded="false">
          <span>
            <i class="ti ti-door"></i>
          </span>
          <span class="hide-menu">Services</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
          <span>
            <i class="ti ti-list"></i>
          </span>
          <span class="hide-menu">Orders</span>
        </a>
        <ul aria-expanded="false" class="collapse first-level">
          <li class="sidebar-item">
            <a href="{{route('admin.orders')}}" class="sidebar-link">
              <i class="ti ti-aperture"></i>
              <span class="hide-menu">Items</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="{{route('admin.requests')}}" class="sidebar-link">
              <i class="ti ti-plus"></i>
              <span class="hide-menu">Requests</span>
            </a>
          </li>
        </ul>
      </li> 
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.housekeeping')}}" aria-expanded="false">
          <span>
            <i class="ti ti-wash"></i>
          </span>
          <span class="hide-menu">House keeping</span>
        </a>
      </li>
      
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.mini-mart')}}" aria-expanded="false">
          <span>
            <i class="ti ti-shopping-cart"></i>
          </span>
          <span class="hide-menu">Mini Mart</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.finance')}}" aria-expanded="false">
          <span>
            <i class="ti ti-currency-dollar"></i>
          </span>
          <span class="hide-menu">Finance</span>
        </a>
      </li>
      
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.maintenance')}}" aria-expanded="false">
          <span>
            <i class="ti ti-tool"></i>
          </span>
          <span class="hide-menu">Maintenance</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.reviews')}}" aria-expanded="false">
          <span>
            <i class="ti ti-clipboard-text"></i>
          </span>
          <span class="hide-menu">Reviews</span>
        </a>
      </li>
      @role('admin')
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.staff')}}" aria-expanded="false">
          <span>
            <i class="ti ti-user-circle"></i>
          </span>
          <span class="hide-menu">Staff</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.addadmin')}}" aria-expanded="false">
          <span>
            <i class="ti ti-user"></i>
          </span>
          <span class="hide-menu">Add admin</span>
        </a>
      </li>
      @endrole  
      <li class="sidebar-item">
        <a class="sidebar-link" href="#" aria-expanded="false">
          <span>
            <i class="ti ti-settings"></i>
          </span>
          <span class="hide-menu">Settings</span>
        </a>
      </li>    
    </ul>
  </nav>
