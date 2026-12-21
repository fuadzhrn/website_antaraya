<x-sections.long-text :data="$data" :draft-note="($previewMode ?? false) ? ($data['draft_note'] ?? null) : null">
    @if ($data['contacts'])
        <ul>
            @foreach ($data['contacts'] as $label => $value)
                <li>{{ $label }}: {{ $value }}</li>
            @endforeach
        </ul>
    @endif
</x-sections.long-text>
