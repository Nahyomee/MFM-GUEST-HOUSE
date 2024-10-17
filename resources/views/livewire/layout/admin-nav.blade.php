<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav class="sidebar-nav scroll-sidebar" data-simplebar>
    <ul id="sidebarnav">
    
      <li class="sidebar-item mt-4">
        <a class="sidebar-link" href="{{ route('admin.dashboard') }}" wire:navigate  aria-expanded="false">
          <span>
            <i class="ti ti-aperture"></i>
          </span>
          <span class="hide-menu">Dashboard</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.frontdesk')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-edit"></i>
          </span>
          <span class="hide-menu">Front Desk</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.guests')}}" wire:navigate aria-expanded="false">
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
            <a href="{{route('admin.room-types')}}" wire:navigate class="sidebar-link">
              <i class="ti ti-aperture"></i>
              <span class="hide-menu">Room Types</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="{{route('admin.rooms')}}" wire:navigate class="sidebar-link">
              <i class="ti ti-shopping-cart"></i>
              <span class="hide-menu">Rooms</span>
            </a>
          </li>
        </ul>
      </li>      
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.housekeeping')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-wash"></i>
          </span>
          <span class="hide-menu">House keeping</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.mini-mart')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-shopping-cart"></i>
          </span>
          <span class="hide-menu">Mini Mart</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.staff')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-user-circle"></i>
          </span>
          <span class="hide-menu">Staff</span>
        </a>
      </li>
      <li class="sidebar-item">
        <a class="sidebar-link" href="Finance.php" aria-expanded="false">
          <span>
            <i class="ti ti-currency-dollar"></i>
          </span>
          <span class="hide-menu">Finance</span>
        </a>
      </li>
      
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{route('admin.addadmin')}}" wire:navigate aria-expanded="false">
          <span>
            <i class="ti ti-user"></i>
          </span>
          <span class="hide-menu">Add admin</span>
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
