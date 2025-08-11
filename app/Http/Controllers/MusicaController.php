<?php

namespace App\Http\Controllers;

use App\Models\Musica;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\MusicaRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class MusicaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $musicas = Musica::paginate();

        return view('musica.index', compact('musicas'))
            ->with('i', ($request->input('page', 1) - 1) * $musicas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $musica = new Musica();

        return view('musica.create', compact('musica'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MusicaRequest $request): RedirectResponse
    {
        Musica::create($request->validated());

        return Redirect::route('musicas.index')
            ->with('success', 'Musica created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $musica = Musica::find($id);

        return view('musica.show', compact('musica'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $musica = Musica::find($id);

        return view('musica.edit', compact('musica'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MusicaRequest $request, Musica $musica): RedirectResponse
    {
        $musica->update($request->validated());

        return Redirect::route('musicas.index')
            ->with('success', 'Musica updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Musica::find($id)->delete();

        return Redirect::route('musicas.index')
            ->with('success', 'Musica deleted successfully');
    }
}
