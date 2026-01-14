<h1>Upload Document</h1>
<form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label for="title">Title:</label>
    <input type="text" name="title" id="title" required>
    <br>
    <label for="description">Description:</label>
    <textarea name="description" id="description"></textarea>
    <br>
    <label for="file">File:</label>
    <input type="file" name="file" id="file" required>
    <br>
    <button type="submit">Upload</button>
</form>
