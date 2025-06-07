@extends('layouts.app')

@section('title', 'Profile')

<head>
    <link rel="stylesheet" href="{{ asset('css/edit_profile.css') }}">
    <!-- Cropper CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />

    <!-- Cropper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

</head>

@section('content')
    <main class="edit-profile-container">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="edit-profile-form-section">
            @csrf
            @method('PUT')

            <div class="profile-picture-upload">
                <div class="avatar-large" style="background-image: url('{{ Auth::user()->avatar ? asset('storage/avatars/' . Auth::user()->avatar) : asset('images/default-avatar.jpg') }}')">
                </div>
                <label class="edit-profile-avatar-btn">
                    Edit Profile Picture
                    <input type="file" name="avatar" accept="image/*" style="display: none;">
                </label>
            </div>

            <div class="profile-input-fields">
                <div class="input-group">
                    <input type="text" name="username" placeholder="UserName" value="{{ old('username', Auth::user()->username) }}">
                </div>
                <div class="input-group">
                    <pre>
                        <textarea name="bio" placeholder="Bio">{{ old('bio', Auth::user()->bio) }}</textarea>
                    </pre>
                </div>
            </div>

            <button type="submit" class="confirm-btn">Confirmer</button>
        </form>

        <section class="manage-stories-section">
            <div class="story-list-header">
                <h3>Your Stories</h3>
            </div>
            <div class="story-list">
                @forelse ($allStories as $story)
                    <div class="story-item">
                        <span class="story-title">{{ $story->title }}</span>
                        <span class="story-status">({{ ucfirst($story->status) }})</span>
                        <div class="story-actions">
                            <a href="{{ route('stories.edit', $story->id) }}">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <i class="fas fa-comment-dots"></i>
                            <i class="fas fa-trash-alt" data-id="{{ $story->id }}"></i>
                        </div>
                    </div>
                @empty
                    <p>You have not written any stories yet.</p>
                @endforelse
            </div>
        </section>
        <!-- Modal ديال التعليقات -->
        <div id="commentsModal" class="comments-modal-overlay" style="display: none;">
            <div class="comments-modal-content">
                <span class="close-comments-modal">&times;</span>
                <h3>Comments</h3>
                <div id="commentsList">
                    <p>Loading comments...</p>
                </div>
            </div>
        </div>

    </main>
@endsection
    @section('editProfilscripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const avatarInput = document.querySelector('input[name="avatar"]');
                const avatarPreview = document.querySelector('.avatar-large');

                if (avatarInput && avatarPreview) {
                    avatarInput.addEventListener('change', function (e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function (event) {
                                avatarPreview.style.backgroundImage = `url(${event.target.result})`;
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                }
            });


            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.fa-trash-alt').forEach(icon => {
                    icon.addEventListener('click', function () {
                        const storyId = this.getAttribute('data-id');
                        if (confirm('Are you sure you want to delete this story?')) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = "{{ url('/stories') }}/" + storyId;

                            const csrf = document.createElement('input');
                            csrf.type = 'hidden';
                            csrf.name = '_token';
                            csrf.value = '{{ csrf_token() }}';

                            const method = document.createElement('input');
                            method.type = 'hidden';
                            method.name = '_method';
                            method.value = 'DELETE';

                            form.appendChild(csrf);
                            form.appendChild(method);

                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            });


            document.addEventListener('DOMContentLoaded', function () {
                const commentIcons = document.querySelectorAll('.fa-comment-dots');
                const commentsModal = document.getElementById('commentsModal');
                const commentsList = document.getElementById('commentsList');
                const closeModalBtn = document.querySelector('.close-comments-modal');

                commentIcons.forEach(icon => {
                    icon.addEventListener('click', function () {
                        const storyId = this.closest('.story-item').querySelector('.fa-trash-alt').getAttribute('data-id');

                        // عرض المودال
                        commentsModal.style.display = 'flex';

                        // جلب التعليقات عبر AJAX
                        fetch(`/stories/${storyId}/comments`)
                            .then(response => response.json())
                            .then(data => {
                                commentsList.innerHTML = '';
                                if (data.length === 0) {
                                    commentsList.innerHTML = '<p>No comments yet.</p>';
                                } else {
                                    data.forEach(comment => {
                                        const div = document.createElement('div');
                                        div.classList.add('comment-item');
                                        div.innerHTML = `<strong>${comment.user}:</strong> ${comment.content}`;
                                        commentsList.appendChild(div);
                                    });
                                }
                            });
                    });
                });

                // إغلاق المودال
                closeModalBtn.addEventListener('click', () => {
                    commentsModal.style.display = 'none';
                });

                // إغلاق عند الضغط خارج المحتوى
                window.addEventListener('click', function (e) {
                    if (e.target === commentsModal) {
                        commentsModal.style.display = 'none';
                    }
                });
            });
        </script>
