<div class="mt-5">
    @if (session()->has('message'))
        <div class="alert alert-succes alert-dimiss">{{ session('message') }}</div>
    @endif
    <form wire:submit.prevent='store'>
         <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" 
                wire:model='nome'>
            @error('nome')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="preco" class="form-label">Preço</label>
            <input type="text" class="form-control" id="preco" 
                wire:model='preco'>
            @error('preco')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="number" class="form-control" id="quantidade" wire:model='quantidade'>
            @error('quantidade')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
       
        <button type="submit" class="btn btn-primary">Cadastrar Produto</button>
         <a class="btn btn-secondary" href="{{ route('produto.index') }}">Cancelar</a></p>
    </form>
</div>
