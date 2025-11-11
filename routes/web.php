<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Estoque;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\User\UserCreate;
use App\Livewire\User\UserEdit;
use App\Livewire\User\UserIndex;
use Illuminate\Support\Facades\Route;

Route::get('/login', Login::class)->name('login');

Route::get('/dashboard', Dashboard::class)->middleware('auth')->name('dashboard');

Route::get('/user/create', UserCreate::class)->name('user.create');

Route::get('/user/index', UserIndex::class)->middleware('auth')->name('user.index');

Route::get('/user/{id}/edit', UserEdit::class)->middleware('auth')->name('user.edit');

Route::get('/produto/create', ProdutoCreate::class)->middleware('auth')->name('produto.create');

Route::get('/produto/index', ProdutoIndex::class)->middleware('auth')->name('produto.index');

Route::get('/produto/{id}/edit', ProdutoEdit::class)->middleware('auth')->name('produto.edit');

Route::get('/estoque', Estoque::class)->name('estoque')->middleware('auth');