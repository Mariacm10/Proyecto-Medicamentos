<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\MedicamentoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class MedicamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $medicamentos = Medicamento::paginate();

        return view('medicamento.index', compact('medicamentos'))
            ->with('i', ($request->input('page', 1) - 1) * $medicamentos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $medicamento = new Medicamento();

        return view('medicamento.create', compact('medicamento'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MedicamentoRequest $request): RedirectResponse
    {
        Medicamento::create($request->validated());

        return Redirect::route('medicamentos.index')
            ->with('success', 'Medicamento created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $medicamento = Medicamento::find($id);

        return view('medicamento.show', compact('medicamento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $medicamento = Medicamento::find($id);

        return view('medicamento.edit', compact('medicamento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MedicamentoRequest $request, Medicamento $medicamento): RedirectResponse
    {
        $medicamento->update($request->validated());

        return Redirect::route('medicamentos.index')
            ->with('success', 'Medicamento updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Medicamento::find($id)->delete();

        return Redirect::route('medicamentos.index')
            ->with('success', 'Medicamento deleted successfully');
    }
}
