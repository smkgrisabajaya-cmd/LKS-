<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function loan(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|integer|exists:books,id'
        ]);

        $user = $request->user();

        try {
            DB::transaction(function () use ($validated, $user) {

                $book = Book::where('id', $validated['book_id'])->lockForUpdate()->firstOrFail();

                if ($book->stock <= 0) {
                    throw new Exception('Maaf,stok buku habis');
                }

                $user->loanUsers()->create([
                    'book_id' => $book->id,
                    'borrow_date' => now()->toDateString(),
                    'return_date' => null,
                    'status' => 'borrowed',
                ]);

                $book->decrement('stock');
            });
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }

        return back()->with('Berhasil Pinjam');
    }
}