@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <main class="container">
        <section class="main-content">
            <section class="your-reading">
                <h2>Your Reading</h2>
                <div class="card-grid">
                    <div class="card">
                        <div class="card-image"></div>
                        <p class="card-title">Part N°</p>
                    </div>
                    <div class="card">
                        <div class="card-image"></div>
                        <p class="card-title">Part N°</p>
                    </div>
                    <div class="card">
                        <div class="card-image"></div>
                        <p class="card-title">Part N°</p>
                    </div>
                    <div class="card">
                        <div class="card-image"></div>
                        <p class="card-title">Part N°</p>
                    </div>
                    <div class="card">
                        <div class="card-image"></div>
                        <p class="card-title">Part N°</p>
                    </div>
                </div>
            </section>

            <section class="categories">
                <h2>Categories</h2>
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
                </div>
            </section>
        </section>

        <aside class="sidebar">
            <section class="trending-stories">
                <h3>Trending Stories</h3>
                <div class="trending-grid">
                    <div class="trending-item"></div>
                    <div class="trending-item"></div>
                    <div class="trending-item"></div>
                    <div class="trending-item"></div>
                </div>
            </section>

            <section class="suggestions-for-you">
                <h3>Suggestions for you</h3>
                <div class="suggestion-item">
                    <div class="user-avatar"></div>
                    <div class="user-info">
                        <p class="username">User Name</p>
                        <p class="name">name</p>
                    </div>
                </div>
                <div class="suggestion-item">
                    <div class="user-avatar"></div>
                    <div class="user-info">
                        <p class="username">User Name</p>
                        <p class="name">name</p>
                    </div>
                </div>
                <div class="suggestion-item">
                    <div class="user-avatar"></div>
                    <div class="user-info">
                        <p class="username">User Name</p>
                        <p class="name">name</p>
                    </div>
                </div>
            </section>
        </aside>
    </main>
@endsection
