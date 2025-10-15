@extends('layouts.app')

@section('title', 'Product Update')

@section('content')
    <!-- Page Header -->
    <div class="flex items-center justify-between px-4 py-2 border-b border-gray-200 bg-white">
        <!-- Breadcrumb -->
        <nav class="flex items-center text-[11px] font-medium text-gray-600" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="{{ route('product.index') }}" class="text-gray-600 hover:text-gray-900 inline-flex items-center">
                        <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3" />
                        </svg>
                        Product
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-gray-500">Update</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Back Button -->
        <a href="{{ route('product.index') }}"
           class="inline-flex items-center text-[11px] font-medium text-gray-700 hover:text-gray-900 border border-gray-300 px-2 py-1 rounded-md bg-gray-50 hover:bg-gray-100 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back
        </a>
    </div>

    <!-- Update Form -->
    <div class="bg-white rounded-lg shadow-sm mt-3">
        <div class="px-4 py-2 border-b border-gray-200">
            <h2 class="text-xs font-semibold text-gray-800">Product Update</h2>
        </div>

        <div class="p-4">
            <form id="product-update-form" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="product_id" name="product_id">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <!-- Product Name -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Product Name</label>
                        <input type="text" name="name" id="name"
                               class="w-full text-[11px] border border-gray-300 rounded px-2 py-1"
                               placeholder="Enter Product Name">
                    </div>

                    <!-- SKU -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">SKU</label>
                        <input type="text" name="sku" id="sku"
                               class="w-full text-[11px] border border-gray-300 rounded px-2 py-1"
                               placeholder="Enter SKU">
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Description</label>
                        <input type="text" name="description" id="description"
                               class="w-full text-[11px] border border-gray-300 rounded px-2 py-1"
                               placeholder="Enter Description">
                    </div>

                    <!-- Price -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Price</label>
                        <input type="number" name="price" id="price" step="0.01"
                               class="w-full text-[11px] border border-gray-300 rounded px-2 py-1"
                               placeholder="Enter Price">
                    </div>

                    <!-- Cost -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Cost</label>
                        <input type="number" name="cost" id="cost" step="0.01"
                               class="w-full text-[11px] border border-gray-300 rounded px-2 py-1"
                               placeholder="Enter Cost">
                    </div>

                    <!-- Stock Quantity -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Stock Quantity</label>
                        <input type="number" name="stock_quantity" id="stock_quantity"
                               class="w-full text-[11px] border border-gray-300 rounded px-2 py-1"
                               placeholder="Enter Quantity">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <!-- Supplier -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Supplier</label>
                        <select name="supplier_id" id="supplier_id"
                                class="w-full text-[11px] border border-gray-300 rounded px-2 py-1 bg-white">
                        </select>
                    </div>

                    <!-- Brand -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Brand</label>
                        <select name="brand_id" id="brand_id"
                                class="w-full text-[11px] border border-gray-300 rounded px-2 py-1 bg-white">
                        </select>
                    </div>

                    <!-- Product Type -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Product Type</label>
                        <select name="product_type_id" id="product_type_id"
                                class="w-full text-[11px] border border-gray-300 rounded px-2 py-1 bg-white">
                        </select>
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Category</label>
                        <select name="category_id" id="category_id"
                                class="w-full text-[11px] border border-gray-300 rounded px-2 py-1 bg-white">
                        </select>
                    </div>

                    <!-- SubCategory -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">SubCategory</label>
                        <select name="subcategory_id" id="subcategory_id"
                                class="w-full text-[11px] border border-gray-300 rounded px-2 py-1 bg-white">
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Status</label>
                        <select name="status" id="status"
                                class="w-full text-[11px] border border-gray-300 rounded px-2 py-1 bg-white">
                            <option value="A">Active</option>
                            <option value="I">Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button type="submit"
                            class="text-[11px] font-medium bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700 transition">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const productId = {{ $id }};

        // Load dropdown data
        const endpoints = {
            category_id: '/select/categorys',
            supplier_id: '/select/suppliers',
            brand_id: '/select/brands',
            product_type_id: '/select/product-types'
        };

        for (const [field, url] of Object.entries(endpoints)) {
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    const select = document.getElementById(field);
                    // ensure select exists
                    if (!select) return;

                    // Clear any existing options just in case
                    select.innerHTML = '';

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
                })
                .catch(err => {
                    console.error('Failed to load ' + field, err);
                });
        }

        // Subcategory elements
        const categorySelect = document.getElementById('category_id');
        const subcategorySelect = document.getElementById('subcategory_id');

        // Initially disable subcategory select
        if (subcategorySelect) {
            subcategorySelect.disabled = true;
            subcategorySelect.innerHTML = '<option value="">Select SubCategory</option>';
        }

        // When category changes (user action), fetch subcategories
        if (categorySelect) {
            categorySelect.addEventListener('change', function () {
                const categoryId = this.value;

                // Reset subcategory
                if (!subcategorySelect) return;
                subcategorySelect.innerHTML = '<option value="">Select SubCategory</option>';
                subcategorySelect.disabled = true;

                if (!categoryId) {
                    subcategorySelect.disabled = true;
                    return;
                }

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
                    })
                    .catch(err => {
                        console.error('Failed to load subcategories', err);
                    });
            });
        }

        // Load existing product data
        $(document).ready(function () {
            $.ajax({
                url: `/product/${productId}`,
                method: 'GET',
                success: function (data) {
                    $('#product_id').val(data.id);
                    $('#name').val(data.name);
                    $('#sku').val(data.sku);
                    $('#description').val(data.description);
                    $('#price').val(data.price);
                    $('#cost').val(data.cost);
                    $('#stock_quantity').val(data.stock_quantity);
                    $('#supplier_id').val(data.supplier_id);
                    $('#brand_id').val(data.brand_id);
                    $('#product_type_id').val(data.product_type_id);
                    $('#category_id').val(data.category_id);
                    $('#status').val(data.status);

                    // If there is a category, fetch its subcategories and set the selected subcategory
                    if (data.category_id && subcategorySelect) {
                        // Clear before appending
                        subcategorySelect.innerHTML = '<option value="">Select SubCategory</option>';
                        subcategorySelect.disabled = true;

                        fetch(`/select/subcategories?category_id=${data.category_id}`)
                            .then(res => res.json())
                            .then(subs => {
                                subs.forEach(item => {
                                    const option = document.createElement('option');
                                    option.value = item.id;
                                    option.textContent = item.name;
                                    subcategorySelect.appendChild(option);
                                });

                                // Set selected subcategory if present
                                if (data.subcategory_id) {
                                    $('#subcategory_id').val(data.subcategory_id);
                                }
                                subcategorySelect.disabled = false;
                            })
                            .catch(err => {
                                console.error('Failed to load subcategories for product', err);
                            });
                    } else {
                        // No category set on product: ensure subcategory is reset
                        if (subcategorySelect) {
                            subcategorySelect.innerHTML = '<option value="">Select SubCategory</option>';
                            subcategorySelect.disabled = true;
                        }
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load product data.'
                    });
                }
            });
        });

        // Update request
        $('#product-update-form').on('submit', function (e) {
            e.preventDefault();

            let formData = {
                name: $('#name').val(),
                sku: $('#sku').val(),
                description: $('#description').val(),
                price: $('#price').val(),
                cost: $('#cost').val(),
                stock_quantity: $('#stock_quantity').val(),
                supplier_id: $('#supplier_id').val(),
                brand_id: $('#brand_id').val(),
                product_type_id: $('#product_type_id').val(),
                category_id: $('#category_id').val(),
                subcategory_id: $('#subcategory_id').val(),
                status: $('#status').val(),
                _token: '{{ csrf_token() }}'
            };

            $.ajax({
                url: `/product/${productId}`,
                method: 'PUT',
                data: formData,
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: response.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '{{ route('product.index') }}';
                    });
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let formattedErrors = Object.values(errors).map(
                            errArray => `• ${errArray.join('<br>')}`
                        ).join('<br><br>');
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            html: formattedErrors,
                            confirmButtonText: 'Fix'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong. Please try again.'
                        });
                    }
                }
            });
        });
    </script>
@endpush
