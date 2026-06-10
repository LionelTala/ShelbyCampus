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
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Paiements</h1>
            <p class="text-sm sm:text-base text-slate-500">Gérez les paiements de scolarité</p>
        </div>
        <button wire:click="openPaymentModal"
                class="w-full sm:w-auto px-4 py-2 text-white rounded-lg shadow-md hover:shadow-lg transition text-sm sm:text-base"
                style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
            <i class="fas fa-plus mr-2"></i>Nouveau paiement
        </button>
    </div>

    <!-- Recherche -->
    <div class="mb-4 sm:mb-6">
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="text" wire:model.live.debounce.300ms="search"
                   class="w-full pl-9 sm:pl-10 pr-4 py-2 text-sm sm:text-base border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                   placeholder="Rechercher (nom, matricule, n° reçu)...">
        </div>
    </div>

    <!-- Liste des paiements - Version responsive -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">

        <!-- Version mobile : cartes -->
        <div class="block sm:hidden divide-y divide-slate-100">
            @forelse($payments as $payment)
                <div class="p-4 hover:bg-slate-50 transition">
                    <div class="flex justify-between items-start mb-2">
                        <span class="font-mono text-sm font-bold" style="color: {{ $primaryColor }}">{{ $payment->payment_number }}</span>
                        <span class="text-xs text-slate-400 bg-slate-100 px-2 py-1 rounded">{{ $payment->payment_date->format('d/m/Y') }}</span>
                    </div>
                    <p class="font-medium text-slate-800">{{ $payment->student->first_name }} {{ $payment->student->last_name }}</p>
                    <p class="text-xs text-slate-400 mb-2">{{ $payment->student->matricule }}</p>
                    <div class="flex justify-between items-center mt-2 pt-2 border-t border-slate-100">
                        <span class="font-bold" style="color: {{ $primaryColor }}">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</span>
                        <div class="flex gap-3">
                            <button wire:click="downloadReceipt({{ $payment->id }})" class="hover:opacity-75 transition p-1" style="color: {{ $primaryColor }}">
                                <i class="fas fa-file-pdf text-base"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $payment->id }})" class="text-red-600 hover:text-red-800 transition p-1">
                                <i class="fas fa-trash-alt text-base"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500">
                    <i class="fas fa-credit-card text-3xl mb-2 block opacity-50"></i>
                    <p>Aucun paiement trouvé</p>
                </div>
            @endforelse
        </div>

        <!-- Version desktop : tableau -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">N° Reçu</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Étudiant</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Date</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Montant</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="py-3 px-4">
                                <span class="font-mono text-sm font-bold" style="color: {{ $primaryColor }}">{{ $payment->payment_number }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div>
                                    <span class="font-medium text-slate-800">{{ $payment->student->first_name }} {{ $payment->student->last_name }}</span>
                                    <p class="text-xs text-slate-400">{{ $payment->student->matricule }}</p>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $payment->payment_date->format('d/m/Y') }}</td>
                            <td class="py-3 px-4 text-right font-bold" style="color: {{ $primaryColor }}">
                                {{ number_format($payment->amount, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <button wire:click="downloadReceipt({{ $payment->id }})" class="hover:opacity-75 transition mx-1 p-1" style="color: {{ $primaryColor }}" title="Télécharger le reçu">
                                    <i class="fas fa-file-pdf"></i>
                                </button>
                                <button wire:click="confirmDelete({{ $payment->id }})" class="text-red-600 hover:text-red-800 transition mx-1 p-1" title="Supprimer">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">
                                <i class="fas fa-credit-card text-4xl mb-2 block opacity-50"></i>
                                <p>Aucun paiement trouvé</p>
                            </td>
                        </table>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-3 sm:p-4 border-t border-slate-200 bg-slate-50">
            {{ $payments->links() }}
        </div>
    </div>

    <!-- MODAL PAIEMENT -->
    @if($showPaymentModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="closePaymentModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Nouveau paiement</h3>
                        <button wire:click="closePaymentModal" class="text-slate-400 hover:text-slate-600 transition p-1">
                            <i class="fas fa-times text-lg sm:text-xl"></i>
                        </button>
                    </div>

                    <form wire:submit.prevent="store" class="space-y-4 sm:space-y-5">
                        <!-- Recherche étudiant -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Rechercher un étudiant *</label>
                            <div class="relative">
                                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                <input type="text"
                                       wire:model.live="studentSearch"
                                       class="w-full pl-9 pr-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="Nom, prénom ou matricule...">
                            </div>

                            <!-- Résultats -->
                            @if($showResults)
                                <div class="absolute left-0 right-0 z-10 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-52 overflow-y-auto">
                                    @if(count($searchResults) > 0)
                                        @foreach($searchResults as $result)
                                            <div wire:click="selectStudent({{ $result['id'] }})"
                                                 class="p-3 hover:bg-slate-50 cursor-pointer border-b last:border-b-0 transition">
                                                <div class="font-medium text-sm text-slate-800">{{ $result['name'] }}</div>
                                                <div class="text-xs text-slate-500">{{ $result['matricule'] }}</div>
                                                <div class="text-xs text-slate-400 mt-1">{{ $result['program'] }} - {{ $result['level'] }}</div>
                                                @if(!$result['has_registration'])
                                                    <div class="text-xs text-orange-500 mt-1">⚠️ Non inscrit cette année</div>
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="p-3 text-center text-slate-500 text-sm">Aucun étudiant trouvé</div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Infos étudiant sélectionné -->
                        @if($selectedStudentId)
                            <div class="rounded-xl p-4" style="background: linear-gradient(135deg, {{ $primaryColor }}10, {{ $secondaryColor }}10); border: 1px solid {{ $primaryColor }}30;">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <p class="font-bold text-slate-800 text-base">{{ $studentName }}</p>
                                        <p class="text-xs text-slate-500 mt-1">Matricule: {{ $studentMatricule }}</p>
                                        <p class="text-xs text-slate-500">{{ $studentProgram }} - {{ $studentLevel }}</p>
                                    </div>
                                    <button type="button" wire:click="resetForm" class="text-red-500 hover:text-red-700 transition p-1">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div class="mt-3 pt-2 border-t" style="border-color: {{ $primaryColor }}30;">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-slate-600">Déjà payé:</span>
                                        <span class="font-semibold text-slate-800">{{ number_format($totalPaid, 0, ',', ' ') }} FCFA</span>
                                    </div>
                                    <div class="flex justify-between text-sm mt-2">
                                        <span class="text-slate-600">Reste à payer:</span>
                                        <span class="font-bold {{ $remainingAmount > 0 ? 'text-orange-600' : 'text-green-600' }}">
                                            {{ number_format($remainingAmount, 0, ',', ' ') }} FCFA
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Montant -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Montant (FCFA) *</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">FCFA</span>
                                <input type="number" wire:model="amount"
                                       class="w-full pl-[4.5rem] pr-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="0" required>
                            </div>
                            @error('amount') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Boutons -->
                        <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-slate-200">
                            <button type="button" wire:click="closePaymentModal"
                                    class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                                Annuler
                            </button>
                            <button type="submit"
                                    class="w-full sm:w-auto px-6 py-2 text-white rounded-lg hover:opacity-90 transition text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})"
                                    @if(!$selectedStudentId) disabled @endif>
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
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full mx-4">
                <div class="p-4 sm:p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Confirmation</h3>
                    </div>
                    <p class="text-sm sm:text-base text-slate-600 mb-6">Supprimer ce paiement ? Cette action est irréversible.</p>
                    <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3">
                        <button wire:click="closeDeleteModal"
                                class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                            Annuler
                        </button>
                        <button wire:click="delete"
                                class="w-full sm:w-auto px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                            <i class="fas fa-trash-alt mr-2"></i>Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Styles supplémentaires pour mobile -->
<style>
    /* Améliorations tactiles pour mobile */
    @media (max-width: 640px) {
        button,
        [wire\:click] {
            min-height: 44px;
            touch-action: manipulation;
        }

        input,
        select {
            font-size: 16px !important; /* Empêche le zoom sur iOS */
        }

        .rounded-xl {
            border-radius: 12px;
        }
    }

    /* Animation de transition */
    .transition {
        transition-duration: 150ms;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Scrollbar personnalisée pour les résultats de recherche */
    .overflow-y-auto {
        scrollbar-width: thin;
    }

    .overflow-y-auto::-webkit-scrollbar {
        width: 6px;
    }

    .overflow-y-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
</style>
