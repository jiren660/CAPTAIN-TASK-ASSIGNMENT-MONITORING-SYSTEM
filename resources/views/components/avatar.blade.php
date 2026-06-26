@props(['user', 'size' => 'w-8 h-8', 'textSize' => 'text-xs'])

@if($user && $user->profile_picture)
    <img src="{{ Storage::url($user->profile_picture) }}" class="{{ $size }} rounded-full object-cover shrink-0 border border-slate-100" alt="{{ $user->first_name }}">
@else
    @php
        $first = $user ? substr(trim($user->first_name), 0, 1) : '?';
        $last = $user && $user->last_name ? substr(trim($user->last_name), 0, 1) : '';
        $initials = strtoupper($first . $last);
    @endphp
    <div class="{{ $size }} rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold {{ $textSize }} shrink-0 border border-indigo-200" title="{{ $user ? $user->first_name . ' ' . $user->last_name : 'Unknown' }}">
        {{ $initials }}
    </div>
@endif
