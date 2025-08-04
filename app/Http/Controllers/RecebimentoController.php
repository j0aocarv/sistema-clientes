<?php

namespace App\Http\Controllers;

use App\Models\Recebimento;
use App\Models\Venda;
use Illuminate\Http\Request;

class RecebimentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // só usuários logados
    }

    public function index(Request $request)
    {
        // Filtros opcionais por cliente ou data
        $query = Recebimento::query()->with('venda.cliente');

        if ($request->filled('cliente_id')) {
            $query->whereHas('venda.cliente', function($q) use ($request) {
                $q->where('id', $request->cliente_id);
            });
        }

        if ($request->filled('data_inicio')) {
            $query->whereDate('data_recebimento', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('data_recebimento', '<=', $request->data_fim);
        }

        $recebimentos = $query->paginate(10);

        $clientes = \App\Models\Cliente::all();

        return view('recebimentos.index', compact('recebimentos', 'clientes'));
    }

    public function create()
    {
        $vendas = Venda::with('cliente')->get();
        return view('recebimentos.create', compact('vendas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venda_id' => 'required|exists:vendas,id',
            'data_recebimento' => 'required|date',
            'valor_recebido' => 'required|numeric|min:0',
        ]);

        Recebimento::create($request->all());

        return redirect()->route('recebimentos.index')->with('success', 'Recebimento registrado com sucesso!');
    }

    public function edit(Recebimento $recebimento)
    {
        $vendas = Venda::with('cliente')->get();
        return view('recebimentos.edit', compact('recebimento', 'vendas'));
    }

    public function update(Request $request, Recebimento $recebimento)
    {
        $request->validate([
            'venda_id' => 'required|exists:vendas,id',
            'data_recebimento' => 'required|date',
            'valor_recebido' => 'required|numeric|min:0',
        ]);

        $recebimento->update($request->all());

        return redirect()->route('recebimentos.index')->with('success', 'Recebimento atualizado com sucesso!');
    }

    public function destroy(Recebimento $recebimento)
    {
        $recebimento->delete();

        return redirect()->route('recebimentos.index')->with('success', 'Recebimento excluído com sucesso!');
    }
}
