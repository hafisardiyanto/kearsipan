<h1>Document List</h1>
<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Created By</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($documents as $document)
        <tr>
            <td>{{ $document->title }}</td>
            <td>{{ $document->description }}</td>
            <td>{{ $document->created_by }}</td>
            <td><a href="{{ asset($document->file_path) }}" target="_blank">View</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
