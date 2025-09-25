<div class="space-y-10">
    {{-- Datos básicos --}}
    <div class="space-y-4">
        <div>
            <x-label>Nombre</x-label>
            <x-input type="text" wire:model.defer="form.name" class="w-full" />
            @error('person.name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <x-label>Apellido</x-label>
            <x-input type="text" wire:model.defer="form.surname" class="w-full" />
            @error('person.surname') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div x-data="{}" class="space-y-3">
            <div>
                <x-label>Escolaridad</x-label>
                <select wire:model="form.education" class="w-full rounded-md border-neutral-300">
                    <option value="">-- Seleccione --</option>
                    <option value="primaria">Primaria</option>
                    <option value="secundaria">Secundaria</option>
                    <option value="preparatoria">Preparatoria</option>
                    <option value="universidad">Universidad</option>
                    <option value="posgrado">Posgrado</option>
                    <option value="other">Otro</option>
                </select>
                {{-- Como validas en el padre, usa la key completa --}}
                @error('person.education') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Alpine solo para mostrar/ocultar leyendo $wire --}}
            <div x-show="$wire.form.education === 'other'" x-cloak>
                <x-label>Especifica la escolaridad</x-label>
                <x-input type="text" wire:model.defer="form.education_other" class="w-full"
                    placeholder="Ej. Técnico en ..." />
                @error('person.education_other') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>


    </div>

    {{-- Teléfonos: input + botón + lista --}}
    @php $phones = array_values($form['phones'] ?? []); @endphp
    <section class="space-y-4">
        <h3 class="text-sm font-semibold">Teléfonos</h3>

        <div class="grid sm:grid-cols-6 gap-3">
            <div class="sm:col-span-2">
                <x-label>Tipo</x-label>
                <select wire:model="newPhoneType" class="w-full rounded-md border-neutral-300">
                    @foreach($phoneTypes as $k => $lbl)
                    <option value="{{ $k }}">{{ $lbl }}</option>
                    @endforeach
                </select>
                @error('newPhoneType') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-3">
                <x-label>Número</x-label>
                <x-input type="tel" wire:model.defer="newPhoneNumber" wire:keydown.enter.prevent="addPhoneFromInput"
                    placeholder="55-0000-0000" class="w-full" />
                @error('newPhoneNumber') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-1 flex items-end">
                <x-button type="button" class="w-full" wire:click="addPhoneFromInput">
                    Agregar
                </x-button>
            </div>
        </div>

        {{-- Lista simple --}}
        @if(empty(array_filter($phones, fn($p)=>($p['number'] ?? '') !== '')))
        <p class="text-xs text-neutral-500">No hay teléfonos agregados todavía.</p>
        @else
        <ul class="divide-y rounded border">
            @foreach($phones as $i => $p)
            @php $num = trim($p['number'] ?? ''); @endphp
            @if($num !== '')
            <li class="flex items-center justify-between gap-3 p-2" wire:key="phone-{{ $i }}">
                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex items-center rounded-full bg-neutral-100 px-2 py-0.5 text-[11px] uppercase tracking-wide text-neutral-700">
                        {{ $phoneTypes[$p['type'] ?? 'mobile'] ?? 'Otro' }}
                    </span>
                    <span class="text-sm text-neutral-800">{{ $num }}</span>
                </div>
                <button type="button" class="text-xs px-2 py-1 rounded bg-neutral-100 hover:bg-neutral-200"
                    wire:click="removePhone({{ $i }})">
                    Quitar
                </button>
            </li>
            @endif
            @endforeach
        </ul>
        @endif

        @error('person.phones') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
    </section>

    {{-- Correos: input + botón + lista --}}
    @php $emails = array_values($form['emails'] ?? []); @endphp
    <section class="space-y-4">
        <h3 class="text-sm font-semibold">Correos</h3>

        <div class="grid sm:grid-cols-6 gap-3">
            <div class="sm:col-span-5">
                <x-label>Email</x-label>
                <x-input type="email" wire:model.defer="newEmail" wire:keydown.enter.prevent="addEmailFromInput"
                    placeholder="correo@dominio.com" class="w-full" />
                @error('newEmail') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-1 flex items-end">
                <x-button type="button" class="w-full" wire:click="addEmailFromInput">
                    Agregar
                </x-button>
            </div>
        </div>

        @php
        $emailsClean = array_values(array_filter($emails, fn($e)=>trim($e['email'] ?? '') !== ''));
        @endphp

        @if(empty($emailsClean))
        <p class="text-xs text-neutral-500">No hay correos agregados todavía.</p>
        @else
        <ul class="divide-y rounded border">
            @foreach($emailsClean as $i => $e)
            <li class="flex items-center justify-between gap-3 p-2" wire:key="email-{{ $i }}">
                <span class="text-sm text-neutral-800">{{ $e['email'] }}</span>
                <button type="button" class="text-xs px-2 py-1 rounded bg-neutral-100 hover:bg-neutral-200"
                    wire:click="removeEmail({{ $i }})">
                    Quitar
                </button>
            </li>
            @endforeach
        </ul>
        @endif

        @error('person.emails') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
    </section>


    {{-- =========================
    Adjuntos (Dropzone auto-add)
    ========================= --}}
    <livewire:ui.dropzone wire:model="form.attachments" {{-- el hijo expone $files modelable --}} :multiple="true"
        accept=".pdf,.jpg,.jpeg,.png" />



    {{-- =========================
    Variante (radios) + secciones
    ========================= --}}
    <fieldset class="space-y-2">
        <legend class="text-sm font-semibold">Tipo de persona</legend>

        <div class="flex flex-col sm:flex-row gap-3">
            <label class="inline-flex items-center gap-2">
                <input type="radio" class="rounded border-neutral-300" wire:model="form.variant" value="1">
                <span class="text-sm">Persona física</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="radio" class="rounded border-neutral-300" wire:model="form.variant" value="2">
                <span class="text-sm">Persona moral</span>
            </label>
        </div>

        @error('person.variant')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </fieldset>

    {{-- Secciones condicionales (solo UI; datos se atan con Livewire) --}}
    <div x-data="{}" class="space-y-4">
        {{-- Opción 1: Persona Física --}}
        <div x-show="$wire.form.variant === '1'" x-transition x-cloak class="grid sm:grid-cols-2 gap-3">
            <div>
                <x-label>CURP</x-label>
                <x-input type="text" class="w-full uppercase" maxlength="18" wire:model.defer="form.pf.curp" />
                @error('person.pf.curp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-label>Fecha de nacimiento</x-label>
                <x-input type="date" class="w-full" wire:model.defer="form.pf.dob" />
                @error('person.pf.dob') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Opción 2: Persona Moral --}}
        <div x-show="$wire.form.variant === '2'" x-transition x-cloak class="grid sm:grid-cols-2 gap-3">
            <div class="sm:col-span-2">
                <x-label>Razón social</x-label>
                <x-input type="text" class="w-full" wire:model.defer="form.pm.razon_social" />
                @error('person.pm.razon_social') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-label>RFC</x-label>
                <x-input type="text" class="w-full uppercase" maxlength="13" wire:model.defer="form.pm.rfc" />
                @error('person.pm.rfc') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>


    {{-- =========================
    Representante
    ========================= --}}
    <fieldset class="space-y-2">
        <legend class="text-sm font-semibold">Es representante</legend>

        <div class="flex flex-col sm:flex-row gap-3">
            <label class="inline-flex items-center gap-2">
                <input type="radio" class="rounded border-neutral-300" wire:model="form.representante" value="1">
                <span class="text-sm">Sí</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="radio" class="rounded border-neutral-300" wire:model="form.representante" value="2">
                <span class="text-sm">No</span>
            </label>
        </div>

        @error('form.representante')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </fieldset>

    {{-- Representante visible sólo si es "sí" --}}
    <div x-data="{}" x-show="$wire.form.representante == '1'" x-transition x-cloak class="mt-4 space-y-6">
        {{-- Datos del representante --}}
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <x-label>Nombre del representante</x-label>
                <x-input type="text" class="w-full" wire:model.defer="form.rep.name" />
                @error('form.rep.name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-label>Apellidos del representante</x-label>
                <x-input type="text" class="w-full" wire:model.defer="form.rep.surname" />
                @error('form.rep.surname') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Checklist de documentos --}}
        <div>
            <x-label>Documentos que lo avalan</x-label>
            <div class="mt-2 grid sm:grid-cols-2 gap-3">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" wire:model="form.rep.docs.doc1" class="rounded border-neutral-300">
                    <span class="text-sm">Poder notarial</span>
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" wire:model="form.rep.docs.doc2" class="rounded border-neutral-300">
                    <span class="text-sm">Carta poder simple</span>
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" wire:model="form.rep.docs.doc3" class="rounded border-neutral-300">
                    <span class="text-sm">Identificación oficial</span>
                </label>
            </div>
        </div>

        {{-- Dropzones por doc (cada uno con su propio wire:model) --}}
        <div class="space-y-6">
            <div x-show="$wire.form.rep.docs?.doc1" x-cloak>
  <livewire:ui.dropzone
      wire:key="dz-rep-doc1"
      wire:model="form.rep.files.doc1"
      :label="'Poder notarial'"
      :multiple="false"
      accept=".pdf,.jpg,.jpeg,.png"
  />
</div>

<div x-show="$wire.form.rep.docs?.doc2" x-cloak>
  <livewire:ui.dropzone
      wire:key="dz-rep-doc2"
      wire:model="form.rep.files.doc2"
      :label="'Carta poder simple'"
      :multiple="true"
      accept=".pdf,.jpg,.jpeg,.png"
  />
</div>

<div x-show="$wire.form.rep.docs?.doc3" x-cloak>
  <livewire:ui.dropzone
      wire:key="dz-rep-doc3"
      wire:model="form.rep.files.doc3"
      :label="'Identificación oficial'"
      :multiple="true"
      accept=".pdf,.jpg,.jpeg,.png"
  />
</div>

        </div>
    </div>
</div>