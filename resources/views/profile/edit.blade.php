@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')

<div class="max-w-2xl mx-auto px-6 py-12">

    <div class="mb-8">
        <h1 class="font-display text-3xl font-bold text-ink">Edit Profile</h1>
        <p class="text-gray-400 text-sm mt-1">Update your personal information</p>
    </div>

    {{-- Success message --}}
    @if(session('success'))
    <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200
                 text-green-700 text-sm flex items-center gap-2">
        <svg width="14" height="14" fill="none" stroke="currentColor"
             stroke-width="2.5" viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}"
          enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="space-y-4">

        {{-- Avatar --}}
        <div class="bg-white border border-black/10 rounded-2xl p-6">
            <h3 class="text-sm font-bold text-ink mb-4">Profile Photo</h3>
            <div class="flex items-center gap-5">
                @if(auth()->user()->avatar)
                <img src="{{ auth()->user()->avatar_url }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-16 h-16 rounded-full object-cover ring-2 ring-cream-mid"
                     id="avatar-preview">
                @else
                <div class="w-16 h-16 rounded-full bg-amber flex items-center
                             justify-center text-xl font-bold text-white"
                     id="avatar-placeholder">
                    {{ auth()->user()->initials }}
                </div>
                <img id="avatar-preview" src="" alt="" class="hidden w-16 h-16
                     rounded-full object-cover ring-2 ring-cream-mid">
                @endif

                <div class="flex-1">
                    <label for="avatar-upload"
                           class="btn-outline text-sm py-2 px-4 cursor-pointer inline-flex">
                        📷 Choose Photo
                    </label>
                    <input type="file" name="avatar" id="avatar-upload"
                           accept="image/*" class="hidden"
                           onchange="previewAvatar(this)">
                    <p class="text-[11px] text-gray-400 mt-2">
                        JPG, PNG · Max 2MB · Recommended 200×200px
                    </p>
                </div>
            </div>
        </div>

        {{-- Basic info --}}
        <div class="bg-white border border-black/10 rounded-2xl p-6 space-y-4">
            <h3 class="text-sm font-bold text-ink">Basic Information</h3>

            <div>
                <label class="form-label">Full Name *</label>
                <input name="name" type="text"
                       value="{{ old('name', auth()->user()->name) }}"
                       required class="form-input">
            </div>

            <div>
                <label class="form-label">Email Address *</label>
                <input name="email" type="email"
                       value="{{ old('email', auth()->user()->email) }}"
                       required class="form-input">
            </div>

            <div>
                <label class="form-label">Bio</label>
                <textarea name="bio" rows="4"
                          class="form-textarea resize-none"
                          placeholder="Tell readers about yourself…">{{ old('bio', auth()->user()->bio) }}</textarea>
                <p class="text-[11px] text-gray-400 mt-1">
                    Appears on your profile and below your posts.
                </p>
            </div>
        </div>

        {{-- Password --}}
        <div class="bg-white border border-black/10 rounded-2xl p-6 space-y-4">
            <h3 class="text-sm font-bold text-ink">Change Password</h3>
            <p class="text-sm text-gray-400">Leave blank to keep current password.</p>

            <div>
                <label class="form-label">Current Password</label>
                <input name="current_password" type="password"
                       class="form-input" placeholder="Enter current password">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">New Password</label>
                    <input name="password" type="password"
                           class="form-input" placeholder="Min. 8 characters">
                </div>
                <div>
                    <label class="form-label">Confirm New Password</label>
                    <input name="password_confirmation" type="password"
                           class="form-input">
                </div>
            </div>
        </div>

        {{-- Notification preferences --}}
        <div class="bg-white border border-black/10 rounded-2xl p-6">
            <h3 class="text-sm font-bold text-ink mb-4">Notification Preferences</h3>
            <div class="space-y-3">
                @foreach([
                    ['notif_on_like',     'Someone likes my post'],
                    ['notif_on_comment',  'Someone comments on my post'],
                    ['notif_on_follow',   'Someone follows me'],
                    ['notif_weekly_digest','Weekly activity digest'],
                ] as [$key, $label])
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="{{ $key }}" value="1"
                           {{ old($key, '1') === '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded accent-amber">
                    <span class="text-sm text-gray-700">{{ $label }}</span>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex gap-3">
            <button type="submit" class="btn-primary flex-1 justify-center py-3">
                Save Profile
            </button>
            <a href="{{ route('profile.show', auth()->user()->id) }}"
               class="btn-outline py-3 px-6">
                Cancel
            </a>
        </div>
    </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
function previewAvatar(input) {
    if (!input.files?.[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        const preview = document.getElementById('avatar-preview');
        const placeholder = document.getElementById('avatar-placeholder');
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        placeholder?.classList.add('hidden');
    };
    reader.readAsDataURL(input.files[0]);
}
</script>
@endpush
