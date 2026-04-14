<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h4>Listagem de Produtos</h4>
            <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">Voltar ao Início</a>
        </div>
        <div class="card-body">
            
            <div class="mb-4">
                <input type="text" wire:model.live="busca" class="form-control" placeholder="Digite o nome do produto para buscar...">
            </div>

            <div class="mb-3 text-end">
                <a href="{{ route('produtos.create') }}" class="btn btn-success">+ Novo Produto</a>
            </div>

            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Quantidade</th>
                        <th>Estoque Mínimo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produtos as $produto)
                        <tr>
                            <td>{{ $produto->id_produto }}</td>
                            <td>{{ $produto->nome }}</td>
                            <td>{{ $produto->quantidade }}</td>
                            <td>{{ $produto->estoque_minimo }}</td>
                            <td>
                                <a href="{{ route('produtos.edit', $produto->id_produto) }}" class="btn btn-warning btn-sm">Editar</a>
                                
                                <button onclick="confirm('Tem certeza?') || event.stopImmediatePropagation()" 
                                        wire:click="excluir({{ $produto->id_produto }})" 
                                        class="btn btn-danger btn-sm">Excluir</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Nenhum produto encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>