@php
    $user = auth()->user();
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- En-tête -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Bonjour, {{ $user->name }} 👋</h1>
        <p class="text-slate-500 mt-1 text-sm">
            @if($user->isSuperAdmin())
                Bienvenue sur votre espace Super Admin. Vous avez le contrôle total du centre.
            @elseif($user->isAdminCentre())
                Bienvenue sur votre espace d'administration central.
            @elseif($user->isTeacher())
                Bienvenue sur votre espace enseignant.
            @else
                Bienvenue sur votre espace d'administration.
            @endif
        </p>
    </div>

    <!-- Cartes statistiques - Version avec couleurs fixes -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Carte 1 - Bleu -->
        <div class="bg-blue-600 text-white rounded-xl shadow-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-blue-100 text-sm font-medium">Étudiants</div>
                    <div class="text-3xl font-bold mt-1">{{ number_format($totalStudents) }}</div>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-users text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Carte 2 - Vert -->
        <div class="bg-green-600 text-white rounded-xl shadow-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-green-100 text-sm font-medium">Enseignants</div>
                    <div class="text-3xl font-bold mt-1">{{ number_format($totalTeachers) }}</div>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-chalkboard-user text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Carte 3 - Violet -->
        <div class="bg-purple-600 text-white rounded-xl shadow-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-purple-100 text-sm font-medium">Formations</div>
                    <div class="text-3xl font-bold mt-1">{{ number_format($totalPrograms) }}</div>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-book-open text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Carte 4 - Orange -->
        <div class="bg-orange-600 text-white rounded-xl shadow-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-orange-100 text-sm font-medium">En attente sync</div>
                    <div class="text-3xl font-bold mt-1">{{ number_format($pendingSync) }}</div>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-cloud-upload-alt text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertes -->
    @if($user->isSuperAdmin() && $licenceExpired)
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                    <div>
                        <span class="font-bold text-red-700">Licence expirée !</span>
                        <span class="text-red-600 ml-2 text-sm">Veuillez renouveler votre abonnement.</span>
                    </div>
                </div>
                <a href="{{ route('settings.licence') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold text-center hover:bg-red-700 transition">
                    Renouveler
                </a>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Dernières inscriptions -->
        @if($user->isSuperAdmin() || $user->isAdminCentre())
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-200 bg-slate-50">
                <div class="flex items-center gap-2">
                    <i class="fas fa-user-plus text-blue-500"></i>
                    <h3 class="font-semibold text-slate-800">Dernières inscriptions</h3>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="text-left p-3 text-sm font-semibold text-slate-600">Nom</th>
                            <th class="text-left p-3 text-sm font-semibold text-slate-600">Formation</th>
                            <th class="text-left p-3 text-sm font-semibold text-slate-600">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentRegistrations as $reg)
                        <tr class="border-t border-slate-100 hover:bg-slate-50">
                            <td class="p-3 text-sm">{{ $reg->student?->first_name }} {{ $reg->student?->last_name }}</td>
                            <td class="p-3 text-sm">{{ $reg->program?->name ?? 'N/A' }}</td>
                            <td class="p-3 text-sm">{{ $reg->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center p-6 text-slate-500">Aucune inscription récente</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Cours du jour (Enseignant) -->
        @if($user->isTeacher())
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-200 bg-slate-50">
                <div class="flex items-center gap-2">
                    <i class="fas fa-calendar-day text-green-500"></i>
                    <h3 class="font-semibold text-slate-800">Cours du jour</h3>
                </div>
            </div>
            <div class="overflow-x-auto">
                @if(count($todayCourses) > 0)
                    <table class="w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="text-left p-3 text-sm font-semibold text-slate-600">Heure</th>
                                <th class="text-left p-3 text-sm font-semibold text-slate-600">Matière</th>
                                <th class="text-left p-3 text-sm font-semibold text-slate-600">Formation</th>
                                <th class="text-left p-3 text-sm font-semibold text-slate-600">Salle</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($todayCourses as $course)
                            <tr class="border-t border-slate-100 hover:bg-slate-50">
                                <td class="p-3 text-sm">{{ \Carbon\Carbon::parse($course['start'])->format('H:i') }} - {{ \Carbon\Carbon::parse($course['end'])->format('H:i') }}</td>
                                <td class="p-3 text-sm">{{ $course['course_name'] }}</td>
                                <td class="p-3 text-sm">{{ $course['level_name'] }}</td>
                                <td class="p-3 text-sm">{{ $course['room'] }}</td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- <div class="p-4 border-t border-slate-200 bg-slate-50">
                        <a href="{{ route('schedules.index') }}" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 font-medium">
                            Voir l'emploi du temps <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div> --}}
                @else
                    <div class="p-6 text-center text-slate-500">
                        <i class="fas fa-calendar-day text-3xl mb-2 block opacity-50"></i>
                        <p>Aucun cours prévu pour aujourd'hui</p>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Finance (Admin) -->
        @if($user->isSuperAdmin() || $user->isAdminCentre())
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-200 bg-slate-50">
                <div class="flex items-center gap-2">
                    <i class="fas fa-chart-line text-blue-500"></i>
                    <h3 class="font-semibold text-slate-800">Aperçu financier</h3>
                </div>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-3 rounded-lg bg-blue-50">
                        <div class="text-2xl font-bold text-blue-600">{{ number_format($totalPaymentsToday) }} FCFA</div>
                        <div class="text-xs text-slate-500 mt-1">Paiements aujourd'hui</div>
                    </div>
                    <div class="text-center p-3 rounded-lg bg-purple-50">
                        <div class="text-2xl font-bold text-purple-600">{{ number_format($totalIncomeThisMonth) }} FCFA</div>
                        <div class="text-xs text-slate-500 mt-1">Ce mois</div>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <span class="text-sm text-slate-600">Paiements en attente :</span>
                    <span class="font-bold text-orange-600">{{ $pendingPayments }}</span>
                </div>
            </div>
        </div>
        @endif

        <!-- Accès rapide Super Admin -->
        @if($user->isSuperAdmin())
        <div class="bg-white rounded-xl shadow-lg border-2 border-blue-200 overflow-hidden">
            <div class="p-4 border-b border-blue-100 bg-blue-50">
                <div class="flex items-center gap-2">
                    <i class="fas fa-cog text-purple-600"></i>
                    <h3 class="font-semibold text-slate-800">Accès rapide Super Admin</h3>
                </div>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('settings.centre') }}" class="text-center px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-blue-50 hover:border-blue-400 transition">
                        <i class="fas fa-building mr-2 text-blue-500"></i>Infos du centre
                    </a>
                    <a href="{{ route('settings.licence') }}" class="text-center px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-blue-50 hover:border-blue-400 transition">
                        <i class="fas fa-key mr-2 text-purple-500"></i>Licence
                    </a>
                    <a href="{{ route('users.index') }}" class="text-center px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-blue-50 hover:border-blue-400 transition">
                        <i class="fas fa-users mr-2 text-green-500"></i>Utilisateurs
                    </a>
                    <a href="{{ route('sync.manager') }}" class="text-center px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-blue-50 hover:border-blue-400 transition">
                        <i class="fas fa-sync-alt mr-2 text-orange-500"></i>Synchronisation
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    @media (max-width: 640px) {
        .text-3xl {
            font-size: 1.5rem;
        }
        .p-4 {
            padding: 1rem;
        }
        .gap-3 {
            gap: 0.75rem;
        }
    }
</style>
