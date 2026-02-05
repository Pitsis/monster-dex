<?php

namespace App\Http\Controllers;

use App\Models\Monster;
use Illuminate\View\View;

class MonsterController extends Controller
{
    public function index(): View
    {
        // Fetch all monsters from the database
        $monsters = Monster::all();

        // Pass them to a view called 'monsters.index'
        return view('monsters.index', compact('monsters'));
    }
}