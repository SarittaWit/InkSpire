@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <main class="container">
        <section class="main-content">
            <section class="your-reading">
                <h2>Your Reading</h2>
                <div class="card-grid">
                    @forelse ($favoriteStories as $story)
                        <div class="card">
                            <a href="{{ route('stories.show', $story->id) }}">
                                <div class="card-image" style="background-image: url('{{ $story->cover_image ?? 'default.jpg' }}')"></div>
                                <p class="card-title">{{ $story->title }}</p>
                            </a>
                        </div>
                    @empty
                        <p style="font-family: 'Italianno', cursive;">your favorties list is empty🙄</p>
                    @endforelse
                </div>
            </section>
            <section class="categories">
                <h2>Latest Stories</h2>
                <div class="card-grid">
                    @forelse ($stories as $story)
                        <div class="card">
                            <a href="{{ route('stories.show', $story->id) }}">
                                <div class="card-image" style="background-image: url('{{ $story->cover_image ?? 'default.jpg' }}')"></div>
                                <p class="card-title">{{ $story->title }}</p>
                                <p class="card-meta">{{ $story->author->name }} - {{ $story->category->name }}</p>
                            </a>
                        </div>
                    @empty
                        <p style="font-family: 'Italianno', cursive;">No stories found.</p>
                    @endforelse
                </div>
            </section>

        <aside class="sidebar">
            <section class="trending-stories">
                <h3>Trending Stories</h3>
                <div class="trending-grid">
                    @foreach ($stories->sortByDesc('evaluations_count')->take(3) as $story)
                        <div class="trending-item">
                            <a href="{{ route('stories.show', $story->id) }}">
                                <div class="card-image" style="background-image: url('{{ $story->cover_image ?? 'default.jpg' }}')"></div>
                                <p class="card-title">{{ $story->title }}</p>
                                <p class="card-meta">{{ $story->author->name }} - {{ $story->category->name }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
            <section class="suggestions-for-you">
                <h3>Suggestions for you</h3>
                @forelse ($recentUsers as $user)
                    <div class="suggestion-item">
                        <div class="user-avatar" style="background-image: url('{{ $user?->avatar ? asset('storage/avatars/' . $user->avatar) : asset('images/default-avatar.jpg') }}')"></div>
                        <div class="user-info">
                            <p class="username" style="font-family: 'Italianno', cursive;">{{'@'.$user->username }}</p>
                        </div>
                    </div>
                @empty
                    <p>No suggestions available.</p>
                @endforelse
            </section>
        </aside>
    </main>
@endsection
