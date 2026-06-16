<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>

<h1>Edit Task</h1>

<form action="{{ route('tasks.update', $task) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Title</label>
    <br>
    <input type="text"
           name="title"
           value="{{ $task->title }}">
    <br><br>

    <label>Description</label>
    <br>
    <textarea name="description">{{ $task->description }}</textarea>
    <br><br>

    <label>Status</label>
    <br>

    <select name="status">

        <option value="Pending"
            {{ $task->status == 'Pending' ? 'selected' : '' }}>
            Pending
        </option>

        <option value="Completed"
            {{ $task->status == 'Completed' ? 'selected' : '' }}>
            Completed
        </option>

    </select>

    <br><br>

    <label>Priority</label>
    <br>

    <select name="priority">

        <option value="Low"
            {{ $task->priority == 'Low' ? 'selected' : '' }}>
            Low
        </option>

        <option value="Medium"
            {{ $task->priority == 'Medium' ? 'selected' : '' }}>
            Medium
        </option>

        <option value="High"
            {{ $task->priority == 'High' ? 'selected' : '' }}>
            High
        </option>

    </select>

    <br><br>

    <label>Due Date</label>
    <br>

    <input type="date"
           name="due_date"
           value="{{ $task->due_date }}">

    <br><br>

    <label>Category</label>
    <br>

    <select name="category_id">

        @foreach($categories as $category)

            <option value="{{ $category->id }}"
                {{ $task->category_id == $category->id ? 'selected' : '' }}>

                {{ $category->name }}

            </option>

        @endforeach

    </select>

    <br><br>

    <button type="submit">
        Update Task
    </button>

</form>

<br>

<a href="{{ route('tasks.index') }}">
    Back
</a>

</body>
</html>