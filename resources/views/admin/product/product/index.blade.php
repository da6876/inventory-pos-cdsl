@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 bg-white">
        <nav class="flex items-center text-xs font-medium text-gray-600" aria-label="Breadcrumb">
            <!-- Breadcrumb omitted for brevity -->
            <span class="text-gray-500">Products</span>
        </nav>

        <a href="{{ route('product.create') }}">
            <button class="flex items-center text-xs font-medium text-gray-700 hover:text-gray-900 border border-gray-300 px-3 py-1.5 rounded-md bg-gray-50 hover:bg-gray-100 transition">
                <span class="mr-1.5">➕</span>
                Add
            </button>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm mt-4">
        <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-sm font-semibold text-gray-800">Products Table</h2>
            <input id="searchInput" type="text" placeholder="Search by name"
                   class="border rounded px-3 py-1 w-full sm:w-64 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" role="table" aria-label="Brand list table">
                <thead class="bg-gray-100 text-left text-sm text-gray-600">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Brand Name</th>
                    <th class="px-6 py-3">Category Name</th>
                    <th class="px-6 py-3">SubCategory Name</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Description</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
                </thead>
                <tbody id="dataTableBody" class="text-sm text-gray-700 divide-y divide-gray-200">
                <!-- Filled via JS -->
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
            <div class="text-sm text-gray-600">Showing <span id="currentItemsShowing">1</span> to <span id="totalItemsShowing">10</span> of <span id="totalItems">0</span> entries</div>
            <div class="flex space-x-2">
                <button id="prevPageBtn" class="px-3 py-1 border border-gray-300 rounded text-sm font-medium text-gray-700 bg-white hover:bg-gray-50" disabled>Previous</button>
                <button id="nextPageBtn" class="px-3 py-1 border border-gray-300 rounded text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">Next</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let currentPage = 1;
        const itemsPerPage = 10;
        let searchQuery = '';

        async function fetchProducts() {
            const start = (currentPage - 1) * itemsPerPage;

            const url = new URL('/products/get-data', window.location.origin);
            url.searchParams.append('start', start);
            url.searchParams.append('length', itemsPerPage);
            url.searchParams.append('draw', currentPage);
            if (searchQuery) {
                url.searchParams.append('name', searchQuery);
            }

            const response = await fetch(url);
            const result = await response.json();

            renderProductTable(result.data);
            updatePagination(result.recordsTotal, result.data.length);
        }

        function renderProductTable(products) {
            const tableBody = document.getElementById('dataTableBody');
            tableBody.innerHTML = '';

            if (products.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="5" class="px-6 py-3 text-center text-gray-500">No data found.</td></tr>`;
                return;
            }

            products.forEach(datas => {
                const row = document.createElement('tr');

                row.innerHTML = `
                <td class="px-6 py-3">${datas.id}</td>
                <td class="px-6 py-3">${datas.brand_name}</td>
                <td class="px-6 py-3">${datas.categorie_name}</td>
                <td class="px-6 py-3">${datas.subcat_name}</td>
                <td class="px-6 py-3">${datas.name}</td>
                <td class="px-6 py-3">${escapeHTML(datas.description || '')}</td>
                <td class="px-6 py-3">${datas.status}</td>
                <td class="px-6 py-3 flex space-x-2">
                    <!-- Show/Edit/Delete Buttons
                    <button onclick="showProduct(${datas.id})" class="text-green-600 hover:text-green-800 p-1" title="Show">
                        👁
                    </button>-->
                    <button onclick="editProduct(${datas.id})" class="text-blue-600 hover:text-blue-800 p-1" title="Edit">
                        ✏️
                    </button>
                    <button onclick="deleteProduct(${datas.id})" class="text-red-600 hover:text-red-800 p-1" title="Delete">
                        🗑
                    </button>
                </td>`;
                tableBody.appendChild(row);
            });
        }

        function updatePagination(totalItems, currentShown) {
            const start = (currentPage - 1) * itemsPerPage + 1;
            const end = Math.min(start + currentShown - 1, totalItems);

            document.getElementById('currentItemsShowing').textContent = totalItems === 0 ? 0 : start;
            document.getElementById('totalItemsShowing').textContent = end;
            document.getElementById('totalItems').textContent = totalItems;

            document.getElementById('prevPageBtn').disabled = currentPage === 1;
            document.getElementById('nextPageBtn').disabled = end >= totalItems;
        }

        function escapeHTML(str) {
            return str.replace(/</g, "&lt;").replace(/>/g, "&gt;");
        }

        document.getElementById('prevPageBtn').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                fetchProducts();
            }
        });

        document.getElementById('nextPageBtn').addEventListener('click', () => {
            currentPage++;
            fetchProducts();
        });

        document.getElementById('searchInput').addEventListener('input', function () {
            searchQuery = this.value.trim();
            currentPage = 1;
            fetchProducts();
        });

        window.onload = () => {
            fetchProducts();
        };

        function showProduct(id) {
            alert('Show product ID: ' + id);
        }

        function editProduct(id) {
            window.location.href = `/product/${id}/edit`;
        }

        function deleteProduct(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This will permanently delete the product.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/product/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                        .then(res => res.json())
                        .then(data => {
                            Swal.fire('Deleted!', data.message, 'success');
                            fetchProducts(); // Refresh table
                        });
                }
            });
        }

    </script>
@endpush
