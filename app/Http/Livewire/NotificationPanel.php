<?php

namespace App\Http\Livewire;

use Livewire\Component;
// use Livewire\WithPagination;

class NotificationPanel extends Component
{
    // use WithPagination;

    public $user;
    public $notifications = [];
    public $perPage = 5;
    public $page = 0;


    public function mount()
    {
        $this->user = auth()->user();
        $this->notifications = $this->user->notifications()->limit($this->perPage)->get()->toArray() ?? [];
    }

    public function loadMoreData()
    {
        $this->page += 1;
        $offset = $this->page * $this->perPage;
        $new_notifs = $this->user->notifications()->limit($this->perPage)->offset($offset)->get()->toArray() ?? [];
        array_push($this->notifications, ...$new_notifs);
    }

    public function render()
    {
        return view('livewire.notification-panel');
    }
}
