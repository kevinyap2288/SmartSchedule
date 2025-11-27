@extends('layouts.app')

@section('title', 'Settings - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-cog"></i> Settings</h1>
    <p>Konfigurasi akun dan integrasi platform.</p>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-key"></i> API Keys</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('settings.update') }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label for="openRouterKey" class="form-label">
                                <i class="fas fa-robot"></i> Open Router API Key
                                <small class="text-muted">(Untuk Chatbot AI)</small>
                            </label>
                            <input type="password" class="form-control" id="openRouterKey" name="open_router_api_key" 
                                   value="{{ old('open_router_api_key', $user->open_router_api_key ?? '') }}" 
                                   placeholder="Kosongkan untuk menggunakan default">
                            <small class="form-text text-muted">
                                Dapatkan API key di <a href="https://openrouter.ai/keys" target="_blank">openrouter.ai/keys</a>
                                @if(config('services.open_router.api_key') && !$user->open_router_api_key)
                                    <br><span class="text-success"><i class="fas fa-check-circle"></i> Default API key sudah tersedia</span>
                                @endif
                            </small>
                        </div>
                        <div class="mb-3">
                            <label for="apiKey" class="form-label"><i class="fab fa-instagram"></i> API Key Instagram</label>
                            <input type="text" class="form-control" id="apiKey" name="api_key_instagram" value="{{ old('api_key_instagram', $user->api_key_instagram ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="apiKeyTikTok" class="form-label"><i class="fab fa-tiktok"></i> API Key TikTok</label>
                            <input type="text" class="form-control" id="apiKeyTikTok" name="api_key_tiktok" value="{{ old('api_key_tiktok', $user->api_key_tiktok ?? '') }}">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-comments"></i> Chatbot AI</h5>
                </div>
                <div class="card-body">
                    <p>Gunakan chatbot AI untuk mendapatkan saran tentang konten, jadwal posting, dan strategi influencer.</p>
                    @php
                        $hasApiKey = $user->open_router_api_key || config('services.open_router.api_key');
                    @endphp
                    @if($hasApiKey)
                        <a href="{{ route('chatbot.index') }}" class="btn btn-primary">
                            <i class="fas fa-robot"></i> Buka Chatbot
                        </a>
                        @if(!$user->open_router_api_key && config('services.open_router.api_key'))
                            <p class="text-muted small mt-2">
                                <i class="fas fa-info-circle"></i> Menggunakan default API key
                            </p>
                        @endif
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            Silakan set Open Router API key terlebih dahulu untuk menggunakan chatbot.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection