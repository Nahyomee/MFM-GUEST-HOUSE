<div wire:ignore.self class="tab-pane" id="Hostel" role="tabpanel">
    <ul class="nav nav-pills p-3 mb-3 rounded align-items-center card flex-row bg-primary-subtle">
       <li class="nav-item ms-auto">
             <a href="javascript:void(0)" class="btn btn-primary mt-4"   
                wire:click="$dispatch('change-hostel')" >Add Hostel</a>
       </li>
   </ul>
  <livewire:tables.hostel-table  theme="bootstrap-4">
</div>