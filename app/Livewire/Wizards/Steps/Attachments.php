<?php

namespace App\Livewire\Wizards\Steps;

use Livewire\Component;
use Livewire\WithFileUploads;

class Attachments extends Component
{
    use WithFileUploads;

    /** @var \Livewire\Features\SupportFileUploads\TemporaryUploadedFile[] */
    public array $files = [];

    public array $stored = []; // [{path,name,size}]

    public function updatedFiles(): void
    {
        $this->stored = [];
        foreach ($this->files as $file) {
            $path = $file->store('attachments','public');
            $this->stored[] = [
                'path' => $path,
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
            ];
        }
        // Notifica al padre
        $this->dispatch('attachments-updated', list: $this->stored);
    }

    public function render() { return view('livewire.wizards.steps.attachments'); }
}
