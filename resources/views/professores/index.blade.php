<h1>Lista de Professores</h1>

<a href="{{ route('professores.create') }}">Novo Professor</a>

<ul>
    @foreach($professores as $professor)
        <li>
            {{ $professor->nome }} - {{ $professor->email }}
            <a href="{{ route('professores.edit', $professor->id) }}">Editar</a>
            <form action="{{ route('professores.destroy', $professor->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Excluir</button>
            </form>
        </li>
    @endforeach
</ul>
