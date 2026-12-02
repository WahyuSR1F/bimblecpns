<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.member', ['title' => 'Hasil & Analisis Tryout — ASNVERSE'])] class extends Component {};
?>

<div class="space-y-6">
    @include('livewire.member.partials.results-content')
</div>