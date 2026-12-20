<h1>{{ $group->title }}</h1>
<p>Дата начала: {{ $group->start_from }}</p>
<p>Активна: {{ $group->is_active ? 'Да' : 'Нет' }}</p>
<a href="{{ route('groups.students.create', $group) }}">Добавить студента</a>
<ul>
    @foreach($group->students as $student)
        <li><a href="{{ route('groups.students.show', [$group, $student]) }}">{{ $student->surname }} {{ $student->name }}</a></li>
    @endforeach
</ul>
<a href="{{ route('groups.index') }}">Назад</a>
