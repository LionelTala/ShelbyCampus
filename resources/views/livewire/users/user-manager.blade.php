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

    <!-- Statistiques -->
    <div class="grid grid-cols-2 md:grid-cols-6 gap-3 sm:gap-4 mb-4 sm:mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-4 text-center">
            <p class="text-xl sm:text-2xl font-bold" style="color: {{ $primaryColor }}">{{ $stats['total'] }}</p>
            <p class="text-xs text-slate-500">Total</p>
        </div>
        @if (auth()->user()->isSuperAdmin())
        <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-4 text-center">
            <p class="text-xl sm:text-2xl font-bold text-purple-600">{{ $stats['super_admin'] }}</p>
            <p class="text-xs text-slate-500">Super Admin</p>
        </div>
        @endif
        <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-4 text-center">
            <p class="text-xl sm:text-2xl font-bold text-red-600">{{ $stats['admin_centre'] }}</p>
            <p class="text-xs text-slate-500">Admin Centre</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-4 text-center">
            <p class="text-xl sm:text-2xl font-bold text-indigo-600">{{ $stats['admin'] }}</p>
            <p class="text-xs text-slate-500">Admin</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-4 text-center">
            <p class="text-xl sm:text-2xl font-bold text-green-600">{{ $stats['scolarite'] }}</p>
            <p class="text-xs text-slate-500">Scolarité</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-4 text-center">
            <p class="text-xl sm:text-2xl font-bold text-orange-600">{{ $stats['teacher'] }}</p>
            <p class="text-xs text-slate-500">Enseignants</p>
        </div>
    </div>

    <!-- Formulaire ajout/édition -->
    @if(auth()->user()->canManageUsers())
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-4 sm:mb-6">
        <div class="p-4 sm:p-6">
            <div class="flex items-center gap-2 sm:gap-3 mb-4 sm:mb-6">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <i class="fas fa-user-plus text-white text-sm sm:text-base"></i>
                </div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                    {{ $isEditMode ? 'Modifier un utilisateur' : 'Ajouter un utilisateur' }}
                </h2>
            </div>

            <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}" class="space-y-3 sm:space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Nom complet</label>
                        <input type="text" wire:model="name"
                               class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="Jean NDOUMOU">
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Email</label>
                        <input type="email" wire:model="email"
                               class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="jean@centre.com">
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                            Mot de passe {{ $isEditMode ? '(laisser vide)' : '' }}
                        </label>
                        <input type="password" wire:model="password"
                               class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="••••••••">
                        @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Rôle</label>
                        <select wire:model="role" class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @if(auth()->user()->isSuperAdmin())
                                <option value="super_admin">Super Admin (ShelbyDev)</option>
                            @endif
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminCentre())
                                <option value="admin_centre">Admin Centre (Propriétaire)</option>
                                <option value="admin">Admin (Secrétaire/Directeur études)</option>
                            @endif
                            <option value="scolarite">Scolarité</option>
                            <option value="teacher">Enseignant</option>
                        </select>
                        @error('role') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 sm:gap-3 pt-2">
                    @if($isEditMode)
                        <button type="button" wire:click="resetForm" class="px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                            Annuler
                        </button>
                    @endif
                    <button type="submit" class="px-4 sm:px-6 py-1.5 sm:py-2 text-sm text-white rounded-lg hover:shadow-lg transition" style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                        <i class="fas {{ $isEditMode ? 'fa-save' : 'fa-plus' }} mr-1 sm:mr-2"></i>
                        {{ $isEditMode ? 'Modifier' : 'Ajouter' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Filtres -->
    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 mb-4 sm:mb-6">
        <div class="flex-1">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" wire:model.live.debounce.300ms="search"
                       class="w-full pl-9 sm:pl-10 pr-3 sm:pr-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="Rechercher un utilisateur...">
            </div>
        </div>
        <div>
            <select wire:model.live="roleFilter" class="w-full sm:w-40 px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Tous les rôles</option>
                @if (auth()->user()->isSuperAdmin())
                     <option value="super_admin">Super Admin</option>

                @endif
                <option value="admin_centre">Admin Centre</option>
                <option value="admin">Admin</option>
                <option value="scolarite">Scolarité</option>
                <option value="teacher">Enseignant</option>
            </select>
        </div>
    </div>

    <!-- Liste des utilisateurs -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">

        <!-- Version mobile (cartes) -->
        <div class="block sm:hidden divide-y divide-slate-100">
            @forelse($users as $user)
                @if ($user->role != 'super_admin')
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $user->role === 'super_admin' ? 'bg-purple-100 text-purple-700' : '' }}
                            {{ $user->role === 'admin_centre' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-700' : '' }}
                            {{ $user->role === 'scolarite' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $user->role === 'teacher' ? 'bg-orange-100 text-orange-700' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-xs text-slate-400">{{ $user->created_at->format('d/m/Y') }}</span>
                        @if(auth()->user()->canManageUsers())
                        <div class="flex gap-2">
                            <button wire:click="edit({{ $user->id }})" class="p-1" style="color: {{ $primaryColor }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $user->id }})" class="text-red-600 hover:text-red-800 p-1">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            @empty
                <div class="p-8 text-center text-slate-500">
                    <i class="fas fa-users text-4xl mb-2 block opacity-50"></i>
                    <p>Aucun utilisateur trouvé</p>
                </div>
            @endforelse
        </div>

        <!-- Version desktop (tableau) -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Nom</th>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Email</th>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Rôle</th>
                        <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Date</th>
                        @if(auth()->user()->canManageUsers())
                        <th class="text-center py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                       @if ($user->role != 'super_admin')

                         <tr class="border-b border-slate-100 hover:bg-slate-50">
                            <td class="py-2 sm:py-3 px-3 sm:px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <span class="font-medium text-slate-800">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4 text-slate-600 text-sm">{{ $user->email }}</td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    {{ $user->role === 'super_admin' ? 'bg-purple-100 text-purple-700' : '' }}
                                    {{ $user->role === 'admin_centre' ? 'bg-red-100 text-red-700' : '' }}
                                    {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                    {{ $user->role === 'scolarite' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $user->role === 'teacher' ? 'bg-orange-100 text-orange-700' : '' }}">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>
                            </td>
                            <td class="py-2 sm:py-3 px-3 sm:px-4 text-slate-500 text-sm">{{ $user->created_at->format('d/m/Y') }}</td>
                            @if(auth()->user()->canManageUsers())
                                <td class="py-2 sm:py-3 px-3 sm:px-4 text-center whitespace-nowrap">
                                    <button wire:click="edit({{ $user->id }})" class="hover:text-blue-800 mx-0.5 sm:mx-1 p-1" style="color: {{ $primaryColor }}">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <button wire:click="confirmDelete({{ $user->id }})" class="text-red-600 hover:text-red-800 mx-0.5 sm:mx-1 p-1">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </td>
                                @endif
                        </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->canManageUsers() ? 5 : 4 }}" class="py-6 sm:py-8 text-center text-slate-500">
                                <i class="fas fa-users text-3xl sm:text-4xl mb-2 block opacity-50"></i>
                                <p class="text-sm">Aucun utilisateur trouvé</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 sm:p-4 border-t border-slate-200">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Modal confirmation suppression -->
    @if($deleteId)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full">
                <div class="p-4 sm:p-6">
                    <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-sm sm:text-base"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Confirmation</h3>
                    </div>
                    <p class="text-sm sm:text-base text-slate-600 mb-5 sm:mb-6">
                        Supprimer cet utilisateur ? Cette action est irréversible.
                    </p>
                    <div class="flex justify-end gap-2 sm:gap-3">
                        <button wire:click="cancelDelete" class="px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-slate-300 rounded-lg hover:bg-slate-50 transition">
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
