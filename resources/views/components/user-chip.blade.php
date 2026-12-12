@props(['user', 'label' => null, 'phone' => false, 'size' => 24])

{{-- Foto + nama pengguna yang bisa diklik untuk melihat profilnya --}}
@if($user)
    <a href="{{ route('pengguna.show', $user->id) }}" title="Lihat profil {{ $user->name }}"
       style="display:inline-flex;align-items:center;gap:.4rem;max-width:100%;" class="group">
        <x-avatar :user="$user" :size="$size" />
        <span style="min-width:0;">
            @if($label)<span class="text-slate-500">{{ $label }}:</span>@endif
            <strong class="text-slate-800 group-hover:text-emerald-700 group-hover:underline">{{ $user->name }}</strong>
            @if($phone && $user->phone)<span class="text-slate-500">({{ $user->phone }})</span>@endif
        </span>
    </a>
@endif
