<?php

namespace App\Livewire\Wizards\Steps;

use Livewire\Attributes\Modelable;
use Livewire\Component;

class MessageText extends Component
{
    #[Modelable] public string $form = '';

    public function render() { return view('livewire.wizards.steps.message-text'); }
}
