<h1>Группы</h1>
<a href="{{ route('groups.create') }}">Создать группу</a>
<ul>
    @foreach($groups as $group)
        <li><a href="{{ route('groups.show', $group) }}">{{ $group->title }}</a></li>
    @endforeach
</ul>
