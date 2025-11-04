<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Bem-vindo(a), {{ $user->nome ?? 'Usuário' }}!</h2>
        <button wire:click="logout" class="btn btn-outline-danger">Sair</button>
    </div>

    <div class="row justify-content-center">
        {{-- Card: Lista de Produtos --}}
        <div class="col-md-5 mb-4">
            <div class="card shadow text-center p-4">
                <div class="card-body">
                    <h4 class="card-title mb-3">📦 Lista de Produtos</h4>
                    <p class="card-text">Visualize e gerencie todos os produtos cadastrados.</p>
                    <a href="{{ route('produto.list') }}" class="btn btn-primary w-100">Acessar</a>
                </div>
            </div>
        </div>

        {{-- Card: Gestão de Estoque --}}
        <div class="col-md-5 mb-4">
            <div class="card shadow text-center p-4">
                <div class="card-body">
                    <h4 class="card-title mb-3">📊 Gestão de Estoque</h4>
                    <p class="card-text">Controle o estoque de entrada e saída de produtos.</p>
                    <a href="{{ route('movimentacao.list') }}" class="btn btn-success w-100">Acessar</a>
                </div>
            </div>
        </div>
    </div>
</div>
