<x-layouts::app :title="__('Create Category')">

<div class="p-6 max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold mb-6">
        Create Category
    </h1>

    <div class="bg-white dark:bg-neutral-900 rounded-lg shadow p-6">

        <form action="{{ route('categories.store') }}" method="POST">

            @csrf

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Category Name
                </label>

                <input type="text"
                       name="name"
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

            <div class="flex gap-2">

                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Save Category
                </button>

                <a href="{{ route('categories.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                    Back
                </a>

            </div>

        </form>

    </div>

</div>

</x-layouts::app>