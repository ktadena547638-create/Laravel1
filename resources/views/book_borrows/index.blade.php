@extends('layouts.app')

@section('title', 'Book Borrow Log - All Records')

@section('content')
<div class="header">
    <h1>📖 Book Borrow Records</h1>
    <a href="{{ route('book_borrows.create') }}" class="btn btn-primary">+ Add New Record</a>
</div>

@if($bookBorrows->isEmpty())
    <div class="alert alert-info text-center py-5">
        <h5>No records found</h5>
        <p>Start by <a href="{{ route('book_borrows.create') }}">creating a new book borrow record</a></p>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Borrower Name</th>
                        <th>Book Title</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookBorrows as $record)
                        <tr>
                            <td><strong>#{{ $record->id }}</strong></td>
                            <td>{{ $record->borrower_name }}</td>
                            <td>{{ $record->book_title }}</td>
                            <td>
                                @if($record->status === 'borrowed')
                                    <span class="badge bg-warning text-dark">⏳ Borrowed</span>
                                @else
                                    <span class="badge bg-success">✓ Returned</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('book_borrows.edit', $record->id) }}" 
                                   class="btn btn-sm btn-outline-primary btn-action">
                                    Edit
                                </a>
                                <button class="btn btn-sm btn-outline-danger btn-action" 
                                        onclick="if(confirm('Are you sure you want to delete this record?')) { 
                                            document.getElementById('delete-form-{{ $record->id }}').submit(); 
                                        }">
                                    Delete
                                </button>
                                <form id="delete-form-{{ $record->id }}" 
                                      action="{{ route('book_borrows.destroy', $record->id) }}" 
                                      method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
