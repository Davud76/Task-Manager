<x-layouts::app :title="__('Create Task')">

<div class="p-6 max-w-3xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Create Task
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

        <form action="{{ route('tasks.store') }}" method="POST">

            @csrf

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Title
                </label>

                <input type="text"
                       name="title"
                       class="w-full border rounded p-2 text-black">

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Description
                </label>

                <textarea name="description"
                          rows="4"
                          class="w-full border rounded p-2 text-black"></textarea>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Status
                </label>

                <select name="status"
                        class="w-full border rounded p-2 text-black">

                    <option value="Pending">
                        Pending
                    </option>

                    <option value="Completed">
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

                    <option value="Low">
                        Low
                    </option>

                    <option value="Medium">
                        Medium
                    </option>

                    <option value="High">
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
                       class="w-full border rounded p-2 text-black">

            </div>

            <div class="mb-6">

                <label class="block mb-2 font-semibold">
                    Category
                </label>

                <select name="category_id"
                        class="w-full border rounded p-2 text-black">

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="flex gap-3">

                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Save Task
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