<?php

namespace App\Livewire\Admin;

use App\Models\Review;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Reviews extends Component
{
    #[Layout('components.layouts.admin')]
    #[Title(content: 'Reviews')]
    public function render()
    {
        return view('livewire.admin.reviews');
    }

    public function deleteReview(Review $review)
    {
        $this->authorize('delete', $review);
        if($review->delete()){
                flash()->success('Review deleted');
                $this->dispatch('refreshDatatable');
        }
        else{
            flash()->error('Review not deleted');
        } 
        
        
    } 
}
