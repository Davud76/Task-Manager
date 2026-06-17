<x-layouts::app :title="__('Tasks')">

<div class="p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Tasks
        </h1>

        <div class="flex gap-3">

            <a href="{{ route('dashboard') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                Dashboard
            </a>

            @if(auth()->user()->isAdmin())
            <a href="{{ route('categories.index') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Categories
            </a>
            @endif

            <a href="{{ route('tasks.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Add Task
            </a>

        </div>

    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-neutral-900 rounded-lg shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-200 dark:bg-neutral-800">

                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Title</th>
                    <th class="p-3 text-left">Category</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Priority</th>
                    <th class="p-3 text-left">User</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>

            </thead>

            <tbody>

                @foreach($tasks as $task)

                <tr class="border-t border-gray-200 dark:border-neutral-700">

                    <td class="p-3">
                        {{ $task->id }}
                    </td>

                    <td class="p-3 font-semibold">
                        {{ $task->title }}
                    </td>

                    <td class="p-3">
                        {{ $task->category->name }}
                    </td>

                    <td class="p-3">

                        @if($task->status == 'Completed')

                            <span class="bg-green-600 text-white px-3 py-1 rounded">
                                Completed
                            </span>

                        @else

                            <span class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Pending
                            </span>

                        @endif

                    </td>

                    <td class="p-3">

                        @if($task->priority == 'High')

                            <span class="bg-red-600 text-white px-3 py-1 rounded">
                                High
                            </span>

                        @elseif($task->priority == 'Medium')

                            <span class="bg-orange-500 text-white px-3 py-1 rounded">
                                Medium
                            </span>

                        @else

                            <span class="bg-blue-600 text-white px-3 py-1 rounded">
                                Low
                            </span>

                        @endif

                    </td>

                    <td class="p-3">
                        {{ $task->user->name }}
                    </td>

                    <td class="p-3">

                        <div class="flex gap-2">

                            <a href="{{ route('tasks.edit', $task) }}"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            <form action="{{ route('tasks.destroy', $task) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>


                <tr>
    <td colspan="7" class="p-4 bg-gray-50 dark:bg-neutral-800">

        <h3 class="font-bold mb-2">
            Comments
        </h3>

        @forelse($task->comments as $comment)

            <div class="mb-2 p-2 bg-white dark:bg-neutral-700 rounded">

                <strong>{{ $comment->user->name }}</strong>

                <p>{{ $comment->comment }}</p>

            </div>

        @empty

            <p>No comments yet.</p>

        @endforelse

        <form action="{{ route('comments.store', $task) }}"
              method="POST"
              class="mt-3">

            @csrf

            <textarea
                name="comment"
                rows="2"
                class="w-full border rounded p-2 text-black"
                placeholder="Write a comment..."></textarea>

            <button type="submit"
                    class="mt-2 bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded">
                Add Comment
            </button>

        </form>

    </td>
</tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</x-layouts::app>