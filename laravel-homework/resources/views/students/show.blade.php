<h1>{{ $student->surname }} {{ $student->name }}</h1>
<p>Группа: {{ $group->title }}</p>
<a href="{{ route('groups.show', $group) }}">Назад</a>
