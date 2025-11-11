<div>
    <div class="mb-3">
        <input type="text" wire:model.live='search' class="form-control">
    </div>
    <a class="btn btn-secondary" href="{{ route('dashboard') }}">Voltar</a></p>

    <div class="mt-5">
        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>nome</th>
                            <th>quantidade</th>
                            <th>preço</th>
                            <th>ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produtos as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->nome }}</td>
                                <td>{{ $p->quantidade }}</td>
                                <td>{{ $p->preco }}</td>
                                <td>
                                    <a href="{{route('produto.edit', $p->id)}}" class="btn btn-info">Editar</a>
                                    <button wire:click='delete({{ $p->id }})'
                                        class="btn btn-danger">Excluir</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
