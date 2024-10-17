<div wire:ignore.self class="tab-pane active" id="Rooms" role="tabpanel">
    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row  bg-primary-subtle">
        <li class="nav-item ms-auto">
              <a href="javascript:void(0)" class="btn btn-primary mt-4" wire:click="$dispatch('change-room')" 
              >Add Room</a>
        </li>
    </ul>
    <livewire:tables.room-table theme="bootstrap-4">
</div>