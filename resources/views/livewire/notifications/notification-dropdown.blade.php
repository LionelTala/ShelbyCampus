<div class="relative inline-block" x-data="{ open: false, detailsOpen: {} }">
    <!-- Icône cloche avec badge -->
    <button @click="open = !open" class="relative p-2 rounded-full hover:bg-gray-100 transition">
        <i class="fas fa-bell text-gray-600 text-xl"></i>
        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 flex items-center justify-center w-4 h-4 bg-red-500 text-white text-[8px] font-bold rounded-full">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown -->
    <div x-show="open" @click.away="open = false" x-transition
         class="dropdown-menu bg-white rounded-xl shadow-2xl border border-slate-200 z-50">

        <div class="p-3 border-b flex justify-between items-center">
            <h3 class="font-semibold text-slate-800 text-sm sm:text-base">Notifications</h3>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-xs text-blue-600 hover:text-blue-700">
                    Tout marquer lu
                </button>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">
            @forelse($notifications as $notif)
                <div class="p-3 border-b hover:bg-gray-50 transition {{ $notif->is_read ? '' : 'bg-blue-50' }}">
                    <div class="flex items-start gap-2">
                        <div class="w-2 h-2 mt-2 rounded-full flex-shrink-0
                            {{ $notif->badge_color === 'success' ? 'bg-green-500' : '' }}
                            {{ $notif->badge_color === 'warning' ? 'bg-yellow-500' : '' }}
                            {{ $notif->badge_color === 'error' ? 'bg-red-500' : '' }}
                            {{ !in_array($notif->badge_color, ['success','warning','error']) ? 'bg-blue-500' : '' }}">
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-start gap-2">
                                <p class="text-xs sm:text-sm font-semibold text-slate-800 truncate">{{ $notif->title }}</p>
                                <span class="text-xs text-slate-400 flex-shrink-0">{{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $notif->message }}</p>

                            <!-- Détails pour modifications de notes -->
                            @if($notif->type === 'grade' && $notif->action === 'update' && isset($notif->data['changes']) && count($notif->data['changes']) > 0)
                                <div class="mt-2">
                                    <button @click="detailsOpen[{{ $notif->id }}] = !detailsOpen[{{ $notif->id }}]"
                                            class="text-xs text-blue-500 hover:text-blue-700 flex items-center gap-1">
                                        <i class="fas fa-chevron-down text-xs transition-transform" :class="{'rotate-180': detailsOpen[{{ $notif->id }}]}"></i>
                                        Voir les détails
                                    </button>

                                    <div x-show="detailsOpen[{{ $notif->id }}]" x-cloak class="mt-2 p-2 bg-gray-50 rounded-lg">
                                        <p class="text-xs font-semibold text-gray-700 mb-1">Modifications :</p>
                                        <ul class="space-y-1 mb-2">
                                            @foreach($notif->data['changes'] as $change)
                                                <li class="text-xs text-gray-600 break-words">• {{ $change }}</li>
                                            @endforeach
                                        </ul>
                                        <div class="grid grid-cols-2 gap-2 pt-1 border-t border-gray-200 text-[10px]">
                                            <div>
                                                <span class="font-semibold">Avant:</span>
                                                <div class="mt-1">
                                                    @if(isset($notif->data['old_grades']['cc_note']))
                                                        <div>CC: {{ $notif->data['old_grades']['cc_note'] ?? '-' }}</div>
                                                    @endif
                                                    <div>Ex: {{ $notif->data['old_grades']['exam_note'] ?? '-' }}</div>
                                                    <div>Fin: {{ $notif->data['old_grades']['final_note'] ?? '-' }}</div>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="font-semibold">Après:</span>
                                                <div class="mt-1">
                                                    @if(isset($notif->data['new_grades']['cc_note']))
                                                        <div>CC: {{ $notif->data['new_grades']['cc_note'] ?? '-' }}</div>
                                                    @endif
                                                    <div>Ex: {{ $notif->data['new_grades']['exam_note'] ?? '-' }}</div>
                                                    <div>Fin: {{ $notif->data['new_grades']['final_note'] ?? '-' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if(!$notif->is_read)
                            <button wire:click="markAsRead({{ $notif->id }})" class="text-xs text-gray-400 hover:text-gray-600 flex-shrink-0">
                                <i class="fas fa-check"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-slate-400">
                    <i class="fas fa-bell-slash text-3xl mb-2 block"></i>
                    <p class="text-sm">Aucune notification</p>
                </div>
            @endforelse
        </div>

        @if($notifications->count() > 0)
            <div class="p-2 border-t text-center">
                <a href="{{ route('notifications.index') }}" class="text-xs text-blue-600 hover:text-blue-700">
                    Voir toutes les notifications
                </a>
            </div>
        @endif
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .rotate-180 { transform: rotate(180deg); }
    .fa-chevron-down { transition: transform 0.2s ease; }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Mobile */
    @media (max-width: 640px) {
        .dropdown-menu {
            position: fixed !important;
            top: 56px;
            left: 50% !important;
            right: auto !important;
            transform: translateX(-50%) !important;
            width: calc(100% - 2rem) !important;
            max-width: 400px !important;
        }
    }

    /* Desktop */
    @media (min-width: 641px) {
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            left: auto;
            width: 24rem;
            margin-top: 0.5rem;
        }
    }
</style>
