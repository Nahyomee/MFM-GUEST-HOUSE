<nav class="sidebar-nav scroll-sidebar" data-simplebar>
    <ul id="sidebarnav">
    
      <li class="sidebar-item mt-4">
        <a class="sidebar-link" href="{{ route('dashboard') }}" wire:navigate  aria-expanded="false">
          <span>
            <i class="ti ti-aperture"></i>
          </span>
          <span class="hide-menu">Dashboard</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.rooms')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-bed"></i>
          </span>
          <span class="hide-menu">My Rooms</span>
        </a>
      </li>      
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.requests')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-send"></i>
          </span>
          <span class="hide-menu">Requests</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.mini-mart')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-shopping-cart"></i>
          </span>
          <span class="hide-menu">Mini Mart</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.orders')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-list"></i>
          </span>
          <span class="hide-menu">Orders</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.transactions')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-currency-dollar"></i>
          </span>
          <span class="hide-menu">Transactions</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('guest.reviews')}}" wire:navigate aria-expanded="false">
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
