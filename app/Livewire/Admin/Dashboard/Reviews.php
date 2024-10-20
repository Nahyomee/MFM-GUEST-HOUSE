<?php

namespace App\Livewire\Admin\Dashboard;

use App\Models\Review;
use Livewire\Component;

class Reviews extends Component
{
    public function render()
    {
        $reviews = Review::orderBy("created_at","desc")->limit(5)->get();
        return view('livewire.admin.dashboard.reviews', compact('reviews'));
    }

}
