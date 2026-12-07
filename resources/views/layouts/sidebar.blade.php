<aside
    x-data
    :class="open ? 'w-64' : 'w-20'"
    class="relative flex h-screen flex-shrink-0 flex-col overflow-visible
           bg-slate-950 text-white shadow-2xl
           transition-all duration-300 ease-in-out"
>

    {{-- ========================================================= --}}
    {{-- LOGO --}}
    {{-- ========================================================= --}}

    <div
        class="flex h-20 flex-shrink-0 items-center justify-center
               border-b border-slate-800/80 px-4"
    >

        {{-- Open Logo --}}
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="flex flex-col items-center"
        >

            <div class="flex items-center gap-2">

                <div
                    class="flex h-9 w-9 items-center justify-center
                           rounded-xl bg-blue-600 shadow-lg shadow-blue-600/20"
                >
                    <span class="text-lg font-black">
                        H
                    </span>
                </div>

                <div>

                    <h1 class="text-xl font-black tracking-[0.18em]">
                        HADY
                    </h1>

                    <p class="text-[9px] font-medium tracking-[0.45em] text-slate-500">
                        STORE
                    </p>

                </div>

            </div>

        </div>


        {{-- Closed Logo --}}
        <div
            x-show="!open"
            x-transition
            class="flex h-10 w-10 items-center justify-center
                   rounded-xl bg-blue-600 shadow-lg shadow-blue-600/20"
        >

            <span class="text-lg font-black">
                H
            </span>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- NAVIGATION --}}
    {{-- ========================================================= --}}

    <nav
        class="flex-1 min-h-0 overflow-y-auto overflow-x-visible px-3 py-4"
    >

        {{-- ===================================================== --}}
        {{-- MAIN --}}
        {{-- ===================================================== --}}

        <div class="mb-6">

            <div
                x-show="open"
                class="mb-2 px-3 text-[10px] font-bold uppercase
                       tracking-[0.18em] text-slate-500"
            >
                Main
            </div>


            {{-- Dashboard --}}
            <a
                href="{{ route('dashboard') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('dashboard')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                {{-- Icon --}}
                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10"
                    />
                </svg>


                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.dashboard') }}
                </span>


                {{-- Tooltip --}}
                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs font-medium text-white shadow-xl
                           group-hover:block"
                >
                    {{ __('messages.dashboard') }}
                </span>

            </a>

        </div>


        {{-- ===================================================== --}}
        {{-- INVENTORY --}}
        {{-- ===================================================== --}}

        <div class="mb-6">

            <div
                x-show="open"
                class="mb-2 px-3 text-[10px] font-bold uppercase
                       tracking-[0.18em] text-slate-500"
            >
                Inventory
            </div>


            {{-- Categories --}}
            <a
                href="{{ route('categories.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('categories.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 5a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm0 11a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H6a2 2 0 01-2-2v-3zm11-11a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2V5zm0 11a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2v-3z"
                    />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.categories') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.categories') }}
                </span>

            </a>


            {{-- Brands --}}
            <a
                href="{{ route('brands.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('brands.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M20.59 13.41L11 3.83A2 2 0 009.59 3H5a2 2 0 00-2 2v4.59A2 2 0 003.59 11L13.17 20.59a2 2 0 002.83 0l4.59-4.59a2 2 0 000-2.59z"
                    />
                    <circle cx="7.5" cy="7.5" r="1.5" />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.brands') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.brands') }}
                </span>

            </a>


            {{-- Units --}}
            <a
                href="{{ route('units.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('units.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 20h16M7 17V7m0 0l-2 2m2-2l2 2M17 17V7m0 0l-2 2m2-2l2 2"
                    />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.units') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.units') }}
                </span>

            </a>


            {{-- Products --}}
            <a
                href="{{ route('products.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('products.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 10l-8-4V7m8 14V11m-8-4l8 4"
                    />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.products') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.products') }}
                </span>

            </a>

        </div>


        {{-- ===================================================== --}}
        {{-- OPERATIONS --}}
        {{-- ===================================================== --}}

        <div class="mb-6">

            <div
                x-show="open"
                class="mb-2 px-3 text-[10px] font-bold uppercase
                       tracking-[0.18em] text-slate-500"
            >
                Operations
            </div>


            {{-- Suppliers --}}
            <a
                href="{{ route('suppliers.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('suppliers.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 7h11v10H3zM14 10h4l3 3v4h-7zM6 20a2 2 0 100-4 2 2 0 000 4zm11 0a2 2 0 100-4 2 2 0 000 4z"
                    />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.suppliers') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.suppliers') }}
                </span>

            </a>


            {{-- Purchases --}}
            <a
                href="{{ route('purchases.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('purchases.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 3v12m0 0l-4-4m4 4l4-4M5 21h14"
                    />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.purchases') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.purchases') }}
                </span>

            </a>


            {{-- Sales --}}
            <a
                href="{{ route('sales.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('sales.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 3h2l2.4 11.2a2 2 0 002 1.6h7.8a2 2 0 001.9-1.4L21 7H6M10 20a1 1 0 11-2 0 1 1 0 012 0zm9 0a1 1 0 11-2 0 1 1 0 012 0z"
                    />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.sales') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.sales') }}
                </span>

            </a>

        </div>


        {{-- ===================================================== --}}
        {{-- FINANCE --}}
        {{-- ===================================================== --}}

        <div class="mb-6">

            <div
                x-show="open"
                class="mb-2 px-3 text-[10px] font-bold uppercase
                       tracking-[0.18em] text-slate-500"
            >
                Finance
            </div>


            {{-- Customers --}}
            <a
                href="{{ route('customers.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('customers.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zm7-3a4 4 0 110 8m4 5v-2a4 4 0 00-3-3.87"
                    />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.customers') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.customers') }}
                </span>

            </a>


            {{-- Customer Payments --}}
            <a
                href="{{ route('customer-payments.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('customer-payments.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path d="M3 10h18M7 15h4" />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.customer_payments') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.customer_payments') }}
                </span>

            </a>


            {{-- Supplier Payments --}}
            <a
                href="{{ route('supplier-payments.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('supplier-payments.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 3v18M7 7h7a3 3 0 010 6H8a3 3 0 000 6h9"
                    />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.supplier_payments') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.supplier_payments') }}
                </span>

            </a>


            {{-- Reports --}}
            <a
                href="{{ route('reports.index') }}"
                class="group relative mb-1 flex items-center rounded-xl px-3 py-3
                       transition-all duration-200
                       {{ request()->routeIs('reports.*')
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
            >

                <svg
                    class="h-5 w-5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 19V5m0 14h16M8 16v-4m4 4V8m4 8v-7"
                    />
                </svg>

                <span
                    x-show="open"
                    x-transition
                    class="ml-3 whitespace-nowrap text-sm font-medium"
                >
                    {{ __('messages.reports') }}
                </span>

                <span
                    x-show="!open"
                    class="pointer-events-none absolute left-16 z-50 hidden
                           whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                           text-xs text-white shadow-xl group-hover:block"
                >
                    {{ __('messages.reports') }}
                </span>

            </a>

        </div>

    </nav>


    {{-- ========================================================= --}}
    {{-- BACKUP --}}
    {{-- ========================================================= --}}

    <div class="flex-shrink-0 border-t border-slate-800/80 p-3">

        <a
            href="{{ route('backup.index') }}"
            class="group relative flex items-center rounded-xl px-3 py-3
                   transition-all duration-200
                   {{ request()->routeIs('backup.*')
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                        : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
        >

            <svg
                class="h-5 w-5 flex-shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M12 3v12m0 0l-4-4m4 4l4-4M5 21h14"
                />
            </svg>

            <span
                x-show="open"
                x-transition
                class="ml-3 whitespace-nowrap text-sm font-medium"
            >
                {{ __('messages.backups') }}
            </span>

            <span
                x-show="!open"
                class="pointer-events-none absolute left-16 z-50 hidden
                       whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2
                       text-xs text-white shadow-xl group-hover:block"
            >
                {{ __('messages.backups') }}
            </span>

        </a>

    </div>

</aside>
