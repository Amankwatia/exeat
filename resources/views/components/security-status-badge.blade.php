@if($status)
    <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $colors['background'] }} {{ $colors['text'] }} {{ $colors['ring'] }}">
        {{ $status === 'ontime' ? 'On Time' : ucfirst($status) }}
    </span>
@endif
