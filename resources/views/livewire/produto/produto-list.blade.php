<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Lista de Produtos</h4>


        </div>
        <a href="{{ route('produto.create') }}" class="btn btn-primary"> ➕ Novo Produto</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            @if (session()->has('success'))
                <div class="alert alert-dismissable alert-success fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="alert alert-dismissable alert-danger fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row mb-3">
                <div class="input-group mb-3">
                    <span class="input-group-text bg-white"></span>
                    <input type="text" wire:model.live="search" class="form-control border-start-0"
                        placeholder="Buscar produtos...">
                </div>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Quantidade mínima</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produtos as $produto)
                        <tr>
                            <th>{{ $produto->id }}</th>
                            <th>{{ $produto->nome }}</th>
                            <th>{{ $produto->descricao }}</th>
                            <th>{{ $produto->preco }}</th>
                            <th>{{ $produto->quantidade }}</th>
                            <th>{{ $produto->quantidade_minima }}</th>
                            <th>
                                <a href="{{ route('produto.edit', $produto->id) }}"
                                    class="btn btn-sm btn-outline-success me-1" data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <button wire:click="excluir({{ $produto->id }})"
                                    class="btn btn-sm btn-outline-danger me-1"
                                    wire:confirm="Tem certeza?">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </th>

                        </tr>
                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted">Nenhum ambiente encontrado.</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>



    </div>

</div>

</div>
