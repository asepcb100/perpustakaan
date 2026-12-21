<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberBookController extends Controller
{
    public function index(Request $request)
    {
        $q = (string) $request->query('q', '');

        $books = Book::query()
            ->with(['category', 'publisher'])
            ->whereNotNull('file_url')
            ->where('file_url', '!=', '')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('title', 'like', '%'.$q.'%')
                        ->orWhere('author', 'like', '%'.$q.'%');
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('member.books.index', compact('books', 'q'));
    }

    public function show(string $id)
    {
        $book = Book::query()
            ->with(['category', 'publisher', 'shelf'])
            ->where(function ($q) use ($id) {
                $q->where('id', $id)->orWhere('slug', $id);
            })
            ->firstOrFail();

        if (empty($book->file_url)) {
            abort(404);
        }

        $member = Auth::guard('member')->user();
        $history = null;
        if ($member) {
            $history = ReadingHistory::query()
                ->where('member_id', $member->id)
                ->where('book_id', $book->id)
                ->first();
        }

        return view('member.books.show', compact('book', 'history'));
    }

    public function read(string $id)
    {
        $book = Book::query()
            ->with(['category', 'publisher'])
            ->where(function ($q) use ($id) {
                $q->where('id', $id)->orWhere('slug', $id);
            })
            ->firstOrFail();

        if (empty($book->file_url)) {
            abort(404);
        }

        $this->recordReading($book);

        return view('member.books.read', compact('book'));
    }

    private function recordReading(Book $book): void
    {
        $member = Auth::guard('member')->user();

        if (! $member) {
            return;
        }

        $history = ReadingHistory::query()->firstOrCreate(
            ['member_id' => $member->id, 'book_id' => $book->id],
            ['started_at' => now(), 'last_read_at' => now(), 'source' => 'web']
        );

        if (! $history->started_at) {
            $history->started_at = now();
        }

        $history->last_read_at = now();
        $history->save();
    }
}
