@props(['date', 'title', 'subtitle' => null])

<div class="timeline-item">
    <div class="timeline-date">
        {{ $date }}
    </div>
    <div class="timeline-content">
        <h3>{{ $title }}</h3>
        
        @if ($subtitle)
            <h4>{{ $subtitle }}</h4>
        @endif

        {{-- Slot akan kosong jika tidak ada <ul>, atau terisi jika ada --}}
        {{ $slot }}
    </div>
</div>