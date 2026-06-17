<x-layouts::app :title="__('Dashboard')">

<div class="p-6">

@if($isAdmin)

    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-4xl font-bold">
                Admin Dashboard
            </h1>

            <p class="text-gray-500 mt-2">
                Manage tasks, categories and users.
            </p>
        </div>

        <div class="flex gap-3">

            <a href="{{ route('tasks.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                Tasks
            </a>

            <a href="{{ route('categories.index') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
                Categories
            </a>

        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <a href="{{ route('tasks.index') }}"
           class="bg-blue-600 text-white p-6 rounded-xl shadow hover:scale-105 transition block">

            <h2 class="text-lg">Total Tasks</h2>

            <p class="text-4xl font-bold mt-2">
                {{ $totalTasks }}
            </p>

        </a>

        <a href="{{ route('tasks.index', ['status' => 'Completed']) }}"
           class="bg-green-600 text-white p-6 rounded-xl shadow hover:scale-105 transition block">

            <h2 class="text-lg">Completed Tasks</h2>

            <p class="text-4xl font-bold mt-2">
                {{ $completedTasks }}
            </p>

        </a>

        <a href="{{ route('tasks.index', ['status' => 'Pending']) }}"
           class="bg-yellow-500 text-white p-6 rounded-xl shadow hover:scale-105 transition block">

            <h2 class="text-lg">Pending Tasks</h2>

            <p class="text-4xl font-bold mt-2">
                {{ $pendingTasks }}
            </p>

        </a>

        <a href="{{ route('categories.index') }}"
           class="bg-purple-600 text-white p-6 rounded-xl shadow hover:scale-105 transition block">

            <h2 class="text-lg">Total Categories</h2>

            <p class="text-4xl font-bold mt-2">
                {{ $totalCategories }}
            </p>

        </a>

        <div class="bg-red-600 text-white p-6 rounded-xl shadow">

            <h2 class="text-lg">Total Users</h2>

            <p class="text-4xl font-bold mt-2">
                {{ $totalUsers }}
            </p>

        </div>

    </div>

@else

    <div class="text-center mb-10">

        <h1 class="text-5xl font-bold mb-4">
            Welcome to Task Management System
        </h1>

        <p class="text-gray-500 text-lg mb-6">
            Organize and manage your personal tasks efficiently.
        </p>

        <a href="{{ route('tasks.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow text-lg">
            + Add New Task
        </a>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <a href="{{ route('tasks.index') }}"
           class="bg-blue-600 text-white p-6 rounded-xl shadow hover:scale-105 transition block">

            <h2 class="text-lg">My Tasks</h2>

            <p class="text-4xl font-bold mt-2">
                {{ $totalTasks }}
            </p>

        </a>

        <a href="{{ route('tasks.index', ['status' => 'Completed']) }}"
           class="bg-green-600 text-white p-6 rounded-xl shadow hover:scale-105 transition block">

            <h2 class="text-lg">My Completed Tasks</h2>

            <p class="text-4xl font-bold mt-2">
                {{ $completedTasks }}
            </p>

        </a>

        <a href="{{ route('tasks.index', ['status' => 'Pending']) }}"
           class="bg-yellow-500 text-white p-6 rounded-xl shadow hover:scale-105 transition block">

            <h2 class="text-lg">My Pending Tasks</h2>

            <p class="text-4xl font-bold mt-2">
                {{ $pendingTasks }}
            </p>

        </a>

    </div>

@endif

</div>

</x-layouts::app>