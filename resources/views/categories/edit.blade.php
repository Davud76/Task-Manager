<x-layouts::app :title="__('Edit Category')">

<div class="p-6 max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold mb-6">
        Edit Category
    </h1>

    <div class="bg-white dark:bg-neutral-900 rounded-lg shadow p-6">

        <form action="{{ route('categories.update', $category) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Category Name
                </label>

                <input type="text"
                       name="name"
                       value="{{ $category->name }}"
                       class="w-full border rounded p-2 text-black">

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Description
                </label>

                <textarea name="description"
                          rows="4"
                          class="w-full border rounded p-2 text-black">{{ $category->description }}</textarea>

            </div>

            <div class="flex gap-2">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Update Category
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