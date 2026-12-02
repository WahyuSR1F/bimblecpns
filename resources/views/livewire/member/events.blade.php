<?php

use App\Models\Event;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Event & Challenge Aktif — ASNVERSE'])] class extends Component
{
    /**
     * Event & challenge yang sedang aktif (status live) dari admin.
     *
     * @return Collection<int, Event>
     */
    public function events(): Collection
    {
        return Event::query()
            ->live()
            ->orderBy('starts_at')
            ->get();
    }
};
?>

<div class="space-y-6">
    @include('livewire.member.partials.events-content', [
        'events' => $this->events(),
    ])
</div>
