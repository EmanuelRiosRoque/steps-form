<div class="space-y-3">
    <x-label>Adjuntos</x-label>
    <input type="file" wire:model="files" multiple class="block w-full"/>

    <div class="text-xs text-neutral-500" wire:loading wire:target="files">Subiendo…</div>

    @if(!empty($stored))
        <ul class="list-disc pl-6 text-sm">
            @foreach($stored as $f)
                <li>{{ $f['name'] }} ({{ number_format(($f['size'] ?? 0)/1024, 1) }} KB)</li>
            @endforeach
        </ul>
    @endif
</div>
