<?php

namespace App\Livewire\Contact;

use Livewire\Component;

class General extends Component
{
     public int $step = 1;

    // Paso 1
    public string $subject = '';
    public string $type = ''; // 'person' | 'company'

    // Paso 2 (ramificado)
    public string $person_name = '';
    public string $person_surname = '';
    public string $company_name = '';
    public string $company_rfc = '';

    public string $message = '';

    public function next(): void
    {
        // Validación mínima del paso 1
        $this->validate([
            'subject' => ['required','string','max:120'],
            'type'    => ['required','in:person,company'],
        ]);

        $this->step = 2;
    }

    public function back(): void
    {
        $this->step = 1;
    }

    public function submit(): void
    {
        // Reglas condicionales por tipo
        $rules = [
            'message' => ['required','string','min:5','max:1000'],
        ];

        if ($this->type === 'person') {
            $rules += [
                'person_name'    => ['required','string','max:120'],
                'person_surname' => ['required','string','max:120'],
            ];
        } else {
            $rules += [
                'company_name' => ['required','string','max:180'],
                'company_rfc'  => ['required','string','max:13'],
            ];
        }

        $this->validate($rules);

        // TODO: persistir / notificar / job...
        // dump($this->subject, $this->type, $this->message, $this->person_name, ...);

        session()->flash('ok', 'Enviado correctamente.');
        // Opcional: reset
        // $this->reset();
        // $this->step = 1;
    }

    public function render()
    {
        return view('livewire.contact.general');
    }
}
