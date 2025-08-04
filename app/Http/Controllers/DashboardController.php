<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Venda;
use App\Models\Recebimento;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalClientes = Cliente::count();

        $totalVendas = Venda::sum('valor_total');

        $totalRecebido = Recebimento::sum('valor_recebido');

        $valorPendente = $totalVendas - $totalRecebido;

        return view('dashboard', compact('totalClientes', 'totalVendas', 'totalRecebido', 'valorPendente'));
    }
}
