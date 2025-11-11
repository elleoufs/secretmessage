@extends('layouts.app')

@section('content')
    <div class="header">
        <h1 class="main-title">
            For My <span class="heart">💕</span> Special Someone
        </h1>
        <p class="subtitle">
            Click on the envelopes to discover secret messages and memories...
        </p>
        
        <div class="secret-message">
            <p style="font-size: 1.2em; margin-bottom: 1rem;">💌 A little surprise just for you...</p>
            <p style="color: var(--text-light);">Each envelope holds a piece of my heart 💖</p>
        </div>
    </div>

    @if($letters->isNotEmpty())
    <div class="letters-grid">
        @foreach($letters as $letter)
        <div class="envelope" onclick="window.location.href='{{ route('letter.show', $letter->id) }}'">
            <div style="font-size: 4em; margin-bottom: 1rem;">✉️</div>
            <h3 style="color: var(--text); margin-bottom: 0.5rem;">{{ $letter->title }}</h3>
            <p style="color: var(--text-light); margin-bottom: 1rem;">
                {{ $letter->date->format('M j, Y') }}
            </p>
            @if($letter->password)
            <div style="background: var(--purple); color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.9em; display: inline-block;">
                🔒 Secret
            </div>
            @else
            <div style="background: var(--pink); color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.9em; display: inline-block;">
                📖 Open Me
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="envelope" style="max-width: 400px; margin: 0 auto;">
        <div style="font-size: 4em; margin-bottom: 1rem;">💝</div>
        <h3 style="color: var(--text); margin-bottom: 1rem;">No Letters Yet</h3>
        <p style="color: var(--text-light);">Special messages are being prepared with love...</p>
    </div>
    @endif

    <!-- Floating Hearts -->
    <div style="text-align: center; margin-top: 3rem;">
        <div style="font-size: 2em; animation: float 3s ease-in-out infinite;">
            💖 🌸 🦋 💫 💕
        </div>
    </div>
@endsection