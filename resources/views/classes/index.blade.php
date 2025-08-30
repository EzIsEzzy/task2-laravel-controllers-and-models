<h1>All Classes</h1>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Students Count</th>
            <th>School</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($classes as $class)
        <tr>
            <td>{{ $class->name }}</td>
            <td>{{ $class->students_count }}</td>
            <td>{{ $class->school }}</td>
            <td>
                <form action="{{ route('classes.delete', $class->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>