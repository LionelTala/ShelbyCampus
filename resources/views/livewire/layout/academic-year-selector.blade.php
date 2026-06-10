<div class="relative" x-data="{ open: false }" @click.away="open = false">
    <!-- Bouton -->
    <button @click="open = !open"
            class="flex items-center gap-1 sm:gap-2 px-2 sm:px-3 py-1.5 sm:py-2 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition text-sm">
        <i class="fas fa-calendar-alt text-blue-500 text-sm sm:text-base"></i>
        <span class="text-slate-700 text-xs sm:text-sm">
            @php
                $currentYear = $years->firstWhere('id', $currentYearId);
            @endphp
            {{ $currentYear ? $currentYear->name : 'Choisir' }}
        </span>
        <i class="fas fa-chevron-down text-slate-400 text-xs transition-transform duration-200" :class="{'rotate-180': open}"></i>
    </button>

    <!-- Menu déroulant personnalisé -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-1"
         class="absolute right-0 mt-2 w-48 sm:w-56 bg-white rounded-lg shadow-xl border border-slate-200 z-50 overflow-hidden">

        <div class="py-1">
            @forelse($years as $year)
                <button wire:click="setYear({{ $year->id }})"
                        @click="open = false"
                        class="w-full text-left px-4 py-2 text-sm hover:bg-blue-50 transition flex justify-between items-center">
                    <span class="{{ $currentYearId == $year->id ? 'text-blue-600 font-semibold' : 'text-slate-700' }}">
                        {{ $year->name }}
                    </span>
                    @if($currentYearId == $year->id)
                        <i class="fas fa-check text-green-500 text-sm"></i>
                    @endif
                </button>
            @empty
                <div class="px-4 py-3 text-sm text-slate-400 text-center">
                    Aucune année disponible
                </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dropdown', () => ({
            open: false,
            toggle() {
                this.open = !this.open;
            },
            close() {
                this.open = false;
            }
        }));
    });
</script>
@endpush
