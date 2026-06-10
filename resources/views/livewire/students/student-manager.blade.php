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
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Gestion des étudiants</h1>
            <p class="text-sm sm:text-base text-slate-500">Consultez et gérez les étudiants de votre centre</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if($levelFilter)
                <button wire:click="generateLevelStudentCards" class="px-3 sm:px-4 py-1.5 sm:py-2 text-white rounded-lg text-sm transition hover:opacity-90"
                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <i class="fas fa-id-card mr-1 sm:mr-2"></i>Cartes du niveau
                </button>
                <button wire:click="generateLevelCertificates" class="px-3 sm:px-4 py-1.5 sm:py-2 text-white rounded-lg text-sm transition hover:opacity-90"
                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <i class="fas fa-certificate mr-1 sm:mr-2"></i>Certificats du niveau
                </button>
            @endif
            <button wire:click="exportList" class="px-3 sm:px-4 py-1.5 sm:py-2 text-white rounded-lg text-sm transition hover:opacity-90"
                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                <i class="fas fa-file-pdf mr-1 sm:mr-2"></i>Exporter la liste
            </button>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-4 sm:mb-6">
        <div class="p-4 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Recherche</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" wire:model.live.debounce.300ms="search"
                               class="w-full pl-9 sm:pl-10 pr-3 sm:pr-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="Nom, prénom ou matricule...">
                    </div>
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Formation</label>
                    <select wire:model.live="programFilter" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Toutes les formations</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->shortcode }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Niveau</label>
                    <select wire:model.live="levelFilter" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Tous les niveaux</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Statut</label>
                    <select wire:model.live="statusFilter" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Tous les statuts</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des étudiants avec scroll indépendant -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">

        <!-- Conteneur avec scroll uniquement pour le tableau -->
        <div class="student-table-container">
            <!-- Version mobile (cartes) -->
            <div class="block sm:hidden divide-y divide-slate-100 max-h-[60vh] overflow-y-auto">
                @forelse($students as $student)
                    @php $currentReg = $student->registrations->first(); @endphp
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-center gap-2">
                                @if($student->photo)
                                    <img src="{{ Storage::url($student->photo) }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-xs font-bold"
                                         style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                        {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $student->first_name }} {{ $student->last_name }}</p>
                                    <p class="text-xs text-slate-400">{{ $student->matricule }}</p>
                                </div>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $student->status === 'active' ? 'bg-green-100 text-green-700' : ($student->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ $statuses[$student->status] }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 mb-2">
                            {{ $currentReg?->program->shortcode ?? '-' }} - {{ $currentReg?->level->name ?? '-' }}
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="text-xs text-slate-500">
                                <i class="fas fa-phone mr-1"></i>{{ $student->phone ?? '-' }}
                            </div>
                            <div class="flex gap-2">
                                <button wire:click="openViewModal({{ $student->id }})" class="p-2 rounded-lg hover:bg-slate-100 transition" title="Voir">
                                    <i class="fas fa-eye" style="color: {{ $primaryColor }}"></i>
                                </button>
                                <button wire:click="openEditModal({{ $student->id }})" class="p-2 rounded-lg hover:bg-green-50 transition" title="Modifier">
                                    <i class="fas fa-edit" style="color: {{ $primaryColor }}"></i>
                                </button>
                                <button wire:click="openDeleteModal({{ $student->id }})" class="p-2 rounded-lg hover:bg-red-50 transition" title="Supprimer">
                                    <i class="fas fa-trash-alt text-red-500"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-500">
                        <i class="fas fa-user-graduate text-4xl mb-2 block opacity-50"></i>
                        <p>Aucun étudiant trouvé</p>
                    </div>
                @endforelse
            </div>

            <!-- Version desktop (tableau avec scroll) -->
            <div class="hidden sm:block overflow-x-auto">
                <div class="student-table-wrapper" style="max-height: 550px; overflow-y: auto; overflow-x: auto;">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 sticky top-0 z-10">
                            <tr class="border-b border-slate-200">
                                <th class="text-left py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Matricule</th>
                                <th class="text-left py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Étudiant</th>
                                <th class="text-left py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50 hidden lg:table-cell">Contact</th>
                                <th class="text-center py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Statut</th>
                                <th class="text-center py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                @php $currentReg = $student->registrations->first(); @endphp
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                                    <td class="py-3 px-4">
                                        <span class="font-mono text-xs font-bold" style="color: {{ $primaryColor }}">{{ $student->matricule }}</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-3">
                                            @if($student->photo)
                                                <img src="{{ Storage::url($student->photo) }}" class="w-8 h-8 rounded-full object-cover">
                                            @else
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold"
                                                     style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                                    {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-medium text-slate-800">{{ $student->first_name }} {{ $student->last_name }}</p>
                                                <p class="text-xs text-slate-400">{{ $currentReg?->program->shortcode ?? '-' }} - {{ $currentReg?->level->name ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 hidden lg:table-cell">
                                        <p class="text-xs text-slate-500">{{ $student->phone ?? '-' }}</p>
                                        <p class="text-xs text-slate-400">{{ $student->email ?? '-' }}</p>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium {{ $student->status === 'active' ? 'bg-green-100 text-green-700' : ($student->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                            {{ $statuses[$student->status] }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <button wire:click="openViewModal({{ $student->id }})" class="p-1.5 rounded-lg hover:bg-slate-100 transition mx-0.5" title="Voir">
                                            <i class="fas fa-eye" style="color: {{ $primaryColor }}"></i>
                                        </button>
                                        <button wire:click="openEditModal({{ $student->id }})" class="p-1.5 rounded-lg hover:bg-green-50 transition mx-0.5" title="Modifier">
                                            <i class="fas fa-edit" style="color: {{ $primaryColor }}"></i>
                                        </button>
                                        <button wire:click="openDeleteModal({{ $student->id }})" class="p-1.5 rounded-lg hover:bg-red-50 transition mx-0.5" title="Supprimer">
                                            <i class="fas fa-trash-alt text-red-500"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-500">
                                        <i class="fas fa-user-graduate text-4xl mb-2 block opacity-50"></i>
                                        <p>Aucun étudiant trouvé</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="p-3 sm:p-4 border-t border-slate-200 bg-slate-50">
            {{ $students->links() }}
        </div>
    </div>

    <!-- MODAL VOIR ÉTUDIANT -->
    @if($showViewModal && $viewingStudent)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="closeViewModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-white border-b border-slate-200 p-4 flex justify-between items-center">
                    <h3 class="text-lg sm:text-xl font-bold text-slate-800">Fiche étudiant</h3>
                    <button wire:click="closeViewModal" class="text-slate-400 hover:text-slate-600 transition p-1">
                        <i class="fas fa-times text-lg sm:text-xl"></i>
                    </button>
                </div>
                <div class="p-4 sm:p-6">
                    <div class="flex flex-col sm:flex-row gap-6">
                        <!-- Photo -->
                        <div class="text-center">
                            @if($viewingStudent->photo)
                                <img src="{{ Storage::url($viewingStudent->photo) }}" class="w-28 h-28 sm:w-32 sm:h-32 rounded-full object-cover mx-auto border-4" style="border-color: {{ $primaryColor }}">
                            @else
                                <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-full flex items-center justify-center text-white text-3xl sm:text-4xl font-bold mx-auto"
                                     style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                    {{ substr($viewingStudent->first_name, 0, 1) }}{{ substr($viewingStudent->last_name, 0, 1) }}
                                </div>
                            @endif
                            <div class="mt-4 flex justify-center gap-2">
                                <button wire:click="generateStudentCard({{ $viewingStudent->id }})" class="px-3 py-1 text-white rounded-lg text-xs hover:opacity-90 transition"
                                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                    <i class="fas fa-id-card mr-1"></i>Carte
                                </button>
                                <button wire:click="generateCertificate({{ $viewingStudent->id }})" class="px-3 py-1 text-white rounded-lg text-xs hover:opacity-90 transition"
                                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                    <i class="fas fa-certificate mr-1"></i>Certificat
                                </button>
                            </div>
                        </div>
                        <!-- Infos -->
                        <div class="flex-1 space-y-3">
                            <div class="grid grid-cols-2 gap-2 text-sm">
                                <p><span class="font-semibold text-slate-700">Matricule:</span> <span class="text-slate-600">{{ $viewingStudent->matricule }}</span></p>
                                <p><span class="font-semibold text-slate-700">Statut:</span> <span class="text-slate-600">{{ $statuses[$viewingStudent->status] }}</span></p>
                                <p><span class="font-semibold text-slate-700">Nom complet:</span> <span class="text-slate-600">{{ $viewingStudent->first_name }} {{ $viewingStudent->last_name }}</span></p>
                                <p><span class="font-semibold text-slate-700">Date naissance:</span> <span class="text-slate-600">{{ $viewingStudent->birth_date->format('d/m/Y') }}</span></p>
                                <p><span class="font-semibold text-slate-700">Lieu naissance:</span> <span class="text-slate-600">{{ $viewingStudent->birth_place ?? '-' }}</span></p>
                                <p><span class="font-semibold text-slate-700">Téléphone:</span> <span class="text-slate-600">{{ $viewingStudent->phone ?? '-' }}</span></p>
                                <p><span class="font-semibold text-slate-700">Email:</span> <span class="text-slate-600">{{ $viewingStudent->email ?? '-' }}</span></p>
                                <p><span class="font-semibold text-slate-700">Adresse:</span> <span class="text-slate-600">{{ $viewingStudent->address ?? '-' }}</span></p>
                                <p><span class="font-semibold text-slate-700">Parent/Tuteur:</span> <span class="text-slate-600">{{ $viewingStudent->parent_name ?? '-' }}</span></p>
                                <p><span class="font-semibold text-slate-700">Tél. parent:</span> <span class="text-slate-600">{{ $viewingStudent->parent_phone ?? '-' }}</span></p>
                            </div>
                            <hr class="border-slate-200">
                            <p class="text-sm font-semibold text-slate-700">Inscriptions:</p>
                            @foreach($viewingStudent->registrations as $reg)
                                <div class="bg-slate-50 rounded-lg p-2 text-sm">
                                    <p><span class="font-semibold text-slate-700">Formation:</span> {{ $reg->program->name }}</p>
                                    <p><span class="font-semibold text-slate-700">Niveau:</span> {{ $reg->level->name }}</p>
                                    <p><span class="font-semibold text-slate-700">Année:</span> {{ $reg->academicYear->name }}</p>
                                    <p><span class="font-semibold text-slate-700">Statut inscription:</span> {{ $reg->status }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL MODIFIER ÉTUDIANT -->
    @if($showEditModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="closeEditModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-white border-b border-slate-200 p-4 flex justify-between items-center">
                    <h3 class="text-lg sm:text-xl font-bold text-slate-800">Modifier l'étudiant</h3>
                    <button wire:click="closeEditModal" class="text-slate-400 hover:text-slate-600 transition p-1">
                        <i class="fas fa-times text-lg sm:text-xl"></i>
                    </button>
                </div>
                <div class="p-4 sm:p-6">
                    <form wire:submit.prevent="update" class="space-y-4">
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Prénom <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="first_name" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('first_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nom <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="last_name" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('last_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Photo</label>
                            <div class="flex items-center gap-4 flex-wrap">
                                @if($existingPhoto)
                                    <img src="{{ Storage::url($existingPhoto) }}" class="w-10 h-10 rounded-full object-cover">
                                @endif
                                <input type="file" wire:model="photo" accept="image/*" class="text-sm">
                            </div>
                            @error('photo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Date naissance <span class="text-red-500">*</span></label>
                                <input type="date" wire:model="birth_date" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                                @error('birth_date') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Lieu naissance</label>
                                <input type="text" wire:model="birth_place" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Numéro CNI</label>
                                <input type="text" wire:model="num_cni" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                                @error('num_cni') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nationalité <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="nationalite" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                                @error('nationalite') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Sexe <span class="text-red-500">*</span></label>
                                <select wire:model="sexe" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                    <option value="">Choisir</option>
                                    <option value="masculin">Masculin</option>
                                    <option value="feminin">Feminin</option>
                                </select>
                                @error('sexe') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Région d'origine</label>
                                <input type="text" wire:model="region" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Téléphone</label>
                                <input type="tel" wire:model="phone" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                                <input type="email" wire:model="email" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Adresse</label>
                            <textarea wire:model="address" rows="2" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Parent/Tuteur</label>
                                <input type="text" wire:model="parent_name" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Tél. parent</label>
                                <input type="tel" wire:model="parent_phone" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Statut</label>
                            <select wire:model="status" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                @foreach($statuses as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-slate-200">
                            <button type="button" wire:click="closeEditModal" class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                                Annuler
                            </button>
                            <button type="submit" class="w-full sm:w-auto px-6 py-2 text-white rounded-lg hover:opacity-90 transition text-sm"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                <i class="fas fa-save mr-2"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL SUPPRESSION -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full">
                <div class="p-4 sm:p-6">
                    <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-sm sm:text-base"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Confirmation</h3>
                    </div>
                    <p class="text-sm sm:text-base text-slate-600 mb-5 sm:mb-6">
                        Supprimer cet étudiant ? Toutes ses données seront perdues.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3">
                        <button wire:click="closeDeleteModal" class="w-full sm:w-auto px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                            Annuler
                        </button>
                        <button wire:click="delete" class="w-full sm:w-auto px-3 sm:px-4 py-1.5 sm:py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-trash-alt mr-1 sm:mr-2"></i>Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Styles pour Safari, mobile et scroll indépendant -->
<style>
    /* Styles pour les select sur Safari */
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
        border-color: {{ $primaryColor }};
    }

    .custom-select:focus {
        outline: none;
        border-color: {{ $primaryColor }};
        box-shadow: 0 0 0 2px {{ $primaryColor }}20;
    }

    /* Scroll indépendant pour le tableau desktop */
    .student-table-wrapper {
        scrollbar-width: thin;
        scrollbar-color: {{ $primaryColor }} #e2e8f0;
    }

    .student-table-wrapper::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .student-table-wrapper::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 4px;
    }

    .student-table-wrapper::-webkit-scrollbar-thumb {
        background: {{ $primaryColor }};
        border-radius: 4px;
    }

    .student-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: {{ $secondaryColor }};
    }

    /* En-tête collant */
    .sticky {
        position: sticky;
    }

    /* Mobile optimizations */
    @media (max-width: 640px) {
        button, [wire\:click] {
            min-height: 44px;
            touch-action: manipulation;
        }

        input, select, .custom-select {
            font-size: 16px !important;
        }

        .rounded-xl {
            border-radius: 12px;
        }

        .max-h-[60vh] {
            max-height: 60vh;
        }
    }

    /* Fallback iOS */
    @supports (-webkit-touch-callout: none) {
        .custom-select {
            font-size: 16px;
        }
    }

    .transition {
        transition-duration: 150ms;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>
