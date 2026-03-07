<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use App\Models\TarefaCategoria;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tarefas = Tarefa::with('categoria')->latest()->get();
        return view('tarefas.index', compact('tarefas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = TarefaCategoria::all();
        return view('tarefas.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:80'],
            'descricao' => ['nullable', 'string'],
            'status' => ['required', 'in:pendente,fazendo,finalizado'],
            'tarefa_categoria_id' => ['nullable', 'exists:tarefas_categorias,id'],
        ]);

        Tarefa::create($dados);

        return redirect()->route('tarefas.index')->with('ok', 'Tarefa criada!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tarefa $tarefa)
    {
        $tarefa->load('categoria');
        return view('tarefas.show', compact('tarefa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tarefa $tarefa)
    {
        $categorias = TarefaCategoria::all();
        return view('tarefas.edit', compact('tarefa', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tarefa $tarefa)
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:80'],
            'descricao' => ['nullable', 'string'],
            'status' => ['required', 'in:pendente,fazendo,finalizada'],
            'tarefa_categoria_id' => ['nullable', 'exists:tarefas_categorias,id'],
        ]);

        $tarefa->update($dados);

        return redirect()->route('tarefas.index')->with('ok', 'Tarefa atualizada!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarefa $tarefa)
    {
        $tarefa->delete();
        return redirect()->route('tarefas.index')->with('ok', 'Tarefa removida!');
    }
}
