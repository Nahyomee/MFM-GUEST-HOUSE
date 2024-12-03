<div wire:poll.15s class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
    <div class="d-flex align-items-center justify-content-between py-3 px-7">
      <h5 class="mb-0 fs-5 fw-semibold">Notifications</h5>
      <span class="badge text-bg-primary rounded-4 px-3 py-1 lh-sm">{{$notifications->count()}} unread</span>
    </div>
    <div class="message-body" data-simplebar>
     @foreach ($notifications as $notification)
      <a href="{{$notification->data['url']}}" wire:click.prevent="markAsRead({{$notification->id}})" class="py-6 px-7 d-flex align-items-center dropdown-item">
        <div class="w-100">
          <h6 class="mb-1 fw-semibold lh-base">{{$notification->data['type']}}</h6>
          <span class="fs-2 d-block text-body-secondary">{{$notification->data['notification']}}</span>
        </div>
      </a>
          
      @endforeach
    </div>
    <div class="py-6 px-7 mb-1">
      <button wire:click='markAllAsRead()' class="btn btn-outline-primary w-100">Mark All as Read</button>
    </div>
  </div>