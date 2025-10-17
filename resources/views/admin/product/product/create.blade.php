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
            <form id="product-form" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- First 2 rows with 3 columns each -->
                <div class="grid grid-cols-3 gap-3">
                    <!-- Row 1 -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Product Name</label>
                        <input type="text" name="name" id="name"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Product Name" required>
                    </div>
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">SKU</label>
                        <input type="text" name="sku" id="sku"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter SKU" required>
                    </div>
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Description</label>
                        <input type="text" name="description" id="description"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Description">
                    </div>

                    <!-- Row 2 -->
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Price</label>
                        <input type="number" name="price" id="price" step="0.01"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Price" required>
                    </div>
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Cost</label>
                        <input type="number" name="cost" id="cost" step="0.01"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Cost" required>
                    </div>
                    <div>
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Stock Quantity</label>
                        <input type="number" name="stock_quantity" id="stock_quantity"
                               class="form-input w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter Quantity">
                    </div>
                </div>

                <!-- Next 3 rows with 2 inputs on left and 1 image upload box on right spanning all 3 rows -->
                <div class="grid grid-cols-4 gap-3 mt-6">
                    <!-- Left inputs column spans first 3 rows vertically but arranged normally -->
                    <div class="col-span-3 grid grid-rows-3 gap-3">
                        <!-- Row 3 inputs -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-[11px] font-medium text-gray-700 block mb-1">Supplier</label>
                                <select name="supplier_id" id="supplier_id"
                                        class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                                    <!-- Options populated dynamically -->
                                </select>
                            </div>
                            <div>
                                <label class="text-[11px] font-medium text-gray-700 block mb-1">Brand</label>
                                <select name="brand_id" id="brand_id"
                                        class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                                    <!-- Options populated dynamically -->
                                </select>
                            </div>
                        </div>

                        <!-- Row 4 inputs -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-[11px] font-medium text-gray-700 block mb-1">Product Type</label>
                                <select name="product_type_id" id="product_type_id"
                                        class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                                    <!-- Options populated dynamically -->
                                </select>
                            </div>
                            <div>
                                <label class="text-[11px] font-medium text-gray-700 block mb-1">Category</label>
                                <select name="category_id" id="category_id"
                                        class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                                    <!-- Options populated dynamically -->
                                </select>
                            </div>
                        </div>

                        <!-- Row 5 inputs -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-[11px] font-medium text-gray-700 block mb-1">SubCategory</label>
                                <select name="subcategory_id" id="subcategory_id"
                                        class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                                    <!-- Options populated dynamically -->
                                </select>
                            </div>
                            <div>
                                <label class="text-[11px] font-medium text-gray-700 block mb-1">Status</label>
                                <select name="status" id="status"
                                        class="form-select w-full text-[11px] border border-gray-300 rounded px-2 py-1 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 bg-white" required>
                                    <option value="A">Active</option>
                                    <option value="I">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Image upload box - spans 3 rows -->
                    <div class="row-span-1">
                        <label class="text-[11px] font-medium text-gray-700 block mb-1">Product Image</label>
                        <div id="upload_box" class="w-full h-full border-2 border-dashed border-gray-300 rounded cursor-pointer flex flex-col items-center justify-center p-6 text-gray-500 text-[11px] hover:border-blue-500 hover:text-blue-600 transition relative">
                            <div id="upload_prompt" class="flex flex-col items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M16 12l-4-4m0 0l-4 4m4-4v12" />
                                </svg>
                                <p>Click or drag image here to upload</p>
                            </div>

                            <img id="image_preview" src="" alt="Image Preview"
                                 class="max-h-[150px] rounded border border-gray-300 hidden absolute top-2 bottom-2 left-2 right-2 object-contain" />

                            <input type="file" name="product_image" id="product_image" accept="image/*" class="hidden" />
                        </div>
                    </div>
                </div>

                <!-- Submit button -->
                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="text-[11px] font-medium bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700 transition">
                        Save Product
                    </button>
                </div>

            </form>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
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

    <!-- JS for upload box -->
    <script>
        const uploadBox = document.getElementById('upload_box');
        const imageInput = document.getElementById('product_image');
        const imagePreview = document.getElementById('image_preview');
        const uploadPrompt = document.getElementById('upload_prompt');

        uploadBox.addEventListener('click', () => imageInput.click());

        uploadBox.addEventListener('dragover', e => {
            e.preventDefault();
            uploadBox.classList.add('border-blue-500', 'text-blue-600');
        });

        uploadBox.addEventListener('dragleave', e => {
            e.preventDefault();
            uploadBox.classList.remove('border-blue-500', 'text-blue-600');
        });

        uploadBox.addEventListener('drop', e => {
            e.preventDefault();
            uploadBox.classList.remove('border-blue-500', 'text-blue-600');
            if (e.dataTransfer.files.length) {
                imageInput.files = e.dataTransfer.files;
                showPreview();
            }
        });

        imageInput.addEventListener('change', showPreview);

        function showPreview() {
            const file = imageInput.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                    uploadPrompt.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.src = '';
                imagePreview.classList.add('hidden');
                uploadPrompt.classList.remove('hidden');
            }
        }
    </script>
    <script>
        $('#product-form').on('submit', function (e) {
            e.preventDefault();

            // Clear previous errors
            clearErrors();

            let form = $('#product-form')[0];
            let formData = new FormData(form);

            $.ajax({
                url: '{{ route('product.store') }}',
                method: 'POST',
                data: formData,
                processData: false,   // <--- add this
                contentType: false,   // <--- add this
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
