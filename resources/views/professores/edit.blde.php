<h1>Editar Professor</h1>

<form action="{{ route('professores.update', $professor->id) }}" method="POST">
    @csrf
    @method('PUT')
    Nome: <input type="text" name="nome" value="{{ $professor->nome }}"><br>
    Email: <input type="email" name="email" value="{{ $professor->email }}"><br>
    Registro: <input type="text" name="registro" value="{{ $professor->registro }}"><br>
    Telefone: <input type="text" name="telefone" value="{{ $professor->telefone }}"><br>
    <button type="submit">Atualizar</button>
</form>
