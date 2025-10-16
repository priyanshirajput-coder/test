<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Blogs') }}
        </h2>
    </x-slot>

    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">All Blogs</h1>
               <div class="bg-white p-4 rounded shadow mb-6">
            <h2 class="text-lg font-semibold mb-4">Create New Blog</h2>
            <form id="create-blog-form" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 font-medium">Title</label>
                        <input type="text" name="title" class="border px-3 py-2 w-full rounded" required>
                    </div>
                    <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" placeholder="Description" required
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>
                    <div>
                        <label class="block mb-1 font-medium">Category</label>
                        <select name="category_id" id="category" class="border px-3 py-2 w-full rounded" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                     <div>
                        <label for="subcategory" class="block text-sm font-medium text-gray-700">Subcategory</label>
                        <select name="subcategory_id" id="subcategory" required
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select Subcategory</option>
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Image (optional)</label>
                        <input type="file" name="image" accept="image/*" class="border px-3 py-2 w-full rounded">
                    </div>
                </div>

                <button type="submit" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Create Blog
                </button>
            </form>
        </div>
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table id="blogs-table" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thumbnail</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subcategory</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($blogs as $blog)
                        <tr>
                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">{{ $blog->id }}</td>
                            <td class="px-4 py-2 whitespace-nowrap">
                                @if ($blog->image_path)
                                    <img src="{{ asset('storage/' . $blog->image_path) }}" alt="Thumbnail"
                                        class="w-16 h-12 object-cover rounded border border-gray-300">
                                @else
                                    <span class="text-gray-400 text-sm">No Image</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $blog->title }}</td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $blog->category->name ?? 'N/A' }}</td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $blog->subcategory->name ?? 'N/A' }}</td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $blog->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-2 text-sm text-gray-700">
                                <a href="{{ route('blogs.edit', $blog->id) }}" class="text-blue-600 hover:underline mr-2">Edit</a>
                                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="delete-form" data-id="{{ $blog->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Initialize DataTable -->
     <script>
    $('#category').on('change', function () {
        var categoryId = $(this).val();
        if (categoryId) {
            $.ajax({
                url: '/get-subcategories/' + categoryId,
                type: 'GET',
                success: function (data) {
                    $('#subcategory').empty();
                    $('#subcategory').append('<option value="">Select Subcategory</option>');
                    $.each(data, function (key, subcat) {
                        $('#subcategory').append('<option value="' + subcat.id + '">' + subcat.name + '</option>');
                    });
                }
            });
        } else {
            $('#subcategory').empty();
            $('#subcategory').append('<option value="">Select Subcategory</option>');
        }
    });
</script>
<script>
    $(document).ready(function () {
        $('#create-blog-form').on('submit', function (e) {
            e.preventDefault();

            let form = $(this)[0];
            let formData = new FormData(form);

            $.ajax({
                url: "{{ route('blogs.store') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        alert(response.message);

                        // Optional: Reset the form
                        form.reset();

                        // Optional: Reload the DataTable (if using)
                        if ($.fn.DataTable.isDataTable('#blogs-table')) {
                            $('#blogs-table').DataTable().ajax.reload();
                        }
                    }
                },
                error: function (xhr) {
                    let errors = xhr.responseJSON.errors;
                    if (errors) {
                        let messages = Object.values(errors).flat().join('\n');
                        alert(messages);
                    } else {
                        alert('An unexpected error occurred.');
                    }
                }
            });
        });
    });
</script>

    <script>
    $(document).ready(function () {
        const table = $('#blogs-table').DataTable({
            responsive: true,
             processing: true,
    serverSide: true,
    ajax: '{{ route("blogs.index.data") }}',
            order: [[0, 'desc']],
        });

        // AJAX delete
        $('#blogs-table').on('submit', '.delete-form', function (e) {
            e.preventDefault();

            if (!confirm('Delete this blog?')) return;

            const form = $(this);
            const actionUrl = form.attr('action');
            const row = form.closest('tr');

            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        // Remove the row from the DataTable
                        table.row(row).remove().draw();
                        alert(response.message);
                    } else {
                        alert('Failed to delete the blog.');
                    }
                },
                error: function () {
                    alert('An error occurred while deleting the blog.');
                }
            });
        });
    });
</script>

</x-app-layout>
