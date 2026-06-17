<x-layouts::app :title="__('Categories')">

<div class="p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Categories
        </h1>

        <div class="flex gap-3">

            <a href="{{ route('dashboard') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                Dashboard
            </a>

            <a href="{{ route('categories.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Add Category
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
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Description</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>

            </thead>

            <tbody>

                @foreach($categories as $category)

                <tr class="border-t border-gray-200 dark:border-neutral-700">

                    <td class="p-3">
                        {{ $category->id }}
                    </td>

                    <td class="p-3 font-semibold">
                        {{ $category->name }}
                    </td>

                    <td class="p-3">
                        {{ $category->description }}
                    </td>

                    <td class="p-3">

                        <div class="flex gap-2">

                            <a href="{{ route('categories.edit', $category) }}"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy', $category) }}"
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

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</x-layouts::app>