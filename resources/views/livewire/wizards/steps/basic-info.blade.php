<div class="space-y-4">
    <div>
        <x-label>Subject</x-label>
        <x-input type="text" wire:model.defer="form.subject" class="w-full"/>
        @error('basic.subject') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <x-label>Type</x-label>
        <select wire:model.defer="form.type" class="w-full rounded-md border-neutral-300">
            <option value="">--Seleccione--</option>
            <option value="person">Person</option>
            <option value="company">Company</option>
        </select>
        @error('basic.type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>
