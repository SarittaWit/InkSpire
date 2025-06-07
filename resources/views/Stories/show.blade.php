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
                            {{-- <div class="stat-box">
                                <i class="fas fa-star yellow-star"></i>
                                <span class="stat-value">{{ $averageRating ?? 'N/A' }}/10</span>
                                <span class="stat-label">nb person rating</span>
                            </div>
                            <div class="stat-box">
                                <i class="fas fa-star purple-star"></i>
                                <span class="stat-value">{{ $userRating ?? 'N/A' }}/10</span>
                                <span class="stat-label">Your rating</span>
                            </div> --}}
                            <div class="stat-box" id="favouriteBox" style="cursor: pointer;">
                                <i class="fas fa-bookmark"></i>
                                <span class="stat-value" id="favouriteCount">
                                    @auth
                                        {{ auth()->user()->favorites->contains($story->id) ? 'Saved' : 'Save it' }}
                                    @else
                                        Save it
                                    @endauth
                                </span>
                            </div>

                            <div class="stat-box">
                                <i class="fas fa-comment-dots"></i>
                                <span class="stat-value">{{ $commentCount = $story->comments()->count(); }}</span>


                                {{-- <span class="stat-label">nb commenter</span> --}}
                            </div>
                        </div>
                    </div>

                    <div class="story-description-card">
                        <h3>Description</h3>
                        <p>{!! $story->description !!}</p>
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
        <!-- Modal Overlay -->
        <div id="storyContentModal" class="modal-overlay" style="display: none;">
            <div class="modal-content">
                <button class="modal-close">&times;</button>
                <h1 id="modalTitle"></h1>
                <div id="modalContent"></div>
            </div>
        </div>
        <!-- Comments Modal -->
        <div id="commentsModal" class="modal-overlay" style="display: none;">
            <div class="modal-content comments-modal-content">
                <button class="modal-close">&times;</button>

                <h2>Comments</h2>

                <div id="commentsList">
                    @foreach ($story->comments as $comment)
                        <div class="comment-item">
                            <strong>{{ $comment->user->username }}</strong>
                            <p>{{ $comment->content }}</p>
                            <span class="comment-date">{{ $comment->created_at->diffForHumans() }}</span>

                            @if(auth()->check() && auth()->id() === $comment->user_id)
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-comment-btn" onclick="return confirm('Are you sure you want to delete this comment?')">🗑</button>
                                </form>
                            @endif
                        </div>
                    @endforeach

                </div>

                @auth
                <form id="commentForm" method="POST" action="{{ route('comments.store', $story->id) }}">
                    @csrf
                    <textarea name="content" rows="3" required placeholder="Add your comment..." class="comment-input"></textarea>
                    <button type="submit" class="comment-submit-btn">Post Comment</button>
                </form>
                @endauth
            </div>
        </div>

    </main>
@endsection

@section('StoryIndexscripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // التبويبات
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
        
            // مودال القصة
            const coverImage = document.querySelector('.story-cover-image');
            const modal = document.getElementById('storyContentModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalContent = document.getElementById('modalContent');
            const modalCloseBtn = modal.querySelector('.modal-close');
        
            coverImage.addEventListener('click', () => {
                modalTitle.textContent = @json($story->title);
                modalContent.innerHTML = @json($story->content);
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
        
            modalCloseBtn.addEventListener('click', () => {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            });
        
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        
            // حفظ/إلغاء حفظ القصة
            const favouriteBox = document.getElementById('favouriteBox');
            const favouriteCount = document.getElementById('favouriteCount');
        
            favouriteBox.addEventListener('click', () => {
                fetch("{{ route('stories.favourite', $story->id) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    if (favouriteCount.textContent.trim() === 'Save it') {
                        favouriteCount.textContent = 'Saved';
                    } else {
                        favouriteCount.textContent = 'Save it';
                    }
                })
                .catch(() => alert('Failed to update favourite'));
            });
        
            // مودال التعليقات
            const commentsModal = document.getElementById('commentsModal');
            const commentIconBox = document.querySelector('.stat-box i.fa-comment-dots').parentElement;
            const closeCommentsBtn = commentsModal.querySelector('.modal-close');
        
            commentIconBox.addEventListener('click', () => {
                commentsModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
        
            closeCommentsBtn.addEventListener('click', () => {
                commentsModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            });
        
            commentsModal.addEventListener('click', (e) => {
                if (e.target === commentsModal) {
                    commentsModal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        });
    </script>
@endsection
