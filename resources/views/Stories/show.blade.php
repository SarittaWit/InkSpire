@extends('layouts.app')

@section('title', 'Story')

<head>
    <link rel="stylesheet" href="{{ asset('css/story_detail.css') }}">
</head>

@section('content')
    <main class="story-detail-container">
        <div class="tabs">
            <div class="tab-item active" data-tab="details">Details</div>
        </div>

        <div class="tab-content-wrapper">
            <div id="details" class="tab-pane active">
                <div class="details-layout">
                    <!-- صورة الغلاف -->
                    @php
                        $coverPath = $story->cover ? asset('storage/covers/' . $story->cover) : asset('images/default-cover.jpg');
                    @endphp

                    <div class="story-cover-image" style="background-image: url('{{ $story->cover ? asset('storage/' . $story->cover) : asset('images/default-cover.jpg') }}')"></div>

                    <div class="story-info">
                        <h2 class="story-title">{{ $story->title }}</h2>
                        <p class="story-status">{{ ucfirst($story->status) }}</p>
                        <p class="story-categories">{{ $story->category->name ?? 'No Category' }}</p>

                        <div class="story-stats">
                            <div class="stat-box">
                                <i class="fas fa-star yellow-star"></i>
                                <span class="stat-value">{{ $averageRating ?? 'N/A' }}/10</span>
                                <span class="stat-label">nb person rating</span>
                            </div>
                            <div class="stat-box">
                                <i class="fas fa-star purple-star"></i>
                                <span class="stat-value">{{ $userRating ?? 'N/A' }}/10</span>
                                <span class="stat-label">Your rating</span>
                            </div>
                            <div class="stat-box">
                                <i class="fas fa-bookmark"></i>
                                <span class="stat-value">{{ $story->saved_count ?? 0 }}</span>
                                <span class="stat-label">Saved</span>
                            </div>
                            <div class="stat-box">
                                <i class="fas fa-comment-dots"></i>
                                <span class="stat-value">{{ $story->comments_count ?? 0 }}</span>
                                <span class="stat-label">nb commenter</span>
                            </div>
                        </div>
                    </div>

                    <div class="story-description-card">
                        <h3>Description</h3>
                        <p>{!! $story->content !!}</p>
                        <div class="story-meta-data">
                            <div class="meta-item">
                                <span class="meta-label">Date publication</span>
                                <span class="meta-value">{{ $story->created_at->format('Y-m-d') }}</span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Date Fin</span>
                                <span class="meta-value">{{ $story->updated_at->format('Y-m-d') }}</span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Author</span>
                                <span class="meta-value">{{ $story->user->username }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="suggestions-section">
                    <h2>Suggestions</h2>
                    <div class="suggestions-grid">
                        @foreach($suggestedStories as $suggested)
                            <div class="card">
                                <a href="{{ route('stories.show', $suggested->id) }}">
                                    <div class="card-image"
                                         style="background-image: url('{{ $suggested->cover ? asset('storage/covers/' . $suggested->cover) : asset('images/default-cover.jpg') }}')">
                                    </div>
                                    <p class="card-title">{{ $suggested->title }}</p>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection

@section('StoryIndexscripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabItems = document.querySelectorAll('.tabs .tab-item');
            const tabPanes = document.querySelectorAll('.tab-content-wrapper .tab-pane');

            tabItems.forEach(item => {
                item.addEventListener('click', () => {
                    tabItems.forEach(t => t.classList.remove('active'));
                    tabPanes.forEach(p => p.classList.remove('active'));

                    item.classList.add('active');

                    const targetTabId = item.getAttribute('data-tab');
                    const targetPane = document.getElementById(targetTabId);

                    if (targetPane) {
                        targetPane.classList.add('active');
                    }
                });
            });
        });
    </script>
@endsection
