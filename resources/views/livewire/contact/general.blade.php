<div 
    x-data="{
        step: @entangle('step').live,

        subject: @entangle('subject').defer,
        type: @entangle('type').live,

        // Paso 2 (ramificado)
        person_name: @entangle('person_name').defer,
        person_surname: @entangle('person_surname').defer,
        company_name: @entangle('company_name').defer,
        company_rfc: @entangle('company_rfc').defer,

        message: @entangle('message').defer,

        get validStep1() { 
            return (this.subject?.trim() || '') !== '' && ['person','company'].includes(this.type);
        },
        get messageValid() {
            return (this.message?.trim() || '').length >= 5;
        },
        get validStep2() {
            if (this.type === 'person') {
                return this.messageValid 
                    && (this.person_name?.trim() || '') !== '' 
                    && (this.person_surname?.trim() || '') !== '';
            }
            if (this.type === 'company') {
                return this.messageValid 
                    && (this.company_name?.trim() || '') !== '' 
                    && (this.company_rfc?.trim() || '') !== '';
            }
            return false;
        }
    }"
    x-effect="
        // Limpia lo que no aplica cuando cambia 'type'
        if (type === 'person') { company_name=''; company_rfc=''; $wire.set('company_name',''); $wire.set('company_rfc',''); }
        if (type === 'company') { person_name=''; person_surname=''; $wire.set('person_name',''); $wire.set('person_surname',''); }
    "
    class="max-w-2xl mx-auto p-4 sm:p-6 space-y-6"
>
    <style>[x-cloak]{display:none !important}</style>

    {{-- Progreso --}}
    <div>
        <div class="flex items-center justify-between text-sm font-medium text-neutral-600">
            <span :class="step >= 1 ? 'text-emerald-600 font-semibold' : ''">Paso 1</span>
            <span :class="step >= 2 ? 'text-emerald-600 font-semibold' : ''">Paso 2</span>
        </div>
        <div class="mt-2 h-2 bg-neutral-200 rounded-full overflow-hidden">
            <div class="h-2 bg-emerald-500 transition-all" :style="`width: ${step === 1 ? 50 : 100}%`"></div>
        </div>
    </div>

    {{-- Alert de éxito --}}
    @if (session('ok'))
        <div class="rounded-md border border-emerald-300 bg-emerald-50 px-3 py-2 text-emerald-800">
            {{ session('ok') }}
        </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-6">
        {{-- PASO 1 --}}
        <div x-show="step === 1" x-cloak class="space-y-4" wire:key="step-1">
            <div>
                <x-label>Subject</x-label>
                <x-input-error for="subject"/>
                <x-input type="text" wire:model.defer="subject" class="w-full"/>
            </div>

            <div>
                <x-label>Type</x-label>
                <x-input-error for="type"/>
                <select wire:model.defer="type" class="w-full rounded-md border-neutral-300">
                    <option value="">--Seleccione--</option>
                    <option value="person">Person</option>
                    <option value="company">Company</option>
                </select>
            </div>

            <div class="flex justify-end">
                <button type="button"
                        class="px-3 py-2 rounded bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50"
                        :disabled="!validStep1"
                        wire:click="next"
                        wire:loading.attr="disabled"
                        wire:target="next">
                    Siguiente
                </button>
            </div>
        </div>

        {{-- PASO 2 --}}
        <div x-show="step === 2" x-cloak class="space-y-6" wire:key="step-2">
            {{-- Bloque PERSONA --}}
            <template x-if="type === 'person'">
                <div class="space-y-4">
                    <div>
                        <x-label>Nombre (Persona)</x-label>
                        <x-input-error for="person_name"/>
                        <x-input type="text" wire:model.defer="person_name" class="w-full"/>
                    </div>
                    <div>
                        <x-label>Apellido (Persona)</x-label>
                        <x-input-error for="person_surname"/>
                        <x-input type="text" wire:model.defer="person_surname" class="w-full"/>
                    </div>
                </div>
            </template>

            {{-- Bloque EMPRESA --}}
            <template x-if="type === 'company'">
                <div class="space-y-4">
                    <div>
                        <x-label>Razón social</x-label>
                        <x-input-error for="company_name"/>
                        <x-input type="text" wire:model.defer="company_name" class="w-full"/>
                    </div>
                    <div>
                        <x-label>RFC</x-label>
                        <x-input-error for="company_rfc"/>
                        <x-input type="text" wire:model.defer="company_rfc" class="w-full"/>
                    </div>
                </div>
            </template>

            {{-- Campo común --}}
            <div>
                <x-label>Message</x-label>
                <x-input-error for="message"/>
                <textarea wire:model.defer="message" class="w-full min-h-[120px] rounded-md border-neutral-300"></textarea>
                <p class="mt-1 text-xs text-neutral-500" x-text="`${(message||'').length}/1000`"></p>
            </div>

            <div class="flex items-center justify-between">
                <button type="button"
                        class="px-3 py-2 rounded bg-neutral-200 text-neutral-800 hover:bg-neutral-300"
                        wire:click="back"
                        wire:loading.attr="disabled"
                        wire:target="back,next,submit">
                    Atrás
                </button>

                <button type="submit"
                        class="px-3 py-2 rounded bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50"
                        :disabled="!validStep2"
                        wire:loading.attr="disabled"
                        wire:target="submit">
                    Enviar
                </button>
            </div>
        </div>

        {{-- Loader minimal --}}
        <div class="text-xs text-neutral-500" wire:loading.delay.shortest wire:target="next,back,submit">
            Procesando…
        </div>
    </form>
</div>
