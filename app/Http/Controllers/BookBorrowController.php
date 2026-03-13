<?php

namespace App\Http\Controllers;

use App\Models\BookBorrow;
use Illuminate\Http\Request;

class BookBorrowController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookBorrows = BookBorrow::all();
        return view('book_borrows.index', compact('bookBorrows'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('book_borrows.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'book_title' => 'required|string|max:255',
            'status' => 'required|in:borrowed,returned',
        ]);

        BookBorrow::create($validated);

        return redirect()->route('book_borrows.index')
            ->with('success', 'Book borrow record created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BookBorrow $bookBorrow)
    {
        return view('book_borrows.show', compact('bookBorrow'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BookBorrow $bookBorrow)
    {
        return view('book_borrows.edit', compact('bookBorrow'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BookBorrow $bookBorrow)
    {
        $validated = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'book_title' => 'required|string|max:255',
            'status' => 'required|in:borrowed,returned',
        ]);

        $bookBorrow->update($validated);

        return redirect()->route('book_borrows.index')
            ->with('success', 'Book borrow record updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BookBorrow $bookBorrow)
    {
        $bookBorrow->delete();

        return redirect()->route('book_borrows.index')
            ->with('success', 'Book borrow record deleted successfully!');
    }
}
