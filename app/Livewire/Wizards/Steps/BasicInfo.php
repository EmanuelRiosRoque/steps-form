<?php

namespace App\Livewire\Wizards\Steps;

use Livewire\Attributes\Modelable;
use Livewire\Component;

class BasicInfo extends Component
{
    #[Modelable] public array $form = ['subject'=>'','type'=>''];

    public function render() { return view('livewire.wizards.steps.basic-info'); }
}
