<?php

namespace App\Http\Controllers;

use App\Models\Navigation;
use App\Models\Page;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
public function create()
    {
        $pages = Page::all();
        return view('admin.navigation.create', compact('pages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'page_id' => 'required|exists:pages,id',
        ]);

        Navigation::create([
        'label' => $request->label,
        'page_id' => $request->page_id,
        ]);

        return redirect()->back()->with('success', 'Navigacijski element je kreiran!');
    }
    public function index()
{
    $navigations = \App\Models\Navigation::with('page')->get();
    
    return view('admin.navigation.index', compact('navigations'));
}
}