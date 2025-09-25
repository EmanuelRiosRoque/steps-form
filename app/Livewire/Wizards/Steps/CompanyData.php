<?php

namespace App\Livewire\Wizards\Steps;

use Livewire\Attributes\Modelable;
use Livewire\Component;

class CompanyData extends Component
{
    #[Modelable] public array $form = ['name'=>'','rfc'=>''];

    public function render() { return view('livewire.wizards.steps.company-data'); }
}
