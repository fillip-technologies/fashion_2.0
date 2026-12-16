@extends('admin.include.layout')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-sm font-semibold flex items-center gap-3">
            <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.cms.landing.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Hero Video Settings Card -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-4">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-lg">
                    <i class="fas fa-video"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Hero Background Video</h2>
                    <p class="text-xs text-slate-400">Upload a new MP4 / WebM video file to replace the storefront background video</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Current Active Video Preview</label>
                    <div class="aspect-video w-full rounded-2xl overflow-hidden bg-slate-900 shadow-inner relative border border-slate-200">
                        <video class="w-full h-full object-cover" autoplay loop muted playsinline>
                            <source src="{{ asset($settings['hero_video'] ?? 'assets/videos/hero.mp4') }}" type="video/mp4">
                        </video>
                        <span class="absolute bottom-2 left-2 bg-black/70 backdrop-blur-xs text-white text-[10px] px-2 py-0.5 rounded-md font-mono">
                            {{ $settings['hero_video'] ?? 'assets/videos/hero.mp4' }}
                        </span>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Upload New Video (.mp4, .webm)</label>
                    <input type="file" name="hero_video_file" accept="video/mp4,video/webm,video/quicktime"
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition cursor-pointer border border-slate-200 rounded-xl p-2" />
                    <p class="text-[11px] text-slate-400">Recommended format: H.264 MP4, max 50MB for fast load times.</p>
                </div>
            </div>
        </div>

        <!-- Banner Content Card -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-6">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center font-bold text-lg">
                    <i class="fas fa-heading"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Banner & Collection Text</h2>
                    <p class="text-xs text-slate-400">Configure collection headline, season badge, and showcase text</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Collection Title -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Collection Title</label>
                    <input type="text" name="collection_title" value="{{ old('collection_title', $settings['collection_title'] ?? 'Collection Name') }}"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                           placeholder="e.g. Collection Name" required />
                </div>

                <!-- Season -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Season Tagline</label>
                    <input type="text" name="season" value="{{ old('season', $settings['season'] ?? 'Fall / Winter - 2026') }}"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                           placeholder="e.g. Fall / Winter - 2026" required />
                </div>
            </div>

            <!-- Collection Description -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Collection Description Paragraph</label>
                <textarea name="description" rows="4"
                          class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                          placeholder="Write collection description..." required>{{ old('description', $settings['description'] ?? '') }}</textarea>
            </div>
        </div>

        <!-- Submit Action Bar -->
        <div class="flex justify-end pt-2">
            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-xl font-bold text-sm shadow-md transition-all flex items-center gap-2">
                <i class="fas fa-save"></i> Save Landing Page Settings
            </button>
        </div>
    </form>
</div>
@endsection
