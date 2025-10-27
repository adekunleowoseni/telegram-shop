@extends('layouts.admin')
@section('content')
<div class="max-w-4xl mx-auto py-12">
<h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Frontend Setup</h1>
    <p class="text-gray-500 mb-8">Configure the look and feel of your SaaS frontend. More options coming soon.</p>
    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Branding Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 flex flex-col items-center w-full">
            <span class="inline-block bg-blue-100 text-blue-700 rounded-full px-4 py-2 mb-4">Branding</span>
            <form action="{{ route('admin.frontend.update') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-sm space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1" for="frontend_app_name">App Name</label>
                    <input type="text" name="frontend_app_name" id="frontend_app_name" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" value="{{ old('frontend_app_name', $brandingSettings['frontend_app_name'] ?? '') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" for="frontend_logo">Logo</label>
                    @if(!empty($brandingSettings['frontend_logo']))
                        <div class="mb-2">
                            <img src="{{ $brandingSettings['frontend_logo'] }}" alt="Current Logo" class="h-16 object-contain mx-auto">
                        </div>
                    @endif
                    <input type="file" name="frontend_logo" id="frontend_logo" accept="image/*" class="w-full">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" for="frontend_color_scheme">Color Scheme</label>
                    <input type="color" name="frontend_color_scheme" id="frontend_color_scheme" class="w-12 h-12 p-0 border-0 bg-transparent" value="{{ old('frontend_color_scheme', $brandingSettings['frontend_color_scheme'] ?? '#2563eb') }}">
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">Save Branding</button>
            </form>
        </div>
        <!-- Hero Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 flex flex-col items-center w-full">
            <span class="inline-block bg-green-100 text-green-700 rounded-full px-4 py-2 mb-4">Hero Section</span>
            <form action="{{ route('admin.frontend.hero') }}" method="POST" class="w-full max-w-sm space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1" for="frontend_hero_headline">Headline</label>
                    <input type="text" name="frontend_hero_headline" id="frontend_hero_headline" class="w-full rounded border-gray-300 focus:border-green-500 focus:ring-green-500" value="{{ old('frontend_hero_headline', $brandingSettings['frontend_hero_headline'] ?? '') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" for="frontend_hero_subtext">Subtext</label>
                    <textarea name="frontend_hero_subtext" id="frontend_hero_subtext" class="w-full rounded border-gray-300 focus:border-green-500 focus:ring-green-500">{{ old('frontend_hero_subtext', $brandingSettings['frontend_hero_subtext'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" for="frontend_hero_cta_text">CTA Text</label>
                    <input type="text" name="frontend_hero_cta_text" id="frontend_hero_cta_text" class="w-full rounded border-gray-300 focus:border-green-500 focus:ring-green-500" value="{{ old('frontend_hero_cta_text', $brandingSettings['frontend_hero_cta_text'] ?? '') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" for="frontend_hero_cta_link">CTA Link</label>
                    <input type="url" name="frontend_hero_cta_link" id="frontend_hero_cta_link" class="w-full rounded border-gray-300 focus:border-green-500 focus:ring-green-500" value="{{ old('frontend_hero_cta_link', $brandingSettings['frontend_hero_cta_link'] ?? '') }}">
                </div>
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">Save Hero</button>
            </form>
        </div>
        <!-- Features Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 flex flex-col items-center w-full">
            <span class="inline-block bg-purple-100 text-purple-700 rounded-full px-4 py-2 mb-4">Features</span>
            <form action="{{ route('admin.frontend.features') }}" method="POST" class="w-full max-w-sm space-y-4" x-data="{ features: {{ old('features', $brandingSettings['frontend_features'] ?? '[]') }} }">
                @csrf
                <template x-for="(feature, i) in features" :key="i">
                    <div class="mb-4 border rounded p-3 bg-gray-50 dark:bg-gray-700">
                        <div>
                            <label class="block text-xs font-medium mb-1">Icon (optional)</label>
                            <input type="text" :name="'features['+i+'][icon]'" x-model="feature.icon" class="w-full rounded border-gray-300">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Title</label>
                            <input type="text" :name="'features['+i+'][title]'" x-model="feature.title" class="w-full rounded border-gray-300" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Description</label>
                            <textarea :name="'features['+i+'][description]'" x-model="feature.description" class="w-full rounded border-gray-300"></textarea>
                        </div>
                        <button type="button" class="text-xs text-red-500 mt-2" @click="features.splice(i, 1)">Remove</button>
                    </div>
                </template>
                <button type="button" class="w-full bg-purple-100 text-purple-700 font-semibold py-1 px-2 rounded mb-2" @click="features.push({icon: '', title: '', description: ''})">Add Feature</button>
                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded">Save Features</button>
            </form>
        </div>
        <!-- Footer Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 flex flex-col items-center w-full">
            <span class="inline-block bg-yellow-100 text-yellow-700 rounded-full px-4 py-2 mb-4">Footer</span>
            <form action="{{ route('admin.frontend.footer') }}" method="POST" class="w-full max-w-sm space-y-4" x-data="{ links: {{ old('footer_links', $brandingSettings['frontend_footer_links'] ?? '[]') }} }">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1" for="frontend_footer_copyright">Copyright</label>
                    <input type="text" name="frontend_footer_copyright" id="frontend_footer_copyright" class="w-full rounded border-gray-300" value="{{ old('frontend_footer_copyright', $brandingSettings['frontend_footer_copyright'] ?? '') }}">
                </div>
                <template x-for="(link, i) in links" :key="i">
                    <div class="mb-2 border rounded p-2 bg-gray-50 dark:bg-gray-700">
                        <div>
                            <label class="block text-xs font-medium mb-1">Label</label>
                            <input type="text" :name="'footer_links['+i+'][label]'" x-model="link.label" class="w-full rounded border-gray-300" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">URL</label>
                            <input type="url" :name="'footer_links['+i+'][url]'" x-model="link.url" class="w-full rounded border-gray-300" required>
                        </div>
                        <button type="button" class="text-xs text-red-500 mt-2" @click="links.splice(i, 1)">Remove</button>
                    </div>
                </template>
                <button type="button" class="w-full bg-yellow-100 text-yellow-700 font-semibold py-1 px-2 rounded mb-2" @click="links.push({label: '', url: ''})">Add Link</button>
                <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-2 px-4 rounded">Save Footer</button>
            </form>
        </div>
    </div>
</div>
@endsection 