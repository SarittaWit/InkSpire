@extends('layouts.app')

@section('title', 'Edit Story')

<head>
    <link rel="stylesheet" href="{{ asset('css/create_edit_story.css') }}">
</head>

@section('content')
<main class="create-edit-story-container">
    <div class="tabs">
        <div class="tab-item active" data-tab="edit">Edit</div>
    </div>

    <div class="tab-content-wrapper">
        <div id="edit" class="tab-pane active">
            <form action="{{ route('stories.update', $story->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <section class="story-inputs-section">

                    {{-- Cover upload --}}
                    <div class="cover-upload-box" id="coverPreviewBox" style="position: relative;">
                        <label for="cover" style="cursor: pointer;">
                            <i class="fas fa-plus"></i>
                            <span>Change cover</span>
                        </label>
                        <input type="file" name="cover" id="cover" accept="image/*" style="display: none;">
                        @if ($story->cover)
                            <img id="coverPreview" src="https://via.placeholder.com/300" alt="Cover Preview"
                                style="display: block; position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1; border-radius: 10px;" />
                        @else
                            <img id="coverPreview" src="#" alt="Cover Preview"
                                style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1; border-radius: 10px;" />
                        @endif

                    </div>

                    {{-- Title & Description --}}
                    <div class="story-details-inputs">
                        <div class="input-group">
                            <input type="text" name="title" placeholder="Story Title" value="{{ old('title', $story->title) }}" required>
                        </div>
                        <div class="input-group">
                            <textarea name="description" placeholder="Story description" required>{{ old('description', $story->description) }}</textarea>
                        </div>
                    </div>

                    {{-- Category --}}
                    <div class="input-group select-group">
                        <select name="category_id" required>
                            <option disabled selected>choose a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $story->category_id == $category->id ? 'selected' : '' }}>
                                    {{ ucfirst($category->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Draft or Publish --}}
                    <div class="status-buttons">
                        <button type="submit" name="status" value="drafts" class="status-btn draft-btn">Draft</button>
                        <button type="submit" name="status" value="public" class="status-btn published-btn">Publish</button>
                    </div>

                </section>

                {{-- Story content --}}
                <section class="part-creation-section">
                    <div class="writing-area">
                        <textarea name="content" placeholder="Tap here to start writing your story" required>{{ old('content', $story->content) }}</textarea>
                    </div>
                </section>
            </form>

        </div>
    </div>
</main>
@endsection

@section('Storyscripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.querySelector('form');
        let isSubmitted = false;
        form.addEventListener('submit', (e) => {
            if (isSubmitted) {
                e.preventDefault();
            }
            isSubmitted = true;
        });

        const coverInput = document.getElementById('cover');
        const previewImage = document.getElementById('coverPreview');

        coverInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImage.src = e.target.result;
                    previewImage.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });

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
