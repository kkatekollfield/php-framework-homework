<h1>Создать группу</h1>
<form action="{{ route('groups.store') }}" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Название">
    <input type="date" name="start_from">
    <input type="checkbox" name="is_active" value="1">
    <button type="submit">Создать</button>
</form>
