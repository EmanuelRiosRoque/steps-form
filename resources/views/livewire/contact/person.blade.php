<div class="space-y-4">
    <div>
        <x-label>Subject</x-label>
        <x-input-error for="step1.subject"/>
        <x-input type="text" wire:model.defer="form.subject" class="w-full"/>
    </div>

    <div>
        <x-label>Type</x-label>
        <x-input-error for="step1.type"/>
        <select wire:model.defer="form.type" class="w-full rounded-md border-neutral-300">
            <option value="">--Seleccione--</option>
            <option value="person">Person</option>
            <option value="company">Company</option>
        </select>
    </div>
</div>
