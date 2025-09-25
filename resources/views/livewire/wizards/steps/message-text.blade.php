<div>
    <x-label>Message</x-label>
    <textarea wire:model.defer="form" class="w-full min-h-[120px] rounded-md border-neutral-300"></textarea>
    @error('message') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>
