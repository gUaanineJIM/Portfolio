@props(['url' => null, 'label', 'icon' => null, 'compact' => false])
@php($valid = is_string($url) && filter_var($url, FILTER_VALIDATE_URL) && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https']))
@if($valid)
    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" {{ $attributes->class(['external-link', 'compact' => $compact]) }}>
        @if($icon)<x-icon :name="$icon" size="18"/>@endif {{ $label }}<span class="sr-only"> (opens in a new tab)</span>
    </a>
@else
    <span {{ $attributes->class(['link-placeholder', 'compact' => $compact]) }} title="Add this URL in config/portfolio.php">
        @if($icon)<x-icon :name="$icon" size="18"/>@endif {{ $label }} <small>Not added yet</small>
    </span>
@endif
