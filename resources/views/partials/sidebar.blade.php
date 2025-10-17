<aside id="sidebar" class="fixed top-12 left-0 bg-white shadow-md w-52 h-[calc(100vh-3rem)] overflow-y-auto transition-transform duration-300 ease-in-out z-40">
    <nav class="mt-3 px-2">
        <ul class="space-y-1">
            <!-- Everyone sees Dashboard -->
            <li>
                <a href="{{ url('dashboard') }}"
                   class="flex items-center px-2 py-2 text-xs font-medium rounded
                          {{ request()->is('dashboard') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3" />
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <details class="group" {{ request()->is('user*') ? 'open' : '' }}>
                    <summary class="flex items-center px-2 py-2 text-xs font-medium rounded cursor-pointer
                            {{ request()->is('user*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17v-6h13M9 5H6a2 2 0 00-2 2v12a2 2 0 002 2h3" />
                        </svg>
                        User Management
                    </summary>
                    <ul class="ml-4 mt-1 space-y-1">
                        <li><a href="{{ url('user') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('user*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Users</a></li>
                    </ul>
                </details>
            </li>

            {{-- Product Management - Admin, Employee, Supplier --}}
            @hasanyrole('Admin|Employee|Supplier')
            <li>
                <details class="group" {{ request()->is('brand*') || request()->is('category*') || request()->is('subcategory*') || request()->is('producttype*') || request()->is('product*') ? 'open' : '' }}>
                    <summary class="flex items-center px-2 py-2 text-xs font-medium rounded cursor-pointer
                            {{ request()->is('brand*') || request()->is('category*') || request()->is('subcategory*') || request()->is('producttype*') || request()->is('product*')
                                ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17v-6h13M9 5H6a2 2 0 00-2 2v12a2 2 0 002 2h3" />
                        </svg>
                        Products Management
                    </summary>
                    <ul class="ml-4 mt-1 space-y-1">
                        <li><a href="{{ url('brand') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('brand*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Brand</a></li>
                        <li><a href="{{ url('category') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('category*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Category</a></li>
                        <li><a href="{{ url('subcategory') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('subcategory*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Sub Category</a></li>
                        <li><a href="{{ url('producttype') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('producttype*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Product Type</a></li>
                        <li><a href="{{ url('product') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('product*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Product</a></li>
                    </ul>
                </details>
            </li>
            @endhasanyrole

            {{-- Sales Management - Admin, Employee --}}
            @hasanyrole('Admin|Employee')
            <li>
                <details class="group" {{ request()->is('sales*') ? 'open' : '' }}>
                    <summary class="flex items-center px-2 py-2 text-xs font-medium rounded cursor-pointer
                            {{ request()->is('sales*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17v-6h13M9 5H6a2 2 0 00-2 2v12a2 2 0 002 2h3" />
                        </svg>
                        Sales Management
                    </summary>
                    <ul class="ml-4 mt-1 space-y-1">
                        <li><a href="{{ url('sales/pos') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('sales/pos*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">POS Sales</a></li>
                        <li><a href="{{ url('sales/online') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('sales/online*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Online Orders</a></li>
                        <li><a href="{{ url('sales/returns') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('sales/returns*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Returns</a></li>
                    </ul>
                </details>
            </li>
            @endhasanyrole

            {{-- Inventory Management - Admin, Warehouse --}}
            @hasanyrole('Admin|Warehouse')
            <li>
                <details class="group" {{ request()->is('inventory*') ? 'open' : '' }}>
                    <summary class="flex items-center px-2 py-2 text-xs font-medium rounded cursor-pointer
                            {{ request()->is('inventory*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg class="w-4 h-4 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 3h18M9 3v18m6-18v18" />
                        </svg>
                        Inventory Management
                    </summary>
                    <ul class="ml-4 mt-1 space-y-1">
                        <li><a href="{{ url('inventory/overview') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('inventory/overview') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Stock Overview</a></li>
                        <li><a href="{{ url('inventory/movements') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('inventory/movements') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Stock Movements</a></li>
                    </ul>
                </details>
            </li>
            @endhasanyrole

            {{-- Purchases - Admin, Supplier --}}
            @hasanyrole('Admin|Supplier')
            <li>
                <details class="group" {{ request()->is('purchase*') ? 'open' : '' }}>
                    <summary class="flex items-center px-2 py-2 text-xs font-medium rounded cursor-pointer
                            {{ request()->is('purchase*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 00-8 0v4a4 4 0 008 0V7z" />
                        </svg>
                        Purchases
                    </summary>
                    <ul class="ml-4 mt-1 space-y-1">
                        <li><a href="{{ url('purchase') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('purchase') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Purchase Items</a></li>
                    </ul>
                </details>
            </li>
            <li>
                <details class="group" {{ request()->is('purchase*') ? 'open' : '' }}>
                    <summary class="flex items-center px-2 py-2 text-xs font-medium rounded cursor-pointer
                            {{ request()->is('purchase*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 00-8 0v4a4 4 0 008 0V7z" />
                        </svg>
                        Report
                    </summary>
                    <ul class="ml-4 mt-1 space-y-1">
                        <li><a href="{{ url('purchase') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('purchase') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">POS Sales Report</a></li>
                        <li><a href="{{ url('purchase') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('purchase') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Online Sales Report</a></li>
                        <li><a href="{{ url('purchase') }}" class="flex items-center px-2 py-1 text-xs rounded {{ request()->is('purchase') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-100' }}">Stock Report</a></li>
                    </ul>
                </details>
            </li>
            @endhasanyrole
        </ul>
    </nav>
</aside>
