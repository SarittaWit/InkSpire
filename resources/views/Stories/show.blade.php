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
                    <div class="story-cover-image"></div>
                    <div class="story-info">
                        <h2 class="story-title">Title</h2>
                        <p class="story-status">Jour de Publier</p>
                        <p class="story-categories">Categorie</p>
                        <div class="story-stats">
                            <div class="stat-box">
                                <i class="fas fa-star yellow-star"></i>
                                <span class="stat-value">N°/10</span>
                                <span class="stat-label">nb person rating</span>
                            </div>
                            <div class="stat-box">
                                <i class="fas fa-star purple-star"></i>
                                <span class="stat-value">N°/10</span>
                                <span class="stat-label">Your rating</span>
                            </div>
                            <div class="stat-box">
                                <i class="fas fa-bookmark"></i>
                                <span class="stat-value">Saved</span>
                                <span class="stat-label">Stats</span>
                            </div>
                            <div class="stat-box">
                                <i class="fas fa-comment-dots"></i>
                                <span class="stat-value">Commented</span>
                                <span class="stat-label">nb commenter</span>
                            </div>
                        </div>
                    </div>
                    <div class="story-description-card">
                        <h3>(Description)</h3>
                        <div class="story-meta-data">
                            <div class="meta-item">
                                <span class="meta-label">Date publication</span>
                                <span class="meta-value">YYYY-MM-DD</span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Date Fin</span>
                                <span class="meta-value">YYYY-MM-DD</span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Author</span>
                                <span class="meta-value">UserName</span>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="suggestions-section">
                    <h2>Suggestions</h2>
                    <div class="suggestions-grid">
                        <div class="card">
                            <div class="card-image"></div>
                            <p class="card-title">Title</p>
                        </div>
                        <div class="card">
                            <div class="card-image"></div>
                            <p class="card-title">Title</p>
                        </div>
                        <div class="card">
                            <div class="card-image"></div>
                            <p class="card-title">Title</p>
                        </div>
                        <div class="card">
                            <div class="card-image"></div>
                            <p class="card-title">Title</p>
                        </div>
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
