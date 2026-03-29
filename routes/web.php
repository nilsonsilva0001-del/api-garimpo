<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Minha API profissional está online!";
});

Route::get('/garimpo', function () {
    return "Aqui vai ficar a lista dos meus garimpos profissionais!";
});

use App\Models\Garimpo;

Route::get('/teste-garimpo', function () {
    return Garimpo::all();
});

use App\Models\User;
use Illuminate\Support\Str;

Route::get('/vender', function () {
    $conta = strtolower(Str::random(6)); // Gera o código tipo 7gqt4f
    $senha = strtolower(Str::random(6)); // Gera a senha curta

    User::create([
        'name' => 'Cliente Nil',
        'username' => $conta,
        'email' => $conta . '@garimpo.com', 
        'password' => bcrypt($senha),
        'plain_password' => $senha, 
        'validade' => now()->addDays(31), // Vencimento em 31 dias
    ]);

    return "<h2>CONTA GERADA COM SUCESSO!</h2>" . 
           "<b>CONTA:</b> $conta <br>" . 
           "<b>SENHA:</b> $senha <br>" . 
           "<b>VALIDADE:</b> 31 dias";
});

// Essa rota cria a tela para você ver seus clientes
Route::get('/painel', function () {
    $usuarios = \App\Models\User::whereNotNull('username')->get();
    
    echo "<h1>Painel de Vendas - Garimpo</h1>";
    echo "<table border='1' style='width:100%; text-align:left;'>
            <tr>
                <th>Conta (Username)</th>
                <th>Senha</th>
                <th>Vencimento</th>
                <th>Status</th>
            </tr>";
    
    foreach ($usuarios as $u) {
        $status = now()->gt($u->validade) ? "<span style='color:red;'>EXPIRADO</span>" : "<span style='color:green;'>ATIVO</span>";
        echo "<tr>
                <td>{$u->username}</td>
                <td>{$u->plain_password}</td>
                <td>" . \Carbon\Carbon::parse($u->validade)->format('d/m/Y') . "</td>
                <td>$status</td>
              </tr>";
    }
    echo "</table>";
    echo "<br><a href='/vender'><button>GERAR NOVO ACESSO</button></a>";
});

// Rota para VOCÊ criar um Revendedor
Route::get('/criar-revendedor/{nome}', function ($nome) {
    $user = \App\Models\User::create([
        'name' => $nome,
        'username' => strtolower($nome),
        'email' => $nome . '@revenda.com',
        'password' => bcrypt('123456'),
        'tipo' => 'revendedor'
    ]);
    return "Revendedor $nome criado! Senha padrão: 123456";
});

// Painel que o Revendedor vai usar (Ele só vê os clientes DELE)
Route::get('/revenda/{id}', function ($id) {
    $clientes = \App\Models\User::where('dono_id', $id)->get();
    $revendedor = \App\Models\User::find($id);

    echo "<h1>Painel de Revenda: {$revendedor->name}</h1>";
    echo "<a href='/gerar-cliente/{$id}'><button>CRIAR NOVO ACESSO</button></a><br><br>";
    // ... aqui vai a tabela de clientes (aquela que fizemos antes)
});
