<?php

namespace App\Livewire\Notifications;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Notification;

class NotificationCenter extends Component
{
    use WithPagination;

    public $viewMode = 'dropdown';
    public $unreadCount = 0;

    protected $listeners = ['refreshNotifications' => 'loadUnreadCount'];

    public function mount($mode = 'dropdown')
    {
        $this->viewMode = $mode;
        $this->loadUnreadCount();
    }

    public function loadUnreadCount()
    {
        $this->unreadCount = Notification::where('is_read', false)->count();
    }

    public function markAsRead($id)
    {
        $notification = Notification::find($id);
        if ($notification) {
            $notification->markAsRead();
        }
        $this->loadUnreadCount();
        $this->dispatch('refreshNotifications');
    }

    public function markAllAsRead()
    {
        Notification::where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        $this->loadUnreadCount();
        $this->dispatch('refreshNotifications');
    }

    public function render()
    {
        if ($this->viewMode === 'dropdown') {
            $notifications = Notification::orderBy('id', 'desc')
                ->limit(10)
                ->get();

            return view('livewire.notifications.notification-dropdown', [
                'notifications' => $notifications,
            ]);
        }

        // Mode plein écran
        $notifications = Notification::orderBy('id', 'desc')->paginate(15);

        return view('livewire.notifications.notification-full', [
            'notifications' => $notifications,
        ]);
    }
}
