<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>
</head>
<body>

<h1>Create Task</h1>

<form action="{{ route('tasks.store') }}" method="POST">

    @csrf

    <label>Title</label>
    <br>
    <input type="text" name="title">
    <br><br>

    <label>Description</label>
    <br>
    <textarea name="description"></textarea>
    <br><br>

    <label>Status</label>
    <br>
    <select name="status">
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
    </select>
    <br><br>

    <label>Priority</label>
    <br>
    <select name="priority">
        <option value="Low">Low</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
    </select>
    <br><br>

    <label>Due Date</label>
    <br>
    <input type="date" name="due_date">
    <br><br>

    <label>Category</label>
    <br>
    <select name="category_id">

        @foreach($categories as $category)

            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>

        @endforeach

    </select>

    <br><br>

    <button type="submit">
        Save Task
    </button>

</form>

<br>

<a href="{{ route('tasks.index') }}">
    Back
</a>

</body>
</html>