@extends('layouts.app')

@section('title', 'Accueil')
<head>
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
</head>
@section('content')
    <main class="profile-container">
        <section class="user-info-section">
            <div class="avatar-large" style="background-image: url('{{ $user->avatar ? asset('storage/avatars/' . $user->avatar) : asset('images/default-avatar.jpg') }}')"></div>

            <div class="user-details">
                <div class="username-row">
                    <h2 class="profile-username">{{ $user->username }}</h2>
                    <button class="edit-profile-btn" style="{{'width: 100px;'}}"><a href="{{url('/profile/edit')}}" style="text-decoration: none">Edit profile</a></button>
                </div>
                <div class="stats-row">
                    <div class="stat-item">
                        <span class="stat-value">{{ count($stories) }}</span>
                        <span class="stat-label">Stories</span>
                    </div>
                </div>
            </div>
            <div class="bio-section">
                <h3>Bio</h3>
                <pre>
                    <p>{{ $user->bio ?? 'No bio available.' }}</p>
                </pre>
                </div>
        </section>

        <section class="profile-content-section">
            <div class="tabs">
                <div class="tab-item active" data-tab="my-stories">
                    <i class="fas fa-feather-alt"></i> My Stories
                </div>
                <div class="tab-item" data-tab="saved">
                    <i class="fas fa-bookmark"></i> Saved
                </div>
            </div>

            <div class="tab-content-wrapper">
                <div id="my-stories" class="tab-pane active">
                    <div class="card-grid">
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
                </div>

                <div id="saved" class="tab-pane">
                    <div class="card-grid">
                        <div class="card">
                            <div class="card-image"></div>
                            <p class="card-title">Saved Item 1</p>
                        </div>
                        <div class="card">
                            <div class="card-image"></div>
                            <p class="card-title">Saved Item 2</p>
                        </div>
                        <div class="card">
                            <div class="card-image"></div>
                            <p class="card-title">Saved Item 3</p>
                        </div>
                        <div class="card">
                            <div class="card-image"></div>
                            <p class="card-title">Saved Item 4</p>
                        </div>
                        <div class="card">
                            <div class="card-image"></div>
                            <p class="card-title">Saved Item 5</p>
                        </div>
                        </div>
                </div>
            </div>
        </section>
    </main>
@endsection
    @section('profilscripts')
        <script>
            // JavaScript for tab switching
            document.addEventListener('DOMContentLoaded', () => {
                const tabItems = document.querySelectorAll('.tab-item');
                const tabPanes = document.querySelectorAll('.tab-pane');

                tabItems.forEach(item => {
                    item.addEventListener('click', () => {
                        // Remove 'active' from all tab items and panes
                        tabItems.forEach(t => t.classList.remove('active'));
                        tabPanes.forEach(p => p.classList.remove('active'));

                        // Add 'active' to the clicked tab item
                        item.classList.add('active');

                        // Get the data-tab attribute to find the corresponding tab pane
                        const targetTabId = item.getAttribute('data-tab');
                        const targetPane = document.getElementById(targetTabId);

                        // Add 'active' to the corresponding tab pane
                        if (targetPane) {
                            targetPane.classList.add('active');
                        }
                    });
                });
            });
        </script>
