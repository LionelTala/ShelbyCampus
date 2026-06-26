@php
    $user = auth()->user();
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div class="flex flex-col bg-white h-full w-full">
    <div class="flex items-center justify-between px-4 py-4 border-b border-slate-100 flex-shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-md"
                 style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                <i class="fas fa-graduation-cap text-white text-lg"></i>
            </div>
            <div>
                <span class="text-lg font-bold"
                      style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }});
                             -webkit-background-clip: text; background-clip: text; color: transparent;">
                    ShelbyCampus
                </span>
                <p class="text-xs text-slate-400 capitalize">{{ $user->role }}</p>
            </div>
        </div>

        <button id="sidebarCloseBtn"
                type="button"
                aria-label="Fermer le menu"
                class="lg:hidden flex items-center justify-center
                       w-9 h-9 rounded-lg border border-slate-200
                       bg-slate-50 hover:bg-slate-100
                       text-slate-500 hover:text-slate-700
                       transition cursor-pointer">
            <i class="fas fa-times text-sm mx-auto" style="pointer-events: none"></i>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto py-4 px-3">
        <ul class="space-y-1">
            <!-- Tableau de bord -->
            <li>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-blue-50' : 'hover:bg-gray-100' }}"
                   style="{{ request()->routeIs('dashboard') ? 'color: ' . $primaryColor . ';' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 text-center"></i>
                    <span class="text-sm font-medium">Tableau de bord</span>
                </a>
            </li>

            @if ($user->canManagerScolarite())


                <!-- Gestion académique -->
                <div class="pt-4 pb-1">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Gestion académique</p>
                </div>

                <li>
                    <a href="{{ route('registrations.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('registrations.*') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('registrations.*') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-user-plus w-5 text-center"></i>
                        <span class="text-sm font-medium">Inscriptions</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('students.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('students.*') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('students.*') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-user-graduate w-5 text-center"></i>
                        <span class="text-sm font-medium">Étudiants</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('payments.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('payments.*') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('payments.*') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-money-bill-wave w-5 text-center"></i>
                        <span class="text-sm font-medium">Paiements</span>
                    </a>
                </li>
            @endif
            @if($user->canManageFormations())

                <!-- Programmes et cours -->
                <div class="pt-4 pb-1">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Programmes & cours</p>
                </div>

                <li>
                    <a href="{{ route('programs.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('programs.*') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('programs.*') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-book-open w-5 text-center"></i>
                        <span class="text-sm font-medium">Formations</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('levels.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('levels.*') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('levels.*') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-layer-group w-5 text-center"></i>
                        <span class="text-sm font-medium">Niveaux</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('courses.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('courses.index') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('courses.index') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-book w-5 text-center"></i>
                        <span class="text-sm font-medium">Matières</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('courses.assignment') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('courses.assignment') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('courses.assignment') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-link w-5 text-center"></i>
                        <span class="text-sm font-medium">Assigner matières</span>
                    </a>
                </li>



                <li>
                    <a href="{{ route('schedules.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('schedules.index') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('schedules.index') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-calendar-week w-5 text-center"></i>
                        <span class="text-sm font-medium">Emplois du temps</span>
                    </a>
                </li>
            @endif




            @if($user->canManageNote())
                <!-- Évaluations et notes -->
                <div class="pt-4 pb-1">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Évaluations & notes</p>
                </div>

                <li>
                    <a href="{{ route('grades.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('grades.index') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('grades.*') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-chart-line w-5 text-center"></i>
                        <span class="text-sm font-medium">Notes</span>
                    </a>
                </li>
            @endif


            @if ($user->canManageFormations())



                <li>
                    <a href="{{ route('grades.transcript') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('grades.transcript') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('grades.transcript') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-scroll w-5 text-center"></i>
                        <span class="text-sm font-medium">Relevés de notes</span>
                    </a>
                </li>

                <!-- Délibération et promotion -->
                <div class="pt-4 pb-1">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Délibération & promotion</p>
                </div>

                <li>
                    <a href="{{ route('deliberation.pv') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('deliberation.*') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('deliberation.*') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-file-alt w-5 text-center"></i>
                        <span class="text-sm font-medium">Procès-verbal</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('promotion.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('promotion.index') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('promotion.index') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-arrow-up w-5 text-center"></i>
                        <span class="text-sm font-medium">Passage de niveau</span>
                    </a>
                </li>
            @endif
            @if ($user->canManageUsers())
                <!-- Paramètres -->
                <div class="pt-4 pb-1">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Paramètres</p>
                </div>



                <li>
                    <a href="{{ route('settings.academic-years') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('settings.academic-years') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('settings.academic-years') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-calendar-alt w-5 text-center"></i>
                        <span class="text-sm font-medium">Années académiques</span>
                    </a>
                </li>
            @endif

            <!-- Compte et notifications -->
            <div class="pt-4 pb-1">
                <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Mon compte</p>
            </div>

            <li>
                <a href="{{ route('profile.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('profile') ? 'bg-blue-50' : '' }}"
                   style="{{ request()->routeIs('profile') ? 'color: ' . $primaryColor . ';' : '' }}">
                    <i class="fas fa-user-circle w-5 text-center"></i>
                    <span class="text-sm font-medium">Mon profil</span>
                </a>
            </li>

             @if($user->isSuperAdmin() || $user->isAdminCentre())

            <li>
                <a href="{{ route('notifications.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('notifications.*') ? 'bg-blue-50' : '' }}"
                   style="{{ request()->routeIs('notifications.*') ? 'color: ' . $primaryColor . ';' : '' }}">
                    <i class="fas fa-bell w-5 text-center"></i>
                    <span class="text-sm font-medium">Notifications</span>
                    @php
                        $unreadCount = App\Models\Notification::where('is_read', false)->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>
            </li>



                <!-- Administration -->
                <div class="pt-4 pb-1">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Administration</p>
                </div>

                <li>
                    <a href="{{ route('users.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('users.*') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('users.*') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-users w-5 text-center"></i>
                        <span class="text-sm font-medium">Utilisateurs</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('settings.centre') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('settings.centre') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('settings.centre') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-building w-5 text-center"></i>
                        <span class="text-sm font-medium">Infos du centre</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('settings.licence') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('settings.licence') ? 'bg-blue-50' : '' }}"
                       style="{{ request()->routeIs('settings.licence') ? 'color: ' . $primaryColor . ';' : '' }}">
                        <i class="fas fa-key w-5 text-center"></i>
                        <span class="text-sm font-medium">Licence</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>

    <!-- Déconnexion - visible sur tous les appareils -->
    <div class="p-3 border-t border-slate-100 flex-shrink-0 bg-white">
        <div class="flex items-center gap-3 px-2 py-2 rounded-lg bg-slate-50">
            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0"
                 style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                <i class="fas fa-user text-white text-xs"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-slate-700 truncate">{{ $user->name }}</p>
                <p class="text-xs text-slate-400 truncate">{{ $user->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                @csrf
                <button type="submit"
                        class="flex items-center gap-2 px-3 py-2 text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200"
                        style="-webkit-tap-highlight-color: transparent">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="text-sm font-medium hidden sm:inline">Déconnexion</span>
                </button>
            </form>
        </div>
    </div>
</div>
