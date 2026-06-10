<div>
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200">
            <div class="flex justify-between items-center flex-wrap gap-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">
                        <i class="fas fa-bell mr-2"></i>
                        Centre de notifications
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">Toutes les activités du centre</p>
                </div>
                @if($unreadCount > 0)
                    <button wire:click="markAllAsRead" class="btn btn-sm btn-outline">
                        <i class="fas fa-check-double mr-2"></i>
                        Tout marquer comme lu
                    </button>
                @endif
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($notifications as $notif)
                @php
                    $isOpen = session('notification_open_' . $notif->id, false);
                @endphp
                <div class="p-4 {{ $notif->is_read ? 'hover:bg-slate-50' : 'bg-blue-50' }} transition">
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 mt-2 rounded-full flex-shrink-0
                            {{ $notif->badge_color === 'success' ? 'bg-green-500' : '' }}
                            {{ $notif->badge_color === 'warning' ? 'bg-yellow-500' : '' }}
                            {{ $notif->badge_color === 'error' ? 'bg-red-500' : '' }}
                            {{ !in_array($notif->badge_color, ['success','warning','error']) ? 'bg-blue-500' : '' }}">
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <span class="font-semibold text-slate-800">{{ $notif->title }}</span>
                                <span class="text-xs text-slate-400">{{ $notif->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <p class="text-sm text-slate-600 mt-1">{{ $notif->message }}</p>

                            <!-- Détails déroulants pour les modifications de notes -->
                            @if($notif->type === 'grade' && $notif->action === 'update' && isset($notif->data['changes']) && count($notif->data['changes']) > 0)
                                <details class="mt-3">
                                    <summary class="text-xs text-blue-600 cursor-pointer hover:text-blue-700">
                                        <i class="fas fa-chart-line mr-1"></i>Voir le détail des modifications
                                    </summary>
                                    <div class="mt-2 p-3 bg-slate-50 rounded-lg">
                                        <p class="text-xs font-semibold text-slate-700 mb-2">Modifications effectuées :</p>
                                        <ul class="space-y-1 mb-3">
                                            @foreach($notif->data['changes'] as $change)
                                                <li class="text-xs text-slate-600 flex items-center gap-2">
                                                    <i class="fas fa-arrow-right text-blue-400 text-[10px]"></i>
                                                    {{ $change }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-200">
                                            <div>
                                                <p class="text-[10px] font-semibold text-slate-500 uppercase">Anciennes notes</p>
                                                @if(isset($notif->data['old_grades']['cc_note']))
                                                    <p class="text-xs">CC: <span class="font-mono">{{ $notif->data['old_grades']['cc_note'] ?? '-' }}</span></p>
                                                @endif
                                                @if(isset($notif->data['old_grades']['exam_note']))
                                                    <p class="text-xs">Examen: <span class="font-mono">{{ $notif->data['old_grades']['exam_note'] ?? '-' }}</span></p>
                                                @endif
                                                <p class="text-xs">Finale: <span class="font-mono">{{ $notif->data['old_grades']['final_note'] ?? '-' }}</span></p>
                                            </div>
                                            <div>
                                                <p class="text-[10px] font-semibold text-slate-500 uppercase">Nouvelles notes</p>
                                                @if(isset($notif->data['new_grades']['cc_note']))
                                                    <p class="text-xs">CC: <span class="font-mono">{{ $notif->data['new_grades']['cc_note'] ?? '-' }}</span></p>
                                                @endif
                                                @if(isset($notif->data['new_grades']['exam_note']))
                                                    <p class="text-xs">Examen: <span class="font-mono">{{ $notif->data['new_grades']['exam_note'] ?? '-' }}</span></p>
                                                @endif
                                                <p class="text-xs">Finale: <span class="font-mono">{{ $notif->data['new_grades']['final_note'] ?? '-' }}</span></p>
                                            </div>
                                        </div>
                                    </div>
                                </details>
                            @endif

                            <!-- Pour les autres types de notifications avec data -->
                            @if($notif->data && !isset($notif->data['changes']))
                                <details class="mt-2">
                                    <summary class="text-xs text-slate-400 cursor-pointer hover:text-slate-600">
                                        <i class="fas fa-info-circle mr-1"></i>Détails
                                    </summary>
                                    <pre class="text-xs text-slate-500 mt-2 p-2 bg-slate-50 rounded overflow-x-auto">{{ json_encode($notif->data, JSON_PRETTY_PRINT) }}</pre>
                                </details>
                            @endif
                        </div>
                        @if(!$notif->is_read)
                            <button wire:click="markAsRead({{ $notif->id }})" class="btn btn-xs btn-ghost text-blue-600">
                                <i class="fas fa-check mr-1"></i> Marquer lu
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-400">
                    <i class="fas fa-bell-slash text-4xl mb-3"></i>
                    <p>Aucune notification</p>
                </div>
            @endforelse
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
