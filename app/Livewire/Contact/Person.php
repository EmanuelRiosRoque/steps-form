<?php

namespace App\Livewire\Contact;

use Livewire\Component;
use Livewire\Attributes\Modelable;

class Person extends Component
{
    #[Modelable] // habilita wire:model en el uso del componente
    public array $form = ['subject' => '', 'type' => ''];

    public function render()
    {
        return view('livewire.contact.person');
    }
}
