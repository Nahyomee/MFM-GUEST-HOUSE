<nav class="sidebar-nav scroll-sidebar" data-simplebar>
    <ul id="sidebarnav">
    
      <li class="sidebar-item mt-4">
        <a class="sidebar-link" href="{{ route('dashboard') }}"  aria-expanded="false">
          <span>
            <i class="ti ti-aperture"></i>
          </span>
          <span class="hide-menu">Dashboard</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.bookings')}}" aria-expanded="false">
          <span>
            <i class="ti ti-bed"></i>
          </span>
          <span class="hide-menu">My Bookings</span>
        </a>
      </li>      
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.requests')}}" aria-expanded="false">
          <span>
            <i class="ti ti-send"></i>
          </span>
          <span class="hide-menu">Requests</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.mini-mart')}}" aria-expanded="false">
          <span>
            <i class="ti ti-shopping-cart"></i>
          </span>
          <span class="hide-menu">Mini Mart</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.orders')}}" aria-expanded="false">
          <span>
            <i class="ti ti-list"></i>
          </span>
          <span class="hide-menu">Orders</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.transactions')}}" aria-expanded="false">
          <span>
            <i class="ti ti-currency-dollar"></i>
          </span>
          <span class="hide-menu">Transactions</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.reviews')}}" aria-expanded="false">
          <span>
            <i class="ti ti-check"></i>
          </span>
          <span class="hide-menu">Reviews</span>
        </a>
      </li>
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
