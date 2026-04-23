@extends('layouts.admin')

@section('title', 'Edit Post')
@section('page-title', 'Edit Post')

@php $backUrl = route('admin.posts.index'); @endphp

@section('page-badge')
<span class="status-pill {{ match($post->status->value) {
    'published' => 'status-published',
    'draft'     => 'status-draft',
    'scheduled' => 'status-scheduled',
    default     => 'status-draft',
} }} text-[10px]">
    {{ ucfirst($post->status->value) }}
</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('posts.show', $post->slug) }}"
       target="_blank"
       class="btn-outline text-xs py-2 px-4 flex items-center gap-1.5">
        <svg width="12" height="12" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
        View Live
    </a>
    <button form="edit-form" type="submit"
            class="btn-primary text-xs py-2 px-4">
        Save Changes
    </button>
@endsection

@section('content')

{{-- Revision info --}}
<div class="flex items-center justify-between bg-amber-pale border
             border-amber/25 rounded-xl px-4 py-2.5 mb-5 text-sm">
    <div class="flex items-center gap-2 text-amber">
        <svg width="13" height="13" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"/>
            <polyline points="12 6 12 12 16 14"/>
        </svg>
        Last updated {{ time_ago($post->updated_at) }}
        · Published {{ $post->published_at ? time_ago($post->published_at) : 'Not yet' }}
    </div>
    <div class="flex items-center gap-3 text-xs text-amber/70">
        <span>👁 {{ format_number($post->views_count) }} views</span>
        <span>❤️ {{ format_number($post->likes_count) }} likes</span>
    </div>
</div>

@if($errors->any())
<div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
    <p class="font-semibold mb-1">Please fix these errors:</p>
    <ul class="list-disc list-inside space-y-0.5">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form id="edit-form" method="POST"
      action="{{ route('admin.posts.update', $post) }}"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="grid grid-cols-1 xl:grid-cols-[1fr_280px] gap-5 items-start">

    {{-- ── LEFT: Editor ────────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Title + Subtitle --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <div class="mb-3">
                <label class="form-label">Post Title <span class="text-red-400">*</span></label>
                <input name="title" type="text"
                       value="{{ old('title', $post->title) }}"
                       required
                       oninput="updateSlugPreview(this.value)"
                       class="form-input font-display text-xl font-semibold tracking-tight
                              @error('title') border-red-400 @enderror">
                @error('title')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Slug editor --}}
            <div class="mb-3">
                <label class="form-label">URL Slug</label>
                <div class="flex border border-black/12 rounded-lg overflow-hidden">
                    <span class="bg-[#f7f6f3] px-3 py-2 text-xs text-gray-400
                                  border-r border-black/10 whitespace-nowrap select-none flex-shrink-0">
                        {{ url('/articles/') }}/
                    </span>
                    <input name="slug" type="text"
                           value="{{ old('slug', $post->slug) }}"
                           class="flex-1 px-3 py-2 text-sm border-none outline-none
                                   bg-white text-ink">
                </div>
            </div>

            <div>
                <label class="form-label">Excerpt / Subtitle</label>
                <textarea name="excerpt" rows="2"
                          placeholder="Brief description for listing pages…"
                          class="form-textarea resize-none">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>
        </div>

        {{-- Rich Editor --}}
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <div class="px-4 py-3 border-b border-black/8 flex items-center
                         justify-between">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    Content <span class="text-red-400">*</span>
                </span>
                <span class="text-[11px] text-gray-400">
                    <span id="word-count">0</span> words
                </span>
            </div>

            {{-- Toolbar --}}
            <div class="editor-toolbar">
                <button type="button" class="editor-btn" onclick="fmt('bold')"><strong>B</strong></button>
                <button type="button" class="editor-btn" onclick="fmt('italic')"><em>I</em></button>
                <button type="button" class="editor-btn" onclick="fmt('underline')"><u>U</u></button>
                <button type="button" class="editor-btn" onclick="fmt('strikeThrough')"><s>S</s></button>
                <div class="editor-sep"></div>
                <button type="button" class="editor-btn" onclick="insertHeading(2)">H2</button>
                <button type="button" class="editor-btn" onclick="insertHeading(3)">H3</button>
                <div class="editor-sep"></div>
                <button type="button" class="editor-btn" onclick="fmt('insertUnorderedList')">≡</button>
                <button type="button" class="editor-btn" onclick="fmt('insertOrderedList')">1.</button>
                <div class="editor-sep"></div>
                <button type="button" class="editor-btn" onclick="insertBlockquote()">❝</button>
                <button type="button" class="editor-btn" onclick="insertCode()">&lt;/&gt;</button>
                <button type="button" class="editor-btn" onclick="insertLink()">🔗</button>
                <button type="button" class="editor-btn" onclick="insertHR()">—</button>
                <div class="editor-sep"></div>
                <button type="button" class="editor-btn" onclick="fmt('undo')">↩</button>
                <button type="button" class="editor-btn" onclick="fmt('redo')">↪</button>
            </div>

            {{-- Editor area with existing content --}}
            <div id="editor"
                 contenteditable="true"
                 data-placeholder="Write your article content here…"
                 class="min-h-[400px] p-5 text-[15px] leading-relaxed
                         text-gray-700 focus:outline-none border border-black/12
                         border-t-0 post-content"
                 style="border-radius: 0 0 16px 16px"
                 oninput="updateWordCount()">
                {!! old('content', $post->content) !!}
            </div>

            <input type="hidden" name="content" id="content-input">

            @error('content')
            <p class="text-xs text-red-500 p-3">{{ $message }}</p>
            @enderror
        </div>

        {{-- SEO Card --}}
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <button type="button"
                    onclick="toggleSection('seo-section', this)"
                    class="w-full flex items-center justify-between px-5 py-4 text-left">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-ink">SEO Settings</span>
                    @php
                        $seoScore = $post->excerpt ? 'Good' : 'Improve';
                        $seoColor = $post->excerpt ? 'text-green-600' : 'text-amber';
                    @endphp
                    <span class="text-[11px] font-semibold {{ $seoColor }}">
                        {{ $seoScore }}
                    </span>
                </div>
                <svg id="seo-chevron" width="14" height="14" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                     class="transition-transform">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>

            <div id="seo-section" class="hidden px-5 pb-5 space-y-4">
                <div>
                    <label class="form-label">Meta Title (60 chars max)</label>
                    <input name="meta_title" type="text"
                           value="{{ old('meta_title', $post->meta_title ?? '') }}"
                           maxlength="60"
                           class="form-input text-sm"
                           oninput="updateSeoPreview()">
                </div>
                <div>
                    <label class="form-label">Meta Description (160 chars max)</label>
                    <textarea name="meta_description" rows="3" maxlength="160"
                              class="form-textarea text-sm resize-none"
                              oninput="updateSeoPreview()">{{ old('meta_description', $post->meta_description ?? '') }}</textarea>
                </div>

                {{-- Google preview --}}
                <div class="bg-[#f8f9fa] rounded-xl p-4">
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-2">
                        Google Preview
                    </p>
                    <p class="text-[11px] text-green-700 mb-0.5" id="seo-url-preview">
                        {{ url('/articles/' . $post->slug) }}
                    </p>
                    <p class="text-sm text-blue-700 font-medium leading-snug mb-1"
                       id="seo-title-preview">
                        {{ $post->title }} — Inkwell
                    </p>
                    <p class="text-xs text-gray-500 leading-relaxed" id="seo-desc-preview">
                        {{ $post->excerpt ?? 'Add an excerpt to improve SEO.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── RIGHT: Sidebar ───────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Publish Settings --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-4">Post Settings</h3>

            {{-- Status --}}
            <div class="mb-4">
                <label class="form-label">Status</label>
                <div class="grid grid-cols-2 gap-2" id="status-group">
                    @foreach([
                        ['draft',     '✏️', 'Draft'],
                        ['published', '✅', 'Published'],
                        ['scheduled', '🗓', 'Scheduled'],
                        ['archived',  '📦', 'Archived'],
                    ] as [$val, $icon, $label])
                    <div class="status-opt {{ old('status', $post->status->value) === $val ? 'selected' : '' }}"
                         onclick="selectStatus('{{ $val }}', this)">
                        <div class="text-base mb-0.5">{{ $icon }}</div>
                        <div class="text-[11px] font-bold text-ink">{{ $label }}</div>
                    </div>
                    @endforeach
                </div>
                <input type="hidden" name="status" id="status-input"
                       value="{{ old('status', $post->status->value) }}">
            </div>

            {{-- Published at --}}
            <div id="publish-date-wrap"
                 class="{{ old('status', $post->status->value) === 'scheduled' ? '' : 'hidden' }}">
                <label class="form-label">Scheduled Date & Time</label>
                <input name="published_at" type="datetime-local"
                       value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                       class="form-input text-sm mb-3">
            </div>

            {{-- is_featured --}}
            <label class="flex items-center gap-3 cursor-pointer p-3 rounded-xl
                            hover:bg-cream-mid transition-colors border border-black/8">
                <input type="checkbox" name="is_featured" value="1"
                       {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}
                       class="w-4 h-4 rounded accent-amber">
                <div>
                    <p class="text-sm font-semibold text-ink">⭑ Featured post</p>
                    <p class="text-[11px] text-gray-400">Homepage hero section</p>
                </div>
            </label>

            <button type="submit" form="edit-form"
                    class="btn-primary w-full justify-center py-2.5 text-sm mt-4">
                Save Changes
            </button>
        </div>

        {{-- Cover Image --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-3">Cover Image</h3>

            {{-- Current cover --}}
            @if($post->cover_image)
            <div class="relative rounded-xl overflow-hidden aspect-video mb-3"
                 id="current-cover-wrap">
                <img src="{{ $post->cover_url }}"
                     alt="{{ $post->title }}"
                     class="w-full h-full object-cover"
                     id="cover-preview">
                <div class="absolute inset-0 bg-black/0 hover:bg-black/20
                             transition-colors flex items-center justify-center
                             opacity-0 hover:opacity-100">
                    <span class="text-white text-xs font-semibold bg-black/60
                                  px-3 py-1.5 rounded-full">
                        Click below to change
                    </span>
                </div>
            </div>
            @else
            <div id="cover-preview-wrap" class="hidden mb-3">
                <div class="relative rounded-xl overflow-hidden aspect-video">
                    <img id="cover-preview-new" src="" alt=""
                         class="w-full h-full object-cover">
                </div>
            </div>
            @endif

            <label for="cover-upload"
                   class="flex items-center justify-center gap-2
                           border-2 border-dashed border-black/15 rounded-xl
                           p-4 cursor-pointer hover:border-amber hover:bg-amber-pale/30
                           transition-all text-sm">
                <svg width="16" height="16" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
                <span class="text-gray-500">
                    {{ $post->cover_image ? 'Replace image' : 'Upload cover' }}
                </span>
            </label>
            <input type="file" id="cover-upload" name="cover"
                   accept="image/png,image/jpeg,image/webp"
                   class="hidden"
                   onchange="previewNewCover(this)">
        </div>

        {{-- Category & Tags --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-4">Category & Tags</h3>

            {{-- Category --}}
            <div class="mb-4">
                <label class="form-label">Category <span class="text-red-400">*</span></label>
                <select name="category_id" required class="form-select">
                    <option value="">Select…</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                            {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Tags --}}
            <div>
                <label class="form-label">Tags</label>
                <div class="border border-black/12 rounded-xl p-2.5 min-h-[48px]
                             flex flex-wrap gap-1.5 items-center"
                     id="tag-container"
                     onclick="document.getElementById('tag-search').focus()">
                    <div id="selected-tags" class="flex flex-wrap gap-1.5">
                        {{-- Pre-populate existing tags --}}
                        @foreach($post->tags as $tag)
                        <div class="tag-chip" data-tag-id="{{ $tag->id }}">
                            @if($tag->color)
                            <span style="width:8px;height:8px;border-radius:50%;
                                          background:{{ $tag->color }};
                                          flex-shrink:0;display:inline-block">
                            </span>
                            @endif
                            {{ $tag->name }}
                            <button type="button"
                                    onclick="removeTag({{ $tag->id }}, this)"
                                    class="text-gray-400 hover:text-red-500 leading-none ml-0.5">
                                ×
                            </button>
                        </div>
                        @endforeach
                    </div>

                    <input type="text" id="tag-search"
                           placeholder="Search tags…"
                           autocomplete="off"
                           class="border-none outline-none text-sm bg-transparent
                                   flex-1 min-w-[100px] placeholder:text-gray-400"
                           oninput="filterTags(this.value)"
                           onkeydown="handleTagKey(event)">
                </div>

                {{-- Dropdown --}}
                <div id="tag-dropdown"
                     class="hidden mt-1 border border-black/10 rounded-xl bg-white
                             shadow-lg max-h-40 overflow-y-auto z-10 relative">
                    @foreach($tags as $tag)
                    <button type="button"
                            data-tag-id="{{ $tag->id }}"
                            data-tag-name="{{ $tag->name }}"
                            data-tag-color="{{ $tag->color }}"
                            onclick="addTag({{ $tag->id }}, '{{ $tag->name }}', '{{ $tag->color }}')"
                            class="tag-option w-full text-left px-3 py-2 text-sm
                                   hover:bg-cream-mid transition-colors flex items-center gap-2
                                   {{ $post->tags->pluck('id')->contains($tag->id) ? 'hidden' : '' }}"
                            style="{{ $post->tags->pluck('id')->contains($tag->id) ? 'display:none' : '' }}">
                        @if($tag->color)
                        <span class="w-2 h-2 rounded-full flex-shrink-0"
                              style="background: {{ $tag->color }}"></span>
                        @endif
                        {{ $tag->name }}
                    </button>
                    @endforeach
                </div>

                {{-- Hidden inputs --}}
                <div id="tag-inputs">
                    @foreach($post->tags as $tag)
                    <input type="hidden" name="tag_ids[]"
                           value="{{ $tag->id }}"
                           id="tag-input-{{ $tag->id }}">
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Post Stats --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-3">Post Statistics</h3>
            <div class="grid grid-cols-2 gap-3">
                @foreach([
                    ['👁', format_number($post->views_count), 'Total views'],
                    ['❤️', format_number($post->likes_count), 'Total likes'],
                    ['💬', $post->approvedComments()->count(), 'Comments'],
                    ['⏱', $post->reading_time . 'm', 'Read time'],
                ] as [$icon, $val, $label])
                <div class="bg-[#f7f6f3] rounded-xl p-3 text-center">
                    <div class="text-base mb-0.5">{{ $icon }}</div>
                    <div class="font-display text-lg font-bold text-ink">{{ $val }}</div>
                    <div class="text-[10px] text-gray-400 mt-0.5">{{ $label }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</form>

@endsection

@push('scripts')
<script>
// ── Init existing tag IDs ─────────────────────────────────────
let selectedTagIds = new Set([
    @foreach($post->tags as $tag)
    {{ $tag->id }},
    @endforeach
]);

// ── Shared editor functions (same as create) ──────────────────
function fmt(cmd) {
    document.execCommand(cmd, false, null);
    document.getElementById('editor').focus();
}
function insertHeading(level) {
    document.execCommand('formatBlock', false, `h${level}`);
}
function insertBlockquote() {
    document.execCommand('formatBlock', false, 'blockquote');
}
function insertCode() {
    const sel = window.getSelection();
    if (sel.rangeCount) {
        const range = sel.getRangeAt(0);
        const pre   = document.createElement('pre');
        const code  = document.createElement('code');
        code.textContent = sel.toString() || 'code here';
        pre.appendChild(code);
        range.deleteContents();
        range.insertNode(pre);
    }
}
function insertLink() {
    const url = prompt('Enter URL:');
    if (url) document.execCommand('createLink', false, url);
}
function insertHR() {
    document.execCommand('insertHorizontalRule', false, null);
}

function updateWordCount() {
    const text  = document.getElementById('editor').innerText || '';
    const words = text.trim() ? text.trim().split(/\s+/).length : 0;
    document.getElementById('word-count').textContent = words;
}

function selectStatus(value, el) {
    document.querySelectorAll('#status-group .status-opt')
            .forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('status-input').value = value;
    document.getElementById('publish-date-wrap')
            .classList.toggle('hidden', value !== 'scheduled');
}

function toggleSection(id) {
    document.getElementById(id).classList.toggle('hidden');
    document.getElementById(id.replace('-section','-chevron'))
            ?.classList.toggle('rotate-180');
}

function updateSeoPreview() {
    const title = document.querySelector('[name="meta_title"]')?.value
                  || document.querySelector('[name="title"]')?.value || '';
    const desc  = document.querySelector('[name="meta_description"]')?.value || '';

    document.getElementById('seo-title-preview').textContent =
        (title || '{{ $post->title }}') + ' — Inkwell';
    document.getElementById('seo-desc-preview').textContent =
        desc || '{{ $post->excerpt ?? "Add an excerpt to improve SEO." }}';
}

function previewNewCover(input) {
    if (!input.files?.[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        const preview = document.getElementById('cover-preview')
                     || document.getElementById('cover-preview-new');
        if (preview) {
            preview.src = e.target.result;
            document.getElementById('cover-preview-wrap')?.classList.remove('hidden');
        }
    };
    reader.readAsDataURL(input.files[0]);
}

// ── Tag management ────────────────────────────────────────────
function filterTags(query) {
    const dropdown = document.getElementById('tag-dropdown');
    const options  = dropdown.querySelectorAll('.tag-option');
    let   visible  = 0;

    options.forEach(opt => {
        const name    = opt.dataset.tagName.toLowerCase();
        const already = selectedTagIds.has(parseInt(opt.dataset.tagId));
        const show    = name.includes(query.toLowerCase()) && !already;
        opt.style.display = show ? 'flex' : 'none';
        if (show) visible++;
    });

    dropdown.classList.toggle('hidden', visible === 0 && !query);
}

function addTag(id, name, color) {
    if (selectedTagIds.has(id)) return;
    selectedTagIds.add(id);

    const chip = document.createElement('div');
    chip.className    = 'tag-chip';
    chip.dataset.tagId = id;
    chip.innerHTML = `
        ${color ? `<span style="width:8px;height:8px;border-radius:50%;background:${color};flex-shrink:0;display:inline-block"></span>` : ''}
        ${name}
        <button type="button" onclick="removeTag(${id}, this)"
                class="text-gray-400 hover:text-red-500 leading-none ml-0.5">×</button>
    `;
    document.getElementById('selected-tags').appendChild(chip);

    const input   = document.createElement('input');
    input.type    = 'hidden';
    input.name    = 'tag_ids[]';
    input.value   = id;
    input.id      = `tag-input-${id}`;
    document.getElementById('tag-inputs').appendChild(input);

    document.getElementById('tag-search').value = '';
    document.getElementById('tag-dropdown').classList.add('hidden');
}

function removeTag(id, btn) {
    selectedTagIds.delete(id);
    btn.closest('.tag-chip').remove();
    document.getElementById(`tag-input-${id}`)?.remove();

    const opt = document.querySelector(`[data-tag-id="${id}"]`);
    if (opt) opt.style.display = 'flex';
}

function handleTagKey(e) {
    if (e.key === 'Escape') {
        document.getElementById('tag-dropdown').classList.add('hidden');
    }
}

document.addEventListener('click', (e) => {
    if (!e.target.closest('#tag-container') &&
        !e.target.closest('#tag-dropdown')) {
        document.getElementById('tag-dropdown').classList.add('hidden');
    }
});

document.getElementById('tag-search').addEventListener('focus', function() {
    filterTags(this.value);
});

// ── Init word count ───────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => updateWordCount());

// ── Form submit ───────────────────────────────────────────────
document.getElementById('edit-form').addEventListener('submit', function() {
    document.getElementById('content-input').value =
        document.getElementById('editor').innerHTML;
});
</script>
@endpush
