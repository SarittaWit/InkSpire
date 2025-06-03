@extends('layouts.app')

@section('title', 'Profile')
<head>
    <link rel="stylesheet" href="{{ asset('css/edit_profile.css') }}">
</head>
@section('content')
    <main class="edit-profile-container">
        <section class="edit-profile-form-section">
            <div class="profile-picture-upload">
                <div class="avatar-large"></div>
                <button class="edit-profile-avatar-btn">Edit Profil</button>
            </div>
            <div class="profile-input-fields">
                <div class="input-group">
                    <input type="text" placeholder="(UserName)" value="UserName">
                </div>
                <div class="input-group">
                    <textarea placeholder="(Bio)"></textarea>
                </div>
            </div>
            <button class="confirm-btn">Confirmer</button>
        </section>

        <section class="manage-stories-section">
            <div class="story-list-header">
                </div>
            <div class="story-list">
                <div class="story-item">
                    <span class="story-title">Title</span>
                    <span class="story-status">(Status)</span>
                    <div class="story-actions">
                        <i class="fas fa-pencil-alt"></i>
                        <i class="fas fa-comment-dots"></i>
                        <i class="fas fa-trash-alt"></i>
                    </div>
                </div>
                <div class="story-item">
                    <span class="story-title">Title</span>
                    <span class="story-status">(Status)</span>
                    <div class="story-actions">
                        <i class="fas fa-pencil-alt"></i>
                        <i class="fas fa-comment-dots"></i>
                        <i class="fas fa-trash-alt"></i>
                    </div>
                </div>
                <div class="story-item">
                    <span class="story-title">Title</span>
                    <span class="story-status">(Status)</span>
                    <div class="story-actions">
                        <i class="fas fa-pencil-alt"></i>
                        <i class="fas fa-comment-dots"></i>
                        <i class="fas fa-trash-alt"></i>
                    </div>
                </div>
                </div>
        </section>
    </main>
@endsection
