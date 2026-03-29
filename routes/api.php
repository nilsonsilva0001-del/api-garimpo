<?php

use App\Models\Garimpo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// 1. Rota para listar os 100 garimpos no navegador ou APK
Route::get('/garimpos', function () {
    return Garimpo::all();
});

// 2. Rota de Login (Onde o usuário usa o e-mail e senha)
Route::post('/login', function (Request $request) {
    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['erro' => 'Dados de login inválidos'], 401);
    }

    // Gera a chave (token) para o celular ficar logado
    return response()->json([
        'token' => $user->createToken('celular')->plainTextToken,
        'usuario' => $user->name
    ]);
});

# Inicializa o rastreio de arquivos
git init

# Adiciona todos os seus arquivos (Laravel, rotas, etc) para o pacote
git add .

# Dá um nome para essa "versão" do seu trabalho
git commit -m "Primeiro backup do meu sistema Garimpo"

# Conecta o seu PC com o cofre que você criou no site
git remote add origin https://github.com/nilsonsilva0001/api-garimpo.git

# Envia tudo para as nuvens
git push -u origin master