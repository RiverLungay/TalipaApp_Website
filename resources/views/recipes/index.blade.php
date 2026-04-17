<x-userLayout>
    <div class="p-6">

        <h1 class="text-2xl font-bold mb-4">My Recipes</h1>

        <!-- Success / Error Messages -->
        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-2 mb-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-200 text-red-800 p-2 mb-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <!-- Search Form -->
        <form action="{{ route('recipes.search') }}" method="GET" class="mb-4 flex gap-2">
            <input type="text" name="query" placeholder="Search recipes..." 
                   value="{{ request('query') }}"
                   class="flex-1 p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300">
            <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                Search
            </button>
        </form>

        <!-- Recipes Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded">
                <thead class="bg-green-50">
                    <tr>
                        <th class="px-4 py-2 border-b">ID</th>
                        <th class="px-4 py-2 border-b">Title</th>
                        <th class="px-4 py-2 border-b">Recipe</th>
                        <th class="px-4 py-2 border-b">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recipes as $recipe)
                        <tr class="hover:bg-green-50">
                            <td class="px-4 py-2 border-b">{{ $recipe->id }}</td>
                            <td class="px-4 py-2 border-b">{{ $recipe->title ?? '-' }}</td>
                            <td class="px-4 py-2 border-b">{{ \Illuminate\Support\Str::limit($recipe->recipe, 50) }}</td>
                            <td class="px-4 py-2 border-b flex gap-2">

                                <!-- Edit Form -->
                                <form action="{{ route('recipes.update', $recipe->id) }}" method="POST" class="inline-flex gap-1 items-center">
                                    @csrf
                                    <input type="text" name="title" value="{{ $recipe->title }}" placeholder="Title"
                                           class="border px-2 py-1 rounded">
                                    <input type="text" name="recipe" value="{{ $recipe->recipe }}" placeholder="Recipe"
                                           class="border px-2 py-1 rounded">
                                    <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">
                                        Update
                                    </button>
                                </form>

                                <!-- Delete Form -->
                                <form action="{{ route('recipes.delete', $recipe->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-center text-gray-500">
                                No recipes found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-userLayout>
