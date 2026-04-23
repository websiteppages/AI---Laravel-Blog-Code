@extends('layouts.app')

@section('title', 'Articles')

@section('content')

<div class="max-w-[1200px] mx-auto px-8 pt-14 pb-24">

    {{-- Header --}}
    <div class="max-w-2xl mb-12">
        <div class="inline-flex items-center gap-1.5 bg-amber-pale text-amber text-[11px]
                    font-semibold tracking-widest uppercase px-3 py-1.5 rounded-full mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-amber"></span>
            All Articles
        </div>
        <h1 class="font-display text-4xl font-bold tracking-tight text-ink mb-4">
            Explore the Collection
        </h1>
        <p class="text-base text-gray-500 leading-relaxed">
            {{ count($posts) }} articles on design, technology, career, and the craft of building things that matter.
        </p>
    </div>

    {{-- Filter pills --}}
    <div class="flex gap-2 flex-wrap mb-10" data-filter-group>
        @foreach(['All','Design','Technology','Career','Product','Code'] as $i => $cat)
        <button data-filter-pill
                class="px-5 py-2 rounded-full text-xs font-semibold border transition-all
                       {{ $i === 0
                            ? 'bg-ink text-cream border-ink active'
                            : 'border-black/12 text-gray-500 hover:border-ink hover:text-ink' }}">
            {{ $cat }}
        </button>
        @endforeach
    </div>

    {{-- Posts grid --}}
    @php
    $gradients = ['post-img-gradient-1','post-img-gradient-2','post-img-gradient-3','post-img-gradient-4','post-img-gradient-5','post-img-gradient-6'];
    $numerals  = ['I','II','III','IV','V','VI'];
    $catClass  = ['Design'=>'cat-design','Technology'=>'cat-tech','Career'=>'cat-career','Product'=>'cat-product','Code'=>'cat-code'];
    $authorInit = ['Sarah Chen'=>'SC','Marcus Kim'=>'MK','Ama Larbi'=>'AL','Raj Verma'=>'RV','Priya Tan'=>'PT','Leo Wu'=>'LW'];
    $readTimes  = ['8 min','6 min','10 min','7 min','9 min','5 min'];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($posts as $i => $post)
        @php
            $grad    = $gradients[$i % count($gradients)];
            $numeral = $numerals[$i % count($numerals)];
            $cls     = $catClass[$post['category']] ?? 'cat-design';
            $init    = $authorInit[$post['author']] ?? strtoupper(substr($post['author'], 0, 2));
            $read    = $readTimes[$i % count($readTimes)];
        @endphp
        <a href="{{ route('posts.show', $post['id']) }}" class="post-card group block">
            <div class="{{ $grad }} aspect-video relative overflow-hidden">
                <div class="absolute inset-0 flex items-center justify-center font-display
                            text-6xl font-bold italic text-white/15 select-none">{{ $numeral }}</div>
            </div>
            <div class="p-5">
                <span class="cat-pill {{ $cls }} mb-3 inline-block">{{ $post['category'] }}</span>
                <h2 class="font-display text-lg font-semibold leading-snug text-ink mb-2">
                    {{ $post['title'] }}
                </h2>
                <p class="text-sm text-gray-500 leading-relaxed mb-4 line-clamp-2">
                    {{ $post['subtitle'] }}
                </p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="avatar" style="width:22px;height:22px;font-size:9px">{{ $init }}</div>
                        <span class="text-xs text-gray-400">{{ $post['author'] }} · {{ $read }}</span>
                    </div>
                    <span class="text-xs font-semibold text-amber flex items-center gap-1
                                 group-hover:gap-2 transition-all">
                        Read
                        <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    {{-- Load more --}}
    <div class="text-center mt-14">
        <button class="btn-outline px-10 py-3 text-sm">Load more articles</button>
    </div>
</div>

@endsection
