<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BairroController extends Controller
{
    public function topBairros() {
        $dados = DB::table('reports') //acessa a tabela do bd
            ->select('bairro', DB::raw('COUNT(*) as total')) //seleciona coluna bairro, conta quantos registros tem e chama o resultado de total
            ->groupBy('bairro') //agrupa todas os registros que são do mesmo bairro
            ->orderByDesc('total')//ordena os bairros com mais denuncias para o com menos
            ->limit(10) // impoe o limite dos 10 bairros com mais denuncias
            ->get(); //executa a consulta no bd

        // Extrai labels e values para o Chart.js
        $labels = $dados->pluck('bairro'); //pega os valores da coluna bairro (os nomes) e transforma em array, esse valor esse usado como label na blade
        $values = $dados->pluck('total'); // pega a quantidade de registros armazenada em total(numero de denuncias) e transforma em array, valor q vai ser usado na blade

        return view('dashboard', compact('labels', 'values'));
    } // retorna a view
}
