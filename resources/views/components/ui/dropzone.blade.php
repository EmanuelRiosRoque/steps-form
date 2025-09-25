@props([
    'label'         => 'Adjuntos',
    'help'          => 'Arrastra y suelta, o haz clic para seleccionar (PDF/JPG/PNG, máx. 10MB c/u).',
    'items'         => [],                 // [['path','name','size','mime'], ...]
    'removeAction'  => null,               // ej: "removeAttachment"
    'multiple'      => true,
    'accept'        => '.pdf,.jpg,.jpeg,.png',
])

<section {{ $attributes->merge(['class' => 'space-y-4']) }}>
    @if($label)
        <h3 class="text-sm font-semibold">{{ $label }}</h3>
    @endif

    <div
        x-data="{ hover:false }"
        @dragover.prevent="hover=true"
        @dragleave.prevent="hover=false"
        @drop.prevent="
            hover=false;
            $refs.fileInput.files = $event.dataTransfer.files;
            $refs.fileInput.dispatchEvent(new Event('change', { bubbles:true }));
        "
        class="rounded-2xl border-2 border-dashed p-6 text-center transition bg-white cursor-pointer select-none"
        :class="hover ? 'border-emerald-400 ring-2 ring-emerald-200 bg-emerald-50/30' : 'border-neutral-300'"
        @click="$refs.fileInput.click()"
    >
        {{-- IMPORTANTE:
             No fijamos wire:model aquí; lo recibe el componente como atributo dinámico.
             Ej: <x-ui.dropzone wire:model="newFiles" ... />
        --}}
        <input
            type="file"
            x-ref="fileInput"
            {{ $attributes->filter(fn($v,$k)=> str_starts_with($k,'wire:')) }} {{-- pasa wire:model / wire:target, etc. --}}
            @if($multiple) multiple @endif
            accept="{{ $accept }}"
            class="hidden"
        >

        <div class="flex flex-col items-center gap-2">
            <div class="mx-auto h-12 w-12 rounded-full bg-neutral-100 grid place-items-center">
                <svg viewBox="0 0 24 24" class="h-6 w-6 text-neutral-500">
                    <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>

            <div class="text-sm font-medium text-neutral-800">
                Arrastra tus archivos aquí o haz clic para subir
            </div>

            @if($help)
                <div class="text-xs text-neutral-500">
                    {{ $help }}
                </div>
            @endif
        </div>

        {{-- Spinner de carga si usas wire:model en el padre --}}
        @if($attributes->has('wire:model'))
            @php $bound = $attributes->get('wire:model'); @endphp
            <div class="text-xs text-neutral-500 mt-3" wire:loading wire:target="{{ $bound }}">
                Subiendo…
            </div>
            @error($bound.'.*')
                <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
            @enderror
        @endif
    </div>

    {{-- Previews --}}
    @if(!empty($items))
        <ul class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($items as $i => $att)
                @php
                    $path = $att['path'] ?? '';
                    $name = $att['name'] ?? 'archivo';
                    $size = isset($att['size']) ? number_format(($att['size']/1024),0).' KB' : '';
                    $isImg = preg_match('/\.(jpg|jpeg|png)$/i', $path);
                @endphp
                <li class="group relative rounded-xl border bg-white overflow-hidden" wire:key="dz-item-{{ $i }}">
                    <div class="aspect-video w-full bg-neutral-50 grid place-items-center overflow-hidden">
                        @if($isImg)
                            <img src="{{ asset($path) }}" class="object-cover w-full h-full" alt="doc">
                        @else
                            <svg viewBox="0 0 24 24" class="h-8 w-8 text-neutral-500">
                                <path d="M7 4h7l5 5v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" fill="currentColor"/>
                            </svg>
                        @endif
                    </div>
                    <div class="p-3">
                        <a href="{{ asset($path) }}" target="_blank" class="block text-sm text-emerald-700 underline truncate">
                            {{ $name }}
                        </a>
                        <p class="text-xs text-neutral-500">{{ $size }}</p>
                    </div>

                    @if($removeAction)
                        <div class="absolute inset-0 hidden group-hover:flex items-start justify-end p-2">
                            <button type="button"
                                    class="text-xs px-2 py-1 rounded bg-white/90 backdrop-blur border hover:bg-white"
                                    wire:click="{{ $removeAction }}({{ $i }})">
                                Quitar
                            </button>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-xs text-neutral-500">Aún no hay archivos adjuntos.</p>
    @endif
</section>
