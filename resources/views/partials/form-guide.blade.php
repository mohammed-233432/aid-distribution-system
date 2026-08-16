<aside class="form-guide">
    <span class="form-guide__badge">{{ $badge ?? 'إرشادات سريعة' }}</span>
    <h2>{{ $title }}</h2>
    <p>{{ $text }}</p>
    <ul>
        @foreach ($items as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
</aside>
