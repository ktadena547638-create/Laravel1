@extends('layouts.app')

@section('title', 'Edit Book Borrow Record')

@section('content')
<div class="header">
    <h1>✏️ Edit Book Borrow Record</h1>
    <a href="{{ route('book_borrows.index') }}" class="btn btn-secondary">← Back to Records</a>
</div>

<div class="form-section">
    <form action="{{ route('book_borrows.update', $bookBorrow->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="borrower_name" class="form-label">
                <strong>Borrower Name <span class="text-danger">*</span></strong>
            </label>
            <input type="text" 
                   class="form-control @error('borrower_name') is-invalid @enderror" 
                   id="borrower_name" 
                   name="borrower_name" 
                   value="{{ old('borrower_name', $bookBorrow->borrower_name) }}"
                   placeholder="Enter borrower's full name"
                   required>
            @error('borrower_name')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="book_title" class="form-label">
                <strong>Book Title <span class="text-danger">*</span></strong>
            </label>
            <input type="text" 
                   class="form-control @error('book_title') is-invalid @enderror" 
                   id="book_title" 
                   name="book_title" 
                   value="{{ old('book_title', $bookBorrow->book_title) }}"
                   placeholder="Enter book title"
                   required>
            @error('book_title')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">
                <strong>Status <span class="text-danger">*</span></strong>
            </label>
            <select class="form-select @error('status') is-invalid @enderror" 
                    id="status" 
                    name="status" 
                    required>
                <option value="">-- Select Status --</option>
                <option value="borrowed" {{ old('status', $bookBorrow->status) === 'borrowed' ? 'selected' : '' }}>
                    ⏳ Borrowed
                </option>
                <option value="returned" {{ old('status', $bookBorrow->status) === 'returned' ? 'selected' : '' }}>
                    ✓ Returned
                </option>
            </select>
            @error('status')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary btn-lg">
                ✓ Update Record
            </button>
            <a href="{{ route('book_borrows.index') }}" class="btn btn-light btn-lg">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
