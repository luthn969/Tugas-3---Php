<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // Menampilkan semua data author
    public function index()
    {
        return response()->json(Author::all());
    }

    // Menyimpan data author baru
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:authors',
        ]);

        $author = Author::create([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return response()->json($author, 201);
    }
}
