<div class="space-y-4">
    <div>
        <x-label>Razón social</x-label>
        <x-input type="text" wire:model.defer="form.name" class="w-full"/>
        @error('company.name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <x-label>RFC</x-label>
        <x-input type="text" wire:model.defer="form.rfc" class="w-full"/>
        @error('company.rfc') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>
