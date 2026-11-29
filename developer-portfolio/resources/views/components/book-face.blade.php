@props(['page', 'side', 'kind' => 'paper'])
<div class="paper-face leaf-{{ $side }} {{ $kind === 'cover' ? 'hard-face' : '' }}" data-page="{{ $page }}" data-chapter="{{ config('book.pages')[$page]['chapter'] ?? 0 }}" :inert="busy || !visiblePages.includes({{ $page }})" :aria-hidden="busy || !visiblePages.includes({{ $page }})" :class="{ 'face-visible': isMobile && busy ? navigation.turn.to === {{ $page }} : visiblePages.includes({{ $page }}) }">
    <div class="page-topline"><span>THE DEVELOPER’S JOURNAL</span><span>{{ str_pad($page + 1, 2, '0', STR_PAD_LEFT) }} / {{ count(config('book.pages')) }}</span></div>
    <div class="face-scroll" @click="pageClick($event, {{ $page }})" @touchstart.passive="touchStart($event)" @touchend.passive="touchEnd($event)" @touchcancel.passive="startTouch = null">
        {{ $slot }}
    </div>
    <div class="page-bottomline"><span>{{ config('portfolio.initials') }} · PERSONAL PORTFOLIO</span><button type="button" class="page-reading-toggle" data-read-larger="{{ $page }}" hidden @click.stop="readPage({{ $page }}, $event.currentTarget)">Read larger</button><span>{{ str_pad($page + 1, 2, '0', STR_PAD_LEFT) }}</span></div>
</div>
