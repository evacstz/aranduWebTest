<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncidenciaController extends Controller
{
    public function incidencias() {
        $dados = DB::table('reports')
        ->select('tipo', DB::raw('COUNT(*) as total'))
        ->groupBy('tipo')
        ->get();

        $totalGeral = $dados->sum('total');

        $percentuais = $dados->map(function ($item) use ($totalGeral) {
            $item->percentual = round(($item->total / $totalGeral) * 100, 2);

            if ($item->tipo === 'queimada') {
                $item->tipo_nome = 'Queimada';
            } else {
                $item->tipo_nome = 'Foco de Lixo';
            }

            return $item;
        });

        return view('incidencias', [
            'dados' => $percentuais
        ]);
    }
}
