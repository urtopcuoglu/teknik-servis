<table>
    <thead>
        <tr>
            <th>name</th>
            <th>company</th>
            <th>position</th>
            <th>phone</th>
            <th>email</th>
            <th>type</th>
            <th>tags</th>
            <th>notes</th>
        </tr>
    </thead>
    <tbody>
    @foreach($contacts as $c)
        <tr>
            <td>{{ $c->name }}</td>
            <td>{{ $c->company }}</td>
            <td>{{ $c->position }}</td>
            <td>{{ $c->phone }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->type }}</td>
            <td>{{ $c->tags }}</td>
            <td>{{ $c->notes }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

