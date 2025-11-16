<table>
    <thead>
        <tr>
            <th>first_name</th>
            <th>last_name</th>
            <th>phone</th>
            <th>email</th>
            <th>address</th>
            <th>notes</th>
        </tr>
    </thead>
    <tbody>
    @foreach($customers as $c)
        <tr>
            <td>{{ $c->first_name }}</td>
            <td>{{ $c->last_name }}</td>
            <td>{{ $c->phone }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->address }}</td>
            <td>{{ $c->notes }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

