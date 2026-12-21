<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReadingHistoryController extends Controller
{
    public function index()
    {
        $member = Auth::guard('member')->user();
        $histories = ReadingHistory::query()
            ->with('book.category')
            ->where('member_id', $member->id)
            ->latest('last_read_at')
            ->paginate(20);

        return view('member.history.index', compact('histories'));
    }

    public function start(Request $request, string $bookId)
    {
        $member = Auth::guard('member')->user();
        $book = Book::query()->findOrFail($bookId);

        if (empty($book->file_url)) {
            return back()->with('error', 'Buku ini belum memiliki file bacaan online.');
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

        return redirect()->route('member.books.read', $book->id);
    }
}
