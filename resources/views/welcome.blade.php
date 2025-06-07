@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <main class="container">
        <section class="main-content">
            <section class="your-reading">
                <h2>Your Reading</h2>
                <div class="card-grid">
                    @forelse ($favoriteStories as $story)
                        <a href="{{ route('stories.show', $story->id) }}" style="text-decoration: none">
                            <div class="card">
                                <div class="card-image"
                                    style="background-image: url('{{ $story->cover ? asset('storage/' . $story->cover) : asset('images/default-cover.jpg') }}')"></div>
                                <p class="card-title">{{ $story->title }}</p>
                            </div>
                        </a>
                    @empty
                        <p style="font-family: 'Italianno', cursive;">your favorties list is empty🙄</p>
                    @endforelse
                </div>
            </section>
            <section class="categories">
                <h2>Latest Stories</h2>
                <div class="card-grid">
                    @forelse ($stories as $story)
                        <a href="{{ route('stories.show', $story->id) }}" style="text-decoration: none">
                            <div class="card">
                                <div class="card-image"
                                    style="background-image: url('{{ $story->cover ? asset('storage/' . $story->cover) : asset('images/default-cover.jpg') }}')">
                                </div>
                                <p class="card-title">{{ $story->title }}</p>
                            </div>
                        </a>
                    @empty
                        <p style="font-family: 'Italianno', cursive;">No stories found.</p>
                    @endforelse
                </div>
            </section>
        </section>
        <aside class="sidebar">
            <section class="suggestions-for-you">
                <h3>Suggestions for you</h3>
                @forelse ($recentUsers as $user)
                    <div class="suggestion-item">
                        <a href="{{ route('profile.show', $user->id) }}" style="display: flex; align-items: center; text-decoration: none;">
                            <div class="user-avatar"
                                style="width: 40px; height: 40px; border-radius: 50%; background-size: cover; background-position: center;
                                       background-image: url('{{ $user?->avatar ? asset('storage/avatars/' . $user->avatar) : asset('images/default-avatar.jpg') }}')">
                            </div>
                            <div class="user-info" style="margin-left: 10px;margin-bottom:17px">
                                <p class="username" style="font-family: 'Italianno', cursive; margin: 0; color: #000;">
                                    {{ '@' . $user->username }}
                                </p>
                            </div>
                        </a>
                    </div>
                @empty
                    <p>No suggestions available.</p>
                @endforelse
            </section>
        </aside>
    </main>
@endsection
