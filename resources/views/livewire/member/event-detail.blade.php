<?php

use App\Models\Event;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Detail Event — ASNVERSE'])] class extends Component
{
    public Event $event;

    public function mount(Event $event): void
    {
        $this->event = $event;
    }
};
?>

@include('livewire.member.partials.event-detail-content', [
    'event' => $this->event,
])
