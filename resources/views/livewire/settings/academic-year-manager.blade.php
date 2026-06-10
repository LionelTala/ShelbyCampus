@php
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- Messages flash -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 sm:gap-3">
                    <i class="fas fa-check-circle text-green-500 text-lg sm:text-xl"></i>
                    <span class="text-green-700 text-sm sm:text-base">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-green-500">✕</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 sm:gap-3">
                    <i class="fas fa-exclamation-circle text-red-500 text-lg sm:text-xl"></i>
                    <span class="text-red-700 text-sm sm:text-base">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-red-500">✕</button>
            </div>
        </div>
    @endif

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Années académiques</h1>
            <p class="text-sm sm:text-base text-slate-500">Gérez les années scolaires de votre centre</p>
        </div>
        <button wire:click="openCreateModal"
                class="px-3 sm:px-4 py-1.5 sm:py-2 text-white rounded-lg shadow-md hover:shadow-lg transition text-sm sm:text-base"
                style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
            <i class="fas fa-plus mr-1 sm:mr-2"></i>Nouvelle année
        </button>
    </div>

    <!-- Recherche -->
    <div class="mb-4 sm:mb-6">
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" wire:model.live.debounce.300ms="search"
                   class="w-full pl-9 sm:pl-10 pr-4 py-2 text-sm sm:text-base border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                   placeholder="Rechercher une année...">
        </div>
    </div>

    <!-- Liste des années -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">

        <!-- Version mobile (cartes) -->
        <div class="block sm:hidden divide-y divide-slate-100">
            @forelse($years as $year)
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold"
                                 style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                {{ substr($year->name, 2, 2) }}
                            </div>
                            <span class="font-medium text-slate-800">{{ $year->name }}</span>
                        </div>
                        @if($year->is_current)
                            <span class="badge badge-success text-xs">En cours</span>
                        @endif
                    </div>
                    <div class="text-xs text-slate-500 mb-2">
                        {{ $year->start_date->format('d/m/Y') }} → {{ $year->end_date->format('d/m/Y') }}
                    </div>
                    <div class="flex justify-between items-center">
                        <div>
                            @if($year->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-error">Inactive</span>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            @if(!$year->is_current)
                                <button wire:click="setCurrent({{ $year->id }})" class="text-green-600 hover:text-green-800 p-1" title="Définir comme année en cours">
                                    <i class="fas fa-calendar-check"></i>
                                </button>
                            @endif
                            <button wire:click="openEditModal({{ $year->id }})" class="p-1" style="color: {{ $primaryColor }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button wire:click="openDeleteModal({{ $year->id }})" class="text-red-600 hover:text-red-800 p-1">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500">
                    <i class="fas fa-calendar-alt text-3xl mb-2 block opacity-50"></i>
                    <p>Aucune année académique</p>
                    <button wire:click="openCreateModal" class="mt-2 text-sm" style="color: {{ $primaryColor }}">Créer la première année</button>
                </div>
            @endforelse
        </div>

        <!-- Version desktop (tableau) -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm sm:text-base">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Année</th>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600 hidden sm:table-cell">Début</th>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600 hidden sm:table-cell">Fin</th>
                        <th class="text-center py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Statut</th>
                        <th class="text-center py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($years as $year)
                        <tr class="border-b border-slate-100 hover:bg-slate-50">
                            <td class="py-2 sm:py-3 px-3 sm:px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold"
                                         style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                        {{ substr($year->name, 2, 2) }}
                                    </div>
                                    <span class="font-medium text-slate-800">{{ $year->name }}</span>
                                    @if($year->is_current)
                                        <span class="badge badge-success text-xs ml-1">En cours</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4 hidden sm:table-cell text-slate-600">
                                {{ $year->start_date->format('d/m/Y') }}
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4 hidden sm:table-cell text-slate-600">
                                {{ $year->end_date->format('d/m/Y') }}
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4 text-center">
                                @if($year->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-error">Inactive</span>
                                @endif
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4 text-center whitespace-nowrap">
                                @if(!$year->is_current)
                                    <button wire:click="setCurrent({{ $year->id }})" class="text-green-600 hover:text-green-800 mx-0.5 sm:mx-1 p-1" title="Définir comme année en cours">
                                        <i class="fas fa-calendar-check text-sm sm:text-base"></i>
                                    </button>
                                @endif
                                <button wire:click="openEditModal({{ $year->id }})" class="hover:text-blue-800 mx-0.5 sm:mx-1 p-1" style="color: {{ $primaryColor }}">
                                    <i class="fas fa-edit text-sm sm:text-base"></i>
                                </button>
                                <button wire:click="openDeleteModal({{ $year->id }})" class="text-red-600 hover:text-red-800 mx-0.5 sm:mx-1 p-1">
                                    <i class="fas fa-trash-alt text-sm sm:text-base"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 sm:py-8 text-center text-slate-500">
                                <i class="fas fa-calendar-alt text-3xl sm:text-4xl mb-2 block opacity-50"></i>
                                <p class="text-sm sm:text-base">Aucune année académique</p>
                                <button wire:click="openCreateModal" class="mt-2 text-sm" style="color: {{ $primaryColor }}">Créer la première année</button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 sm:p-4 border-t border-slate-200">
            {{ $years->links() }}
        </div>
    </div>

    <!-- MODAL FORMULAIRE -->
    @if($showFormModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" wire:click.self="closeFormModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">
                            {{ $isEditMode ? 'Modifier l\'année' : 'Nouvelle année académique' }}
                        </h3>
                        <button wire:click="closeFormModal" class="text-slate-400 hover:text-slate-600 transition p-1">
                            <i class="fas fa-times text-lg sm:text-xl"></i>
                        </button>
                    </div>

                    <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}" class="space-y-3 sm:space-y-4">
                        <!-- Nom -->
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Nom *</label>
                            <input type="text" wire:model="name" placeholder="Ex: 2024-2025"
                                   class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Dates -->
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Début *</label>
                                <input type="date" wire:model="start_date"
                                       class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('start_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Fin *</label>
                                <input type="date" wire:model="end_date"
                                       class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('end_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Options -->
                        <div class="flex flex-wrap gap-4 sm:gap-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="is_current" class="toggle toggle-sm sm:toggle-md">
                                <span class="text-xs sm:text-sm text-slate-700">Année en cours</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="is_active" class="toggle toggle-sm sm:toggle-md">
                                <span class="text-xs sm:text-sm text-slate-700">Active</span>
                            </label>
                        </div>

                        <!-- Boutons -->
                        <div class="flex justify-end gap-2 sm:gap-3 pt-3 sm:pt-4 border-t">
                            <button type="button" wire:click="closeFormModal"
                                    class="px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                                Annuler
                            </button>
                            <button type="submit"
                                    class="px-4 sm:px-6 py-1.5 sm:py-2 text-sm text-white rounded-lg hover:shadow-lg transition"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                <i class="fas {{ $isEditMode ? 'fa-save' : 'fa-plus' }} mr-1 sm:mr-2"></i>
                                {{ $isEditMode ? 'Modifier' : 'Créer' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL CONFIRMATION -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" wire:click.self="closeDeleteModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full">
                <div class="p-4 sm:p-6">
                    <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-sm sm:text-base"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Confirmation</h3>
                    </div>
                    <p class="text-sm sm:text-base text-slate-600 mb-5 sm:mb-6">
                        Supprimer cette année académique ?
                    </p>
                    <div class="flex justify-end gap-2 sm:gap-3">
                        <button wire:click="closeDeleteModal" class="px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                            Annuler
                        </button>
                        <button wire:click="delete" class="px-3 sm:px-4 py-1.5 sm:py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-trash-alt mr-1 sm:mr-2"></i>Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
