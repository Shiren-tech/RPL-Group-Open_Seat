@extends('layout.app')

@section('title', 'Create Activity - OpenSeat')

@push('styles')
<style>
    .create-wrapper {
        max-width: 760px;
        margin: 20px auto 40px;
        background: #FFFFFF;
        border: 1px solid #E2E9DC;
        border-radius: 18px;
        padding: 36px;
    }
    .create-header {
        margin-bottom: 28px;
    }
    .create-header h1 {
        font-size: 30px;
        margin: 8px 0 6px;
    }
    .create-header p {
        color: #718071;
        font-size: 14px;
    }
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 14px 15px;
        border: 1px solid #DCE6D6;
        border-radius: 8px;
        background: #FFFFFF;
        color: #244B35;
        font-size: 13px;
        font-family: inherit;
        outline: none;
        transition: 0.3s;
    }
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #568B55;
        box-shadow: 0 0 0 3px rgba(86, 139, 85, 0.1);
    }
    .field-error {
        color: #A33B3B;
        font-size: 12px;
        margin-top: 6px;
    }
    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-top: 26px;
    }
    .secondary-button {
        display: inline-block;
        padding: 14px 22px;
        border-radius: 8px;
        background: #EAF1E4;
        color: #244B35;
        font-size: 13px;
        font-weight: 700;
    }
    @media (max-width: 640px) {
        .create-wrapper { padding: 24px 20px; }
        .form-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <section class="create-wrapper">
        <div class="create-header">
            <span class="eyebrow">HOST AN ADVENTURE</span>
            <h1>Create New Activity</h1>
            <p>Share your upcoming activity so others in the OpenSeat community can join.</p>
        </div>

        <form action="{{ route('activities.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="title">Activity Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="e.g. Sunrise Hike at Mount Papandayan"
                    value="{{ old('title') }}"
                    required
                >
                @error('title')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="">Select category</option>
                        @foreach (['Hiking', 'Camping', 'Travelling', 'Picnic', 'Photography', 'Sports', 'Cooking', 'Music', 'Gaming'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        placeholder="e.g. Garut, West Java"
                        value="{{ old('location') }}"
                        required
                    >
                    @error('location')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="date">Date</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="{{ old('date') }}"
                        required
                    >
                    @error('date')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="time">Time</label>
                    <input
                        type="time"
                        id="time"
                        name="time"
                        value="{{ old('time') }}"
                        required
                    >
                    @error('time')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Describe what participants will do, what to bring, and the meeting point..."
                    required
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="benefits">Benefits</label>
                    <input
                        type="text"
                        id="benefits"
                        name="benefits"
                        placeholder="e.g. New friends, guided trail, snacks"
                        value="{{ old('benefits') }}"
                        required
                    >
                    @error('benefits')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="contact_person">Contact Person</label>
                    <input
                        type="text"
                        id="contact_person"
                        name="contact_person"
                        placeholder="e.g. @username or +62 812..."
                        value="{{ old('contact_person') }}"
                        required
                    >
                    @error('contact_person')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="attachment">Attachment (Optional — JPG, PNG, PDF, DOCX, max 2MB)</label>
                <input
                    type="file"
                    id="attachment"
                    name="attachment"
                    accept=".jpg,.jpeg,.png,.pdf,.docx"
                >
                @error('attachment')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('activities.index') }}" class="secondary-button">← Back to Activities</a>
                <button type="submit" class="primary-button">Publish Activity</button>
            </div>
        </form>
    </section>
@endsection
