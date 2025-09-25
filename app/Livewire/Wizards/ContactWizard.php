<?php

namespace App\Livewire\Wizards;

use Livewire\Attributes\On;
use Livewire\Component;

class ContactWizard extends Component
{
    public int $step = 1;

    // Paso 1
    public array $basic = [
        'subject' => '',
        'type'    => '', // person | company
    ];

    // Paso 2 (ramificado)
    public array $person  = ['name' => '', 'surname' => ''];
    public array $company = ['name' => '', 'rfc' => ''];

    // Paso 3
    public string $message = '';

    // Paso 4 (uploads agregados vía evento)
    public array $attachments = []; // ['path' => ... , 'name' => ...]

    public function rulesForStep(int $step): array
    {
        return match ($step) {
            1 => [
                'basic.subject' => ['required','string','max:120'],
                'basic.type'    => ['required','in:person,company'],
            ],
            2 => $this->basic['type'] === 'person'
                ? [
                    'person.name'    => ['required','string','max:120'],
                    'person.surname' => ['required','string','max:120'],
                  ]
                : [
                    'company.name' => ['required','string','max:180'],
                    'company.rfc'  => ['required','string','max:13'],
                  ],
            3 => [
                'message' => ['required','string','min:5','max:1000'],
            ],
            default => [],
        };
    }

    public function next(): void
    {
        $this->validate($this->rulesForStep($this->step));
        $this->step = min($this->step + 1, 4);
    }

    public function back(): void
    {
        $this->step = max($this->step - 1, 1);
    }

   public function submit(): void
{
    // Valida todo
    $this->validate($this->rulesForStep(1));
    $this->validate($this->rulesForStep(2));
    $this->validate($this->rulesForStep(3));

    // Si tus adjuntos vienen del hijo por evento:
    $attachments = $this->attachments;

    // Si tus adjuntos viven dentro del hijo modelable (p.ej. person.attachments / company.attachments),
    // usa esto en su lugar:
    // $attachments = $this->basic['type'] === 'person'
    //     ? ($this->person['attachments'] ?? [])
    //     : ($this->company['attachments'] ?? []);

    $payload = [
        'basic'       => $this->basic,                         // ['subject','type']
        'message'     => $this->message,                       // string
        'person'      => $this->basic['type'] === 'person'  ? $this->person  : null,
        'company'     => $this->basic['type'] === 'company' ? $this->company : null,
        'attachments' => $attachments,                         // [['path','name','size','mime'], ...]
        'step'        => $this->step,                          // por si quieres ver dónde ibas
    ];

    dd($payload); // 👈 verás TODO y se detiene aquí

    // …persistencia real (cuando quites el dd)
}


    #[On('attachments-updated')]
    public function onAttachments(array $list): void
    {
        $this->attachments = $list; // [{path,name,size,...}]
    }

    public function render()
    {
        return view('livewire.wizards.contacto-wizard');
    }
}
