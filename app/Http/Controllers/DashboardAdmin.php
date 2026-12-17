<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Loan;

class DashboardAdmin extends Controller
{
    public function index()
    {
        $dataUser = Book::all();

        return view('dashboardAdmin', compact('dataUser'));
    }

    public function history()
    {
        $dataUser = Loan::all();
        return view('history', compact('dataUser'));
    }

    public function formIndex()
    {
        return view('formBlade');
    }

    public function store(Request $request)
    {
        $validatedBook = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'stock' => 'required|integer|min:1',
        ]);

        Book::create($validatedBook);

        return redirect('/dashboardAdmin');
    }

    public function formUpdate($id)
    {
        $data = Book::findOrFail($id);

        return view('formUpdate', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validatedBook = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'stock' => 'required|integer|min:1',
        ]);

        $idUser = Book::findOrFail($id);

        $idUser->update($validatedBook);

        return redirect('/dashboardAdmin');
    }

    public function destroy($id)
    {
        $data = Book::findOrFail($id);

        $data->delete();

        return redirect('dashboardAdmin');
    }
}
