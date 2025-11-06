<div class="mt-5">
    @if (session()->has('successo'))
        <div class="alert alert-succes alert-dimiss">{{ session('successo') }}</div>
    @endif
    <form wire:submit.prevent="update">
         <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input type="text" class="form-control" id="name" 
                wire:model='name'>
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" 
                wire:model='email'>
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
       <div class="mb-3">
            <label for="password" class="form-label">Senha</label>
            <input type="password" class="form-control" id="password" wire:model='password'>
             @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
       
        <button type="submit" class="btn btn-primary">Editar Produto</button>
    </form>
</div>
