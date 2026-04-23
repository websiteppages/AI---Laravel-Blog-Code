@extends('layouts.admin')

@section('title', 'Create Post')
@section('page-title', 'Create New Post')

@php $backUrl = route('admin.posts.index'); @endphp

@section('topbar-actions')
    <a href="{{ route('admin.posts.index') }}"
       class="btn-outline text-xs py-2 px-4">
        Cancel
    </a>
    <button form="post-form" type="submit" name="action" value="draft"
            class="btn-outline text-xs py-2 px-4">
        Save Draft
    </button>
    <button form="post-form" type="submit" name="action" value="publish"
            class="btn-primary text-xs py-2 px-4">
        Publish →
    </button>
@endsection

@section('content')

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

<form id="post-form" method="POST"
      action="{{ route('admin.posts.store') }}"
      enctype="multipart/form-data">
@csrf

<div class="grid grid-cols-1 xl:grid-cols-[1fr_280px] gap-5 items-start">

    {{-- ── LEFT: Editor ────────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Title + Subtitle card --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <div class="mb-3">
                <label class="form-label">Post Title <span class="text-red-400">*</span></label>
                <input name="title" type="text"
                       value="{{ old('title') }}"
                       placeholder="Enter your article title…"
                       required autofocus
                       oninput="updateSlugPreview(this.value)"
                       class="form-input font-display text-xl font-semibold tracking-tight
                              @error('title') border-red-400 @enderror">
                @error('title')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Slug preview --}}
            <div class="flex items-center gap-2 mb-3 text-xs">
                <span class="text-gray-400">URL:</span>
                <span class="text-green-600 font-medium" id="slug-preview">
                    {{ url('/articles/') }}/your-post-title
                </span>
            </div>

            <div>
                <label class="form-label">Excerpt / Subtitle</label>
                <textarea name="excerpt" rows="2"
                          placeholder="Brief description shown on listing pages (optional)…"
                          class="form-textarea resize-none @error('excerpt') border-red-400 @enderror">{{ old('excerpt') }}</textarea>
            </div>
        </div>

        {{-- Rich Editor --}}
        <div class="bg-white border border-black/10 rounded-2xl overflow-hidden">
            <div class="px-4 py-3 border-b border-black/8 flex items-center gap-1">
                <span class="text-xs font-semibold text-gray-400 uppercase
                              tracking-wider mr-2">Content</span>
                <span class="text-red-400 text-xs">*</span>
            </div>

            {{-- Toolbar --}}
            <div class="editor-toolbar">
                {{-- Text format --}}
                <button type="button" class="editor-btn" onclick="fmt('bold')" title="Bold (Ctrl+B)">
                    <strong>B</strong>
                </button>
                <button type="button" class="editor-btn" onclick="fmt('italic')" title="Italic (Ctrl+I)">
                    <em>I</em>
                </button>
                <button type="button" class="editor-btn" onclick="fmt('underline')" title="Underline">
                    <u>U</u>
                </button>
                <button type="button" class="editor-btn" onclick="fmt('strikeThrough')" title="Strikethrough">
                    <s>S</s>
                </button>

                <div class="editor-sep"></div>

                {{-- Headings --}}
                <button type="button" class="editor-btn" onclick="insertHeading(2)" title="Heading 2">H2</button>
                <button type="button" class="editor-btn" onclick="insertHeading(3)" title="Heading 3">H3</button>

                <div class="editor-sep"></div>

                {{-- Lists --}}
                <button type="button" class="editor-btn" onclick="fmt('insertUnorderedList')" title="Bullet list">
                    ≡
                </button>
                <button type="button" class="editor-btn" onclick="fmt('insertOrderedList')" title="Numbered list">
                    1.
                </button>

                <div class="editor-sep"></div>

                {{-- Special --}}
                <button type="button" class="editor-btn" onclick="insertBlockquote()" title="Blockquote">
                    ❝
                </button>
                <button type="button" class="editor-btn" onclick="insertCode()" title="Code block">
                    &lt;/&gt;
                </button>
                <button type="button" class="editor-btn" onclick="insertLink()" title="Insert link">
                    🔗
                </button>
                <button type="button" class="editor-btn" onclick="insertHR()" title="Divider">
                    —
                </button>

                <div class="editor-sep"></div>

                {{-- Undo / Redo --}}
                <button type="button" class="editor-btn" onclick="fmt('undo')" title="Undo">↩</button>
                <button type="button" class="editor-btn" onclick="fmt('redo')" title="Redo">↪</button>

                {{-- Word count --}}
                <div class="ml-auto flex items-center gap-1 text-[11px] text-gray-400">
                    <span id="word-count">0</span> words
                </div>
            </div>

            {{-- Editable area --}}
            <div id="editor"
                 contenteditable="true"
                 data-placeholder="Start writing your article here…"
                 class="min-h-[400px] p-5 text-[15px] leading-relaxed
                         text-gray-700 focus:outline-none border border-black/12
                         border-t-0 rounded-b-2xl"
                 style="border-radius: 0 0 16px 16px"
                 oninput="updateWordCount()">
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
                    class="w-full flex items-center justify-between
                           px-5 py-4 text-left">
                <span class="text-sm font-bold text-ink">
                    SEO Settings
                </span>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] bg-cream-mid text-gray-400
                                  px-2 py-0.5 rounded font-medium">
                        Optional
                    </span>
                    <svg id="seo-chevron" width="14" height="14" fill="none"
                         stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24"
                         class="transition-transform duration-200">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </div>
            </button>

            <div id="seo-section" class="hidden px-5 pb-5 space-y-4">
                <div>
                    <label class="form-label">Meta Title
                        <span class="normal-case font-normal text-gray-400">(60 chars max)</span>
                    </label>
                    <input name="meta_title" type="text"
                           value="{{ old('meta_title') }}"
                           maxlength="60"
                           placeholder="SEO optimized title…"
                           oninput="updateSeoPreview()"
                           class="form-input text-sm">
                    <div class="flex justify-between mt-1 text-[11px] text-gray-400">
                        <span>Leave empty to use post title</span>
                        <span id="meta-title-count">0/60</span>
                    </div>
                </div>

                <div>
                    <label class="form-label">Meta Description
                        <span class="normal-case font-normal text-gray-400">(160 chars max)</span>
                    </label>
                    <textarea name="meta_description" rows="3"
                              maxlength="160"
                              placeholder="Brief description for search engines…"
                              oninput="updateSeoPreview()"
                              class="form-textarea text-sm resize-none">{{ old('meta_description') }}</textarea>
                    <div class="flex justify-between mt-1 text-[11px] text-gray-400">
                        <span>Leave empty to use excerpt</span>
                        <span id="meta-desc-count">0/160</span>
                    </div>
                </div>

                {{-- Google preview --}}
                <div class="bg-[#f8f9fa] rounded-xl p-4 border border-black/8">
                    <p class="text-[10px] font-semibold text-gray-400 uppercase
                               tracking-wider mb-2">Google Preview</p>
                    <p class="text-[11px] text-green-700 mb-0.5" id="seo-url-preview">
                        {{ url('/articles/') }}/your-post-slug
                    </p>
                    <p class="text-sm text-blue-700 font-medium leading-snug mb-1"
                       id="seo-title-preview">
                        Your Post Title — Inkwell
                    </p>
                    <p class="text-xs text-gray-500 leading-relaxed"
                       id="seo-desc-preview">
                        Your meta description will appear here…
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── RIGHT: Sidebar ───────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Publish Settings --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-4">Publish Settings</h3>

            {{-- Status --}}
            <div class="mb-4">
                <label class="form-label">Status</label>
                <div class="grid grid-cols-2 gap-2" id="status-group">
                    @foreach([
                        ['draft',     '✏️', 'Draft',     'Save without publishing'],
                        ['published', '✅', 'Published',  'Make it live now'],
                        ['scheduled', '🗓', 'Scheduled',  'Publish at set time'],
                        ['archived',  '📦', 'Archived',   'Hide from public'],
                    ] as [$val, $icon, $label, $desc])
                    <div class="status-opt {{ old('status', 'draft') === $val ? 'selected' : '' }}"
                         onclick="selectStatus('{{ $val }}', this)">
                        <div class="text-lg mb-0.5">{{ $icon }}</div>
                        <div class="text-[11px] font-bold text-ink">{{ $label }}</div>
                        <div class="text-[10px] text-gray-400 mt-0.5">{{ $desc }}</div>
                    </div>
                    @endforeach
                </div>
                <input type="hidden" name="status" id="status-input"
                       value="{{ old('status', 'draft') }}">
            </div>

            {{-- Published at --}}
            <div id="publish-date-wrap" class="{{ old('status', 'draft') === 'scheduled' ? '' : 'hidden' }}">
                <label class="form-label">Scheduled Date & Time</label>
                <input name="published_at" type="datetime-local"
                       value="{{ old('published_at', now()->addHour()->format('Y-m-d\TH:i')) }}"
                       class="form-input text-sm mb-3">
            </div>

            {{-- is_featured --}}
            <label class="flex items-center gap-3 cursor-pointer p-3 rounded-xl
                            hover:bg-cream-mid transition-colors border border-black/8">
                <input type="checkbox" name="is_featured" value="1"
                       {{ old('is_featured') ? 'checked' : '' }}
                       class="w-4 h-4 rounded accent-amber">
                <div>
                    <p class="text-sm font-semibold text-ink">⭑ Feature this post</p>
                    <p class="text-[11px] text-gray-400">Show in homepage hero section</p>
                </div>
            </label>

            {{-- Action buttons --}}
            <div class="flex gap-2 mt-4">
                <button type="submit" name="action" value="publish"
                        form="post-form"
                        class="btn-primary flex-1 justify-center py-2.5 text-sm">
                    Publish Now
                </button>
                <button type="submit" name="action" value="draft"
                        form="post-form"
                        class="btn-outline py-2.5 px-4 text-sm">
                    Draft
                </button>
            </div>
        </div>

        {{-- Cover Image --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-3">Cover Image</h3>

            {{-- Preview --}}
            <div id="cover-preview-wrap" class="hidden mb-3">
                <div class="relative rounded-xl overflow-hidden aspect-video">
                    <img id="cover-preview" src="" alt=""
                         class="w-full h-full object-cover">
                    <button type="button" onclick="removeCover()"
                            class="absolute top-2 right-2 w-7 h-7 rounded-full
                                   bg-black/60 text-white flex items-center
                                   justify-center hover:bg-black/80 transition-colors">
                        <svg width="12" height="12" fill="none" stroke="currentColor"
                             stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M18 6L6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Upload area --}}
            <label id="cover-upload-label" for="cover-upload"
                   class="flex flex-col items-center justify-center gap-2
                           border-2 border-dashed border-black/15 rounded-xl
                           p-6 cursor-pointer hover:border-amber hover:bg-amber-pale/30
                           transition-all text-center">
                <div class="w-10 h-10 rounded-xl bg-cream-mid flex items-center
                             justify-center text-xl">🖼</div>
                <div>
                    <p class="text-sm font-medium text-ink">
                        <span class="text-amber">Click to upload</span> or drag & drop
                    </p>
                    <p class="text-[11px] text-gray-400 mt-0.5">
                        PNG, JPG, WebP · Max 4MB · 1200×630px recommended
                    </p>
                </div>
            </label>
            <input type="file" id="cover-upload" name="cover"
                   accept="image/png,image/jpeg,image/webp"
                   class="hidden"
                   onchange="previewCover(this)">
            @error('cover')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Category & Tags --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-4">Category & Tags</h3>

            {{-- Category --}}
            <div class="mb-4">
                <label class="form-label">Category <span class="text-red-400">*</span></label>
                <select name="category_id" required
                        class="form-select @error('category_id') border-red-400 @enderror">
                    <option value="">Select a category…</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                            {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tags --}}
            <div>
                <label class="form-label">Tags</label>
                <div class="border border-black/12 rounded-xl p-2.5 min-h-[48px]
                             flex flex-wrap gap-1.5 items-center"
                     id="tag-container"
                     onclick="document.getElementById('tag-search').focus()">

                    {{-- Selected tag chips --}}
                    <div id="selected-tags" class="flex flex-wrap gap-1.5">
                    </div>

                    <input type="text" id="tag-search"
                           placeholder="Search or add tags…"
                           autocomplete="off"
                           class="border-none outline-none text-sm bg-transparent
                                   flex-1 min-w-[100px] placeholder:text-gray-400"
                           oninput="filterTags(this.value)"
                           onkeydown="handleTagKey(event)">
                </div>

                {{-- Tag suggestions dropdown --}}
                <div id="tag-dropdown"
                     class="hidden mt-1 border border-black/10 rounded-xl
                             bg-white shadow-lg max-h-40 overflow-y-auto z-10
                             relative">
                    @foreach($tags as $tag)
                    <button type="button"
                            data-tag-id="{{ $tag->id }}"
                            data-tag-name="{{ $tag->name }}"
                            data-tag-color="{{ $tag->color }}"
                            onclick="addTag({{ $tag->id }}, '{{ $tag->name }}', '{{ $tag->color }}')"
                            class="tag-option w-full text-left px-3 py-2 text-sm
                                   hover:bg-cream-mid transition-colors flex
                                   items-center gap-2">
                        @if($tag->color)
                        <span class="w-2 h-2 rounded-full flex-shrink-0"
                              style="background: {{ $tag->color }}"></span>
                        @endif
                        {{ $tag->name }}
                    </button>
                    @endforeach
                </div>

                {{-- Hidden inputs for selected tags --}}
                <div id="tag-inputs"></div>

                <p class="text-[11px] text-gray-400 mt-1.5">
                    Click tags to add or type to search
                </p>
            </div>
        </div>

        {{-- Author --}}
        <div class="bg-white border border-black/10 rounded-2xl p-5">
            <h3 class="text-sm font-bold text-ink mb-3">Author</h3>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-amber flex items-center
                             justify-center text-sm font-bold text-white">
                    {{ auth()->user()->initials }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-ink">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-gray-400 capitalize">
                        {{ auth()->user()->getRoleNames()->first() }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

@endsection

@push('scripts')
<script>
// ── Slug preview ──────────────────────────────────────────────
function updateSlugPreview(value) {
    const slug = value.toLowerCase()
        .replace(/[^\w\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim();
    const base = '{{ url("/articles/") }}/';
    document.getElementById('slug-preview').textContent =
        base + (slug || 'your-post-title');
    document.getElementById('seo-url-preview').textContent =
        base + (slug || 'your-post-slug');
}

// ── Word count ────────────────────────────────────────────────
function updateWordCount() {
    const editor = document.getElementById('editor');
    const text   = editor.innerText || '';
    const words  = text.trim() ? text.trim().split(/\s+/).length : 0;
    document.getElementById('word-count').textContent = words;
}

// ── Editor formatting ─────────────────────────────────────────
function fmt(cmd) {
    document.execCommand(cmd, false, null);
    document.getElementById('editor').focus();
}

function insertHeading(level) {
    document.execCommand('formatBlock', false, `h${level}`);
    document.getElementById('editor').focus();
}

function insertBlockquote() {
    document.execCommand('formatBlock', false, 'blockquote');
    document.getElementById('editor').focus();
}

function insertCode() {
    const sel = window.getSelection();
    if (sel.rangeCount) {
        const range   = sel.getRangeAt(0);
        const pre     = document.createElement('pre');
        const code    = document.createElement('code');
        code.textContent = sel.toString() || 'your code here';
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

// ── Status selector ───────────────────────────────────────────
function selectStatus(value, el) {
    document.querySelectorAll('#status-group .status-opt')
            .forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('status-input').value = value;

    const dateWrap = document.getElementById('publish-date-wrap');
    dateWrap.classList.toggle('hidden', value !== 'scheduled');
}

// ── SEO preview ───────────────────────────────────────────────
function updateSeoPreview() {
    const titleInput = document.querySelector('[name="meta_title"]');
    const descInput  = document.querySelector('[name="meta_description"]');
    const postTitle  = document.querySelector('[name="title"]')?.value || 'Post Title';

    document.getElementById('seo-title-preview').textContent =
        (titleInput?.value || postTitle) + ' — Inkwell';
    document.getElementById('seo-desc-preview').textContent =
        descInput?.value || 'Your meta description will appear here…';

    document.getElementById('meta-title-count').textContent =
        (titleInput?.value.length || 0) + '/60';
    document.getElementById('meta-desc-count').textContent =
        (descInput?.value.length || 0) + '/160';
}

// ── Collapsible section ───────────────────────────────────────
function toggleSection(id, btn) {
    const section = document.getElementById(id);
    const chevron = document.getElementById(id.replace('-section', '-chevron'));
    section.classList.toggle('hidden');
    chevron?.classList.toggle('rotate-180');
}

// ── Cover image preview ───────────────────────────────────────
function previewCover(input) {
    if (!input.files?.[0]) return;
    const file   = input.files[0];
    const reader = new FileReader();
    reader.onload = (e) => {
        document.getElementById('cover-preview').src = e.target.result;
        document.getElementById('cover-preview-wrap').classList.remove('hidden');
        document.getElementById('cover-upload-label').classList.add('hidden');
    };
    reader.readAsDataURL(file);
}

function removeCover() {
    document.getElementById('cover-upload').value = '';
    document.getElementById('cover-preview-wrap').classList.add('hidden');
    document.getElementById('cover-upload-label').classList.remove('hidden');
}

// ── Tag management ────────────────────────────────────────────
let selectedTagIds = new Set();

function filterTags(query) {
    const dropdown = document.getElementById('tag-dropdown');
    const options  = dropdown.querySelectorAll('.tag-option');
    let   visible  = 0;

    options.forEach(opt => {
        const name    = opt.dataset.tagName.toLowerCase();
        const matches = name.includes(query.toLowerCase());
        const already = selectedTagIds.has(parseInt(opt.dataset.tagId));
        const show    = matches && !already;
        opt.style.display = show ? 'flex' : 'none';
        if (show) visible++;
    });

    dropdown.classList.toggle('hidden', visible === 0 && !query);
    if (query && visible === 0) {
        dropdown.innerHTML = `
            <div class="px-3 py-2 text-xs text-gray-400">
                No tags found for "<strong>${query}</strong>"
            </div>`;
        dropdown.classList.remove('hidden');
    }
}

function addTag(id, name, color) {
    if (selectedTagIds.has(id)) return;
    selectedTagIds.add(id);

    // Chip
    const chip = document.createElement('div');
    chip.className = 'tag-chip';
    chip.dataset.tagId = id;
    chip.innerHTML = `
        ${color ? `<span style="width:8px;height:8px;border-radius:50%;background:${color};flex-shrink:0;display:inline-block"></span>` : ''}
        ${name}
        <button type="button" onclick="removeTag(${id}, this)"
                class="text-gray-400 hover:text-red-500 leading-none ml-0.5">×</button>
    `;
    document.getElementById('selected-tags').appendChild(chip);

    // Hidden input
    const input = document.createElement('input');
    input.type  = 'hidden';
    input.name  = 'tag_ids[]';
    input.value = id;
    input.id    = `tag-input-${id}`;
    document.getElementById('tag-inputs').appendChild(input);

    // Reset search
    document.getElementById('tag-search').value = '';
    document.getElementById('tag-dropdown').classList.add('hidden');
    filterTags('');
}

function removeTag(id, btn) {
    selectedTagIds.delete(id);
    btn.closest('.tag-chip').remove();
    document.getElementById(`tag-input-${id}`)?.remove();

    // Re-show in dropdown
    const opt = document.querySelector(`[data-tag-id="${id}"]`);
    if (opt) opt.style.display = 'flex';
}

function handleTagKey(e) {
    if (e.key === 'Escape') {
        document.getElementById('tag-dropdown').classList.add('hidden');
    }
    if (e.key === 'Enter') {
        e.preventDefault();
        // Add first visible option
        const first = document.querySelector('.tag-option[style="display: flex;"]')
            || document.querySelector('.tag-option:not([style*="none"])');
        if (first) {
            addTag(parseInt(first.dataset.tagId),
                   first.dataset.tagName,
                   first.dataset.tagColor);
        }
    }
}

// Close dropdown on outside click
document.addEventListener('click', (e) => {
    if (!e.target.closest('#tag-container') &&
        !e.target.closest('#tag-dropdown')) {
        document.getElementById('tag-dropdown').classList.add('hidden');
    }
});

document.getElementById('tag-search').addEventListener('focus', function() {
    filterTags(this.value);
});

// ── Form submit — inject content ──────────────────────────────
document.getElementById('post-form').addEventListener('submit', function() {
    document.getElementById('content-input').value =
        document.getElementById('editor').innerHTML;
});

// ── Drag & drop cover ─────────────────────────────────────────
const uploadLabel = document.getElementById('cover-upload-label');
uploadLabel.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadLabel.classList.add('border-amber', 'bg-amber-pale/40');
});
uploadLabel.addEventListener('dragleave', () => {
    uploadLabel.classList.remove('border-amber', 'bg-amber-pale/40');
});
uploadLabel.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadLabel.classList.remove('border-amber', 'bg-amber-pale/40');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const input = document.getElementById('cover-upload');
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        previewCover(input);
    }
});
</script>
@endpush
