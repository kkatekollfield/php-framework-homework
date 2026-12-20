<h1>Добавить студента в {{ $group->title }}</h1>
<form action="{{ route('groups.students.store', $group) }}" method="POST">
    @csrf
    <input type="text" name="surname" placeholder="Фамилия">
    <input type="text" name="name" placeholder="Имя">
    <button type="submit">Создать</button>
</form>
