<?php

namespace App\Http\Controllers;

use App\Models\Profissional;
use App\Http\Requests\StoreProfissionalRequest;
use App\Http\Requests\UpdateProfissionalRequest;

class ProfissionalController extends Controller
{
    public function index() { return Profissional::latest()->paginate(10); }

    public function store(StoreProfissionalRequest $request)
    {
        $prof = Profissional::create($request->validated());
        return response()->json($prof, 201);
    }

    public function show(Profissional $profissional) { return $profissional; }

    public function update(UpdateProfissionalRequest $request, Profissional $profissional)
    {
        $profissional->update($request->validated());
        return $profissional;
    }

    public function destroy(Profissional $profissional)
    {
        $profissional->delete();
        return response()->noContent();
    }
}
