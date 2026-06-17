<x-layouts::app :title="__('Edit Task')">

<div class="p-6 max-w-3xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Edit Task
        </h1>

        <div class="flex gap-3">

            <a href="{{ route('dashboard') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                Dashboard
            </a>

            <a href="{{ route('tasks.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Tasks
            </a>

        </div>

    </div>

    <div class="bg-white dark:bg-neutral-900 rounded-lg shadow p-6">

        <form action="{{ route('tasks.update', $task) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Title
                </label>

                <input type="text"
                       name="title"
                       value="{{ $task->title }}"
                       class="w-full border rounded p-2 text-black">

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Description
                </label>

                <textarea name="description"
                          rows="4"
                          class="w-full border rounded p-2 text-black">{{ $task->description }}</textarea>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Status
                </label>

                <select name="status"
                        class="w-full border rounded p-2 text-black">

                    <option value="Pending"
                        {{ $task->status == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="Completed"
                        {{ $task->status == 'Completed' ? 'selected' : '' }}>
                        Completed
                    </option>

                </select>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Priority
                </label>

                <select name="priority"
                        class="w-full border rounded p-2 text-black">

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

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Due Date
                </label>

                <input type="date"
                       name="due_date"
                       value="{{ $task->due_date }}"
                       class="w-full border rounded p-2 text-black">

            </div>

            <div class="mb-6">

                <label class="block mb-2 font-semibold">
                    Category
                </label>

                <select name="category_id"
                        class="w-full border rounded p-2 text-black">

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            {{ $task->category_id == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Update Task
                </button>

                <a href="{{ route('tasks.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

</x-layouts::app>