<?php

namespace App\Livewire;

use Livewire\Component;

class PublicPortal extends Component
{
    public function render()
    {
        return view('livewire.public-portal')->layout('components.layouts.app');
    }
}
