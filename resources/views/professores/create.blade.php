<h1>Cadastrar Professor</h1>

<form action="{{ route('professores.store') }}" method="POST">
    @csrf
    Nome: <input type="text" name="nome"><br>
    Email: <input type="email" name="email"><br>
    Registro: <input type="text" name="registro"><br>
    Telefone: <input type="text" name="telefone"><br>
    <button type="submit">Salvar</button>
</form>
