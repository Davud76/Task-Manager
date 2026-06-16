<!DOCTYPE html>
<html>
<head>
    <title>Tasks</title>
</head>
<body>

<h1>Tasks</h1>

<a href="{{ route('tasks.create') }}">
    Add Task
</a>

<hr>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Status</th>
        <th>Priority</th>
        <th>User</th>
        <th>Actions</th>
    </tr>

    @foreach($tasks as $task)

    <tr>
        <td>{{ $task->id }}</td>

        <td>{{ $task->title }}</td>

        <td>{{ $task->category->name }}</td>

        <td>{{ $task->status }}</td>

        <td>{{ $task->priority }}</td>

        <td>{{ $task->user->name }}</td>

        <td>

            <a href="{{ route('tasks.edit', $task) }}">
                Edit
            </a>

            <form action="{{ route('tasks.destroy', $task) }}"
                  method="POST"
                  style="display:inline;">

                @csrf
                @method('DELETE')

                <button type="submit">
                    Delete
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

</body>
</html>