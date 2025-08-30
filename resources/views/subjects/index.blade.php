<h1>All Subjects</h1>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Level</th>
            <th>Chapters Count</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($subjects as $subject)
        <tr>
            <td>{{ $subject->name }}</td>
            <td>{{ $subject->chapters_count }}</td>
            <td>{{ $subject->school }}</td>
            <td>
                <form action="{{ route('subjects.delete', $subject->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>