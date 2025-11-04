<?php

use App\Livewire\Auth\Login;
use App\Livewire\Movimentacao\MovimentacaoList;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoList;
use App\Livewire\Produto\ProdutoUpdate;
use App\Livewire\User\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('login', Login::class)->name('login')->middleware('guest'); // só pode acessar o login se não estiver logado;
Route::get('dashboard', Dashboard::class)->name('user.dashboard')->middleware('auth'); // só entra se estiver logado

Route::get('movimentacao/list', MovimentacaoList::class)->name('movimentacao.list')->middleware('auth');


Route::get('produto/list', ProdutoList::class)->name('produto.list')->middleware('auth');
Route::get('produto/create', ProdutoCreate::class)->name('produto.create')->middleware('auth');
Route::get('produto/edit', ProdutoUpdate::class)->name('produto.edit')->middleware('auth');