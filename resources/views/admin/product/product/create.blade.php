@extends('layouts.app')

@section('title', 'Product Create')

@section('content')
    <!-- Page Header -->
    <div class="flex items-center justify-between px-4 py-2 border-b border-gray-200 bg-white">
        <h1 class="text-sm font-semibold text-gray-800">Create Product</h1>
        <a href="{{ route('product.index') }}"
           class="inline-flex items-center text-[11px] font-medium text-gray-700 hover:text-gray-900 border border-gray-300 px-2 py-1 rounded-md bg-gray-50 hover:bg-gray-100 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow-sm mt-3">
        <div class="px-4 py-2 border-b border-gray-200">
            <h2 class="text-xs font-semibold text-gray-800">Product Create</h2>
        </div>

        <div class="p-4">
            <form id="product-form" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <!-- Name -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Product Name</label>
                        <input type="text" name="name" id="name"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Product Name" required>
                    </div>

                    <!-- SKU -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">SKU</label>
                        <input type="text" name="sku" id="sku"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter SKU" required>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Description</label>
                        <input type="text" name="description" id="description"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Description">
                    </div>

                    <!-- Price -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Price</label>
                        <input type="number" name="price" id="price" step="0.01"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Price" required>
                    </div>

                    <!-- Cost -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Cost</label>
                        <input type="number" name="cost" id="cost" step="0.01"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Cost" required>
                    </div>

                    <!-- Stock Quantity -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Stock Quantity</label>
                        <input type="number" name="stock_quantity" id="stock_quantity"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Quantity">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <!-- Supplier -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Supplier</label>
                        <select name="supplier_id" id="supplier_id"
                                class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                            <!-- Options populated dynamically -->
                        </select>
                    </div>

                    <!-- Brand -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Brand</label>
                        <select name="brand_id" id="brand_id"
                                class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                            <!-- Options populated dynamically -->
                        </select>
                    </div>

                    <!-- Product Type -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Product Type</label>
                        <select name="product_type_id" id="product_type_id"
                                class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                            <!-- Options populated dynamically -->
                        </select>
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Category</label>
                        <select name="category_id" id="category_id"
                                class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                            <!-- Options populated dynamically -->
                        </select>
                    </div>

                    <!-- SubCategory -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">SubCategory</label>
                        <select name="subcategory_id" id="subcategory_id"
                                class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                            <!-- Options populated dynamically -->
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Status</label>
                        <select name="status" id="status"
                                class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                            <option value="A">Active</option>
                            <option value="I">Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="text-[11px] font-medium bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700 transition">
                        Save Product
                    </button>
                </div>

                <!-- JS for populating dropdowns -->
                <script>
                    const endpoints = {
                        category_id: '/select/categorys',
                        supplier_id: '/select/suppliers',
                        brand_id: '/select/brands',
                        product_type_id: '/select/product-types'
                    };

                    // Load independent dropdowns with default "Select..." option
                    for (const [field, url] of Object.entries(endpoints)) {
                        fetch(url)
                            .then(res => res.json())
                            .then(data => {
                                const select = document.getElementById(field);

                                // Add default option
                                const defaultOption = document.createElement('option');
                                defaultOption.value = '';
                                defaultOption.textContent = 'Select ' + field.replace('_id', '').replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                                select.appendChild(defaultOption);

                                data.forEach(item => {
                                    const option = document.createElement('option');
                                    option.value = item.id;
                                    option.textContent = item.name;
                                    select.appendChild(option);
                                });
                            });
                    }

                    // Handle SubCategory based on selected Category
                    const categorySelect = document.getElementById('category_id');
                    const subcategorySelect = document.getElementById('subcategory_id');

                    // Initially disable product select
                    subcategorySelect.disabled = true;
                    subcategorySelect.innerHTML = '<option value="">Select SubCategory</option>';

                    categorySelect.addEventListener('change', function () {
                        const categoryId = this.value;

                        // Reset product
                        subcategorySelect.innerHTML = '<option value="">Select SubCategory</option>';

                        if (!categoryId) {
                            subcategorySelect.disabled = true;
                            return;
                        }

                        // Fetch subcategories for the selected category
                        fetch(`/select/subcategories?category_id=${categoryId}`)
                            .then(res => res.json())
                            .then(data => {
                                data.forEach(item => {
                                    const option = document.createElement('option');
                                    option.value = item.id;
                                    option.textContent = item.name;
                                    subcategorySelect.appendChild(option);
                                });
                                subcategorySelect.disabled = false;
                            });
                    });
                </script>
            </form>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $('#product-form').on('submit', function (e) {
            e.preventDefault();

            // Clear previous errors
            clearErrors();

            let formData = {
                name: $('#name').val(),
                sku: $('#sku').val(),
                supplier_id: $('#supplier_id').val(),
                brand_id: $('#brand_id').val(),
                product_type_id: $('#product_type_id').val(),
                category_id: $('#category_id').val(),
                subcategory_id: $('#subcategory_id').val(),
                price: $('#price').val(),
                cost: $('#cost').val(),
                description: $('#description').val(),
                status: $('#status').val(),
                _token: '{{ csrf_token() }}'
            };

            $.ajax({
                url: '{{ route('product.store') }}',
                method: 'POST',
                data: formData,
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        confirmButtonColor: '#3085d6',
                    }).then(() => {
                        $('#product-form')[0].reset();
                        window.location.href = '{{ route('product.index') }}';
                    });
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        showErrors(xhr.responseJSON.errors);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An unexpected error occurred.',
                        });
                    }
                }
            });
        });

        function showErrors(errors) {
            $.each(errors, function (key, messages) {
                let input = $('[name="' + key + '"]');
                if (input.length) {
                    input.addClass('border-red-500');

                    // Append error below input
                    const errorElement = $('<span></span>')
                        .addClass('text-red-500 text-[10px] mt-1 block invalid-feedback')
                        .text(messages[0]);

                    input.after(errorElement);
                }
            });
        }

        function clearErrors() {
            $('.border-red-500').removeClass('border-red-500');
            $('.invalid-feedback').remove();
        }

        $(document).on('input change', '.border-red-500', function () {
            $(this).removeClass('border-red-500');
            $(this).next('.invalid-feedback').remove();
        });
    </script>
@endpush
