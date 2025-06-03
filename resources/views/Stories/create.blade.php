@extends('layouts.app')

@section('title', 'Accueil')
<head>
    <link rel="stylesheet" href="{{ asset('css/create_edit_story.css') }}">
</head>

@section('content')
<main class="create-edit-story-container">
    <div class="tabs">
        <div class="tab-item active" data-tab="create">Create</div>
    </div>

    <div class="tab-content-wrapper">
        <div id="create" class="tab-pane active">
            <section class="story-inputs-section">
                <div class="cover-upload-box">
                    <i class="fas fa-plus"></i>
                    <span>Add a cover</span>
                </div>
                <div class="story-details-inputs">
                    <div class="input-group">
                        <input type="text" placeholder="Story Title">
                    </div>
                    <div class="input-group">
                        <textarea placeholder="Story description"></textarea>
                    </div>
                </div>
                <div class="input-group select-group">
                    <select name="category" required>
                        <option value="" disabled selected>choose a gategory</option>
                        <option value="romance">Romantic</option>
                        <option value="drama">Drama</option>
                        <option value="fantasy">Fantasy</option>
                        <option value="thriller">Horor</option>
                        <!-- أضف المزيد من التصنيفات حسب الحاجة -->
                    </select>
                </div>

                <div class="status-buttons">
                    <button class="status-btn draft-btn">Drafts</button>
                    <button class="status-btn published-btn">Published</button>
                </div>
            </section>

            <section class="part-creation-section">
                <div class="writing-area">
                    <textarea placeholder="Tap here to start writing your story"></textarea>
                </div>
            </section>
        </div>
    </div>
</main>
@endsection

@section('Storyscripts')
<script>
    // JavaScript for tab switching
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
