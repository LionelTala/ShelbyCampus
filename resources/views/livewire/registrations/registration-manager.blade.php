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
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Inscriptions</h1>
            <p class="text-sm sm:text-base text-slate-500">Gérez les inscriptions des étudiants</p>
        </div>
        <button wire:click="openRegistrationModal"
                class="px-3 sm:px-4 py-1.5 sm:py-2 text-white rounded-lg shadow-md hover:shadow-lg transition text-sm sm:text-base"
                style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
            <i class="fas fa-user-plus mr-1 sm:mr-2"></i>Nouvelle inscription
        </button>
    </div>

    <!-- Filtres -->
    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 mb-4 sm:mb-6">
        <div class="flex-1">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" wire:model.live.debounce.300ms="search"
                       class="w-full pl-9 sm:pl-10 pr-4 py-2 text-sm sm:text-base border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="Rechercher (nom, prénom, matricule)...">
            </div>
        </div>
        <div>
            <select wire:model.live="programFilter" class="custom-select w-full sm:w-40 px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                <option value="">Toutes formations</option>
                @foreach($programs as $program)
                    <option value="{{ $program->id }}">{{ $program->shortcode }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <select wire:model.live="yearFilter" class="custom-select w-full sm:w-40 px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                <option value="">Toutes années</option>
                @foreach($academicYears as $year)
                    <option value="{{ $year->id }}">{{ $year->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Liste des inscriptions - Version responsive -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">

        <!-- Version mobile (cartes) -->
        <div class="block sm:hidden divide-y divide-slate-100">
            @forelse($registrations as $reg)
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <span class="font-mono text-xs font-bold" style="color: {{ $primaryColor }}">{{ $reg->student->matricule ?? 'N/A' }}</span>
                        <span class="badge {{ $reg->status === 'enrolled' ? 'badge-primary' : ($reg->status === 'validated' ? 'badge-success' : 'badge-error') }} text-xs">
                            {{ $reg->status }}
                        </span>
                    </div>
                    <p class="font-medium text-slate-800">{{ $reg->student->first_name }} {{ $reg->student->last_name }}</p>
                    <p class="text-xs text-slate-400 mb-2">{{ $reg->registration_number }}</p>
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-xs text-slate-500">{{ $reg->program->shortcode }} - {{ $reg->level->name }}</span>
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="viewRegistrationForm({{ $reg->id }})" class="text-green-600 hover:text-green-800 p-1">
                                <i class="fas fa-file-pdf"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $reg->id }})" class="text-red-600 hover:text-red-800 p-1">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500">
                    <i class="fas fa-user-graduate text-3xl mb-2 block opacity-50"></i>
                    <p>Aucune inscription trouvée</p>
                    <button wire:click="openRegistrationModal" class="mt-2 text-sm" style="color: {{ $primaryColor }}">Nouvelle inscription</button>
                </div>
            @endforelse
        </div>

        <!-- Version desktop (tableau) -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm sm:text-base">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Matricule</th>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Étudiant</th>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600 hidden sm:table-cell">Formation</th>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Niveau</th>
                        <th class="text-center py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Statut</th>
                        <th class="text-center py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $reg)
                        <tr class="border-b border-slate-100 hover:bg-slate-50">
                            <td class="py-2 sm:py-3 px-3 sm:px-4">
                                <span class="font-mono text-xs font-bold" style="color: {{ $primaryColor }}">{{ $reg->student->matricule ?? 'N/A' }}</span>
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    @if($reg->student->photo)
                                        <img src="{{ Storage::url($reg->student->photo) }}" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center text-white text-xs sm:text-sm font-bold"
                                             style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                            {{ substr($reg->student->first_name, 0, 1) }}{{ substr($reg->student->last_name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-slate-800">{{ $reg->student->first_name }} {{ $reg->student->last_name }}</p>
                                        <p class="text-xs text-slate-400">{{ $reg->registration_number }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4 hidden sm:table-cell">
                                <span class="text-sm">{{ $reg->program->shortcode }}</span>
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4">
                                <span class="text-sm">{{ $reg->level->name }}</span>
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4 text-center">
                                @php
                                    $statusColors = [
                                        'enrolled' => 'badge-primary',
                                        'validated' => 'badge-success',
                                        'failed' => 'badge-error',
                                        'retaking' => 'badge-warning',
                                    ];
                                @endphp
                                <span class="badge {{ $statusColors[$reg->status] ?? 'badge-ghost' }} text-xs">
                                    {{ $reg->status }}
                                </span>
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4 text-center whitespace-nowrap">
                                <button wire:click="viewRegistrationForm({{ $reg->id }})" class="text-green-600 hover:text-green-800 mx-0.5 sm:mx-1 p-1" title="Fiche inscription">
                                    <i class="fas fa-file-pdf text-sm sm:text-base"></i>
                                </button>
                                <button wire:click="confirmDelete({{ $reg->id }})" class="text-red-600 hover:text-red-800 mx-0.5 sm:mx-1 p-1">
                                    <i class="fas fa-trash-alt text-sm sm:text-base"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 sm:py-8 text-center text-slate-500">
                                <i class="fas fa-user-graduate text-3xl sm:text-4xl mb-2 block opacity-50"></i>
                                <p class="text-sm sm:text-base">Aucune inscription trouvée</p>
                                <button wire:click="openRegistrationModal" class="mt-2 text-sm" style="color: {{ $primaryColor }}">Nouvelle inscription</button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 sm:p-4 border-t border-slate-200">
            {{ $registrations->links() }}
        </div>
    </div>

    <!-- MODAL D'INSCRIPTION -->
    @if($showRegistrationModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" wire:click.self="closeRegistrationModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto border border-slate-200">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Nouvelle inscription</h3>
                        <button wire:click="closeRegistrationModal" class="text-slate-400 hover:text-slate-600 transition p-1">
                            <i class="fas fa-times text-lg sm:text-xl"></i>
                        </button>
                    </div>

                    <form wire:submit.prevent="register" class="space-y-3 sm:space-y-4">
                        <!-- Section identité -->
                        <div class="border-b pb-3">
                            <h4 class="text-md font-semibold text-slate-700 mb-3">Informations étudiant</h4>
                            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Prénom <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model="first_name" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    @error('first_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Nom <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model="last_name" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    @error('last_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:gap-4 mt-3">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Date naissance <span class="text-red-500">*</span></label>
                                    <input type="date" wire:model="birth_date" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    @error('birth_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Lieu naissance</label>
                                    <input type="text" wire:model="birth_place" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Numero CNI </label>
                                    <input type="text" wire:model="num_cni" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    @error('num_cni') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Nationalité <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model="nationalite" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    @error('nationalite') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                            </div>
                            <div class="grid grid-cols-2 gap-3 sm:gap-4 mt-3">
                                 <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Sexe <span class="text-red-500">*</span> </label>
                                    <select wire:model="sexe" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white">
                                         <option >Choisir</option>
                                         <option value="masculin">Masculin</option>
                                         <option value="feminin">Feminin</option>
                                    </select>
                                    @error('sexe') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Region D'origine</label>
                                    <input type="text" wire:model="region" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg">
                                    @error('region') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:gap-4 mt-3">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Téléphone</label>
                                    <input type="tel" wire:model="phone" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Email</label>
                                    <input type="email" wire:model="email" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg">
                                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="mt-3">
                                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Adresse</label>
                                <textarea wire:model="address" rows="2" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg"></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:gap-4 mt-3">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Photo</label>
                                    <input type="file" wire:model="photo" accept="image/*" class="text-sm border-black">
                                    @error('photo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:gap-4 mt-3">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Parent/Tuteur</label>
                                    <input type="text" wire:model="parent_name" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Tél. parent</label>
                                    <input type="tel" wire:model="parent_phone" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg">
                                </div>
                            </div>
                        </div>

                        <!-- Section inscription -->
                        <div>
                            <h4 class="text-md font-semibold text-slate-700 mb-3">Informations inscription</h4>

                            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Formation <span class="text-red-500">*</span></label>
                                    <select wire:model.live="program_id" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white">
                                        <option value="">Sélectionner</option>
                                        @foreach($programs as $program)
                                            <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->shortcode }})</option>
                                        @endforeach
                                    </select>
                                    @error('program_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Niveau <span class="text-red-500">*</span></label>
                                    <select wire:model.live="level_id" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white">
                                        <option value="">Sélectionner</option>
                                        @foreach($availableLevels as $level)
                                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('level_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="mt-3">
                                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Année académique <span class="text-red-500">*</span></label>
                                <select wire:model="academic_year_id" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white">
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                                    @endforeach
                                </select>
                                @error('academic_year_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:gap-4 mt-3">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Scolarité (FCFA)</label>
                                    <input type="number" wire:model="tuition_fee" readonly class="w-full px-3 sm:px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg font-semibold">
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Montant payé (FCFA)</label>
                                    <input type="number" wire:model.live="amount_paid" min="0" step="1000" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            <div class="mt-3">
                                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Reste à payer (FCFA)</label>
                                <input type="number" wire:model="remaining_amount" readonly class="w-full px-3 sm:px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg text-orange-600 font-semibold">
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="flex justify-end gap-2 sm:gap-3 pt-3 sm:pt-4 border-t">
                            <button type="button" wire:click="closeRegistrationModal" class="px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                                Annuler
                            </button>
                            <button type="submit" class="px-4 sm:px-6 py-1.5 sm:py-2 text-sm text-white rounded-lg hover:opacity-90 transition"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                <i class="fas fa-save mr-1 sm:mr-2"></i>Inscrire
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
                        Supprimer cette inscription ? L'étudiant sera également supprimé s'il n'a pas d'autres inscriptions.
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

<!-- Styles spécifiques pour Safari -->
<style>
    /* Styles pour les select sur Safari (anciennes versions) */
    .custom-select {
        -webkit-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1rem;
        padding-right: 2rem !important;
        cursor: pointer;
    }

    .custom-select:hover {
        border-color: #94a3b8;
    }

    .custom-select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
    }

    /* Fallback pour les très anciennes versions de Safari */
    @media not all and (min-resolution:.001dpcm) {
        @supports (-webkit-appearance:none) and (stroke-color:transparent) {
            .custom-select {
                background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
                background-repeat: no-repeat;
                background-position: right 0.75rem center;
                background-size: 1rem;
            }
        }
    }

    /* Ajustements pour iOS */
    @supports (-webkit-touch-callout: none) {
        .custom-select {
            font-size: 16px; /* Empêche le zoom automatique sur iOS */
        }
    }
</style>
