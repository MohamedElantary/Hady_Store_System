<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center gap-3">

            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">

                <svg
                    class="h-5 w-5"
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

            </div>

            <div>

                <h2 class="text-2xl font-bold text-gray-800">
                    {{ __('messages.dashboard') }}
                </h2>

                <p class="mt-0.5 text-sm text-gray-500">
                    {{ __('messages.welcome') }}
                </p>

            </div>

        </div>

    </x-slot>


    <div class="py-6">

        <div class="mx-auto max-w-7xl px-4">


            {{-- ========================================================= --}}
            {{-- MAIN STATISTICS --}}
            {{-- ========================================================= --}}

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">


                {{-- Products --}}

                <div class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                {{ __('messages.products') }}
                            </p>

                            <h3 class="mt-3 text-3xl font-bold text-gray-800">
                                {{ $productsCount }}
                            </h3>

                        </div>


                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">

                            <svg
                                class="h-6 w-6"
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

                        </div>

                    </div>

                    <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-gray-100">

                        <div class="h-full w-2/3 rounded-full bg-blue-500"></div>

                    </div>

                </div>



                {{-- Categories --}}

                <div class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                {{ __('messages.categories') }}
                            </p>

                            <h3 class="mt-3 text-3xl font-bold text-gray-800">
                                {{ $categoriesCount }}
                            </h3>

                        </div>


                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">

                            <svg
                                class="h-6 w-6"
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

                        </div>

                    </div>

                    <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-gray-100">

                        <div class="h-full w-1/2 rounded-full bg-indigo-500"></div>

                    </div>

                </div>



                {{-- Brands --}}

                <div class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                {{ __('messages.brands') }}
                            </p>

                            <h3 class="mt-3 text-3xl font-bold text-gray-800">
                                {{ $brandsCount }}
                            </h3>

                        </div>


                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600 transition group-hover:bg-purple-600 group-hover:text-white">

                            <svg
                                class="h-6 w-6"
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

                                <circle
                                    cx="7.5"
                                    cy="7.5"
                                    r="1.5"
                                />

                            </svg>

                        </div>

                    </div>

                    <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-gray-100">

                        <div class="h-full w-1/2 rounded-full bg-purple-500"></div>

                    </div>

                </div>



                {{-- Customers --}}

                <div class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                {{ __('messages.customers') }}
                            </p>

                            <h3 class="mt-3 text-3xl font-bold text-gray-800">
                                {{ $customersCount }}
                            </h3>

                        </div>


                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600 transition group-hover:bg-green-600 group-hover:text-white">

                            <svg
                                class="h-6 w-6"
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

                        </div>

                    </div>

                    <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-gray-100">

                        <div class="h-full w-3/4 rounded-full bg-green-500"></div>

                    </div>

                </div>



                {{-- Suppliers --}}

                <div class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                {{ __('messages.suppliers') }}
                            </p>

                            <h3 class="mt-3 text-3xl font-bold text-gray-800">
                                {{ $suppliersCount }}
                            </h3>

                        </div>


                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600 transition group-hover:bg-orange-600 group-hover:text-white">

                            <svg
                                class="h-6 w-6"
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

                        </div>

                    </div>

                    <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-gray-100">

                        <div class="h-full w-1/2 rounded-full bg-orange-500"></div>

                    </div>

                </div>



                {{-- Purchases --}}

                <div class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                {{ __('messages.purchases') }}
                            </p>

                            <h3 class="mt-3 text-3xl font-bold text-gray-800">
                                {{ $purchasesCount }}
                            </h3>

                        </div>


                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 transition group-hover:bg-cyan-600 group-hover:text-white">

                            <svg
                                class="h-6 w-6"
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

                        </div>

                    </div>

                    <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-gray-100">

                        <div class="h-full w-2/3 rounded-full bg-cyan-500"></div>

                    </div>

                </div>



                {{-- Sales --}}

                <div class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                {{ __('messages.sales') }}
                            </p>

                            <h3 class="mt-3 text-3xl font-bold text-gray-800">
                                {{ $salesCount }}
                            </h3>

                        </div>


                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white">

                            <svg
                                class="h-6 w-6"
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

                        </div>

                    </div>

                    <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-gray-100">

                        <div class="h-full w-3/4 rounded-full bg-emerald-500"></div>

                    </div>

                </div>



                {{-- Welcome --}}

                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-700 p-5 text-white shadow-lg shadow-indigo-600/20 transition duration-200 hover:-translate-y-1 hover:shadow-xl">

                    <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10"></div>

                    <div class="absolute -bottom-10 -left-8 h-24 w-24 rounded-full bg-white/10"></div>


                    <div class="relative flex items-center justify-between">

                        <div>

                            <p class="text-sm font-medium text-indigo-100">
                                {{ __('messages.welcome') }}
                            </p>

                            <h3 class="mt-3 text-2xl font-bold">
                                {{ Auth::user()->name }}
                            </h3>

                        </div>


                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 backdrop-blur-sm">

                            <svg
                                class="h-6 w-6"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>

                        </div>

                    </div>

                </div>


            </div>


            {{-- ========================================================= --}}
            {{-- FINANCIAL STATISTICS --}}
            {{-- ========================================================= --}}

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">


                {{-- Total Sales --}}

                <div class="relative overflow-hidden rounded-2xl bg-green-600 p-6 text-white shadow-lg shadow-green-600/10">

                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>

                    <div class="relative">

                        <div class="flex items-center justify-between">

                            <p class="text-sm font-medium text-green-100">
                                {{ __('messages.total_sales') }}
                            </p>

                            <svg
                                class="h-7 w-7 text-green-100"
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

                        </div>

                        <h3 class="mt-4 text-3xl font-bold">
                            {{ number_format($salesTotal,2) }}
                        </h3>

                    </div>

                </div>



                {{-- Total Purchases --}}

                <div class="relative overflow-hidden rounded-2xl bg-blue-600 p-6 text-white shadow-lg shadow-blue-600/10">

                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>

                    <div class="relative">

                        <div class="flex items-center justify-between">

                            <p class="text-sm font-medium text-blue-100">
                                {{ __('messages.total_purchases') }}
                            </p>

                            <svg
                                class="h-7 w-7 text-blue-100"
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

                        </div>

                        <h3 class="mt-4 text-3xl font-bold">
                            {{ number_format($purchasesTotal,2) }}
                        </h3>

                    </div>

                </div>



                {{-- Profit --}}

                <div class="relative overflow-hidden rounded-2xl bg-yellow-500 p-6 text-white shadow-lg shadow-yellow-500/10">

                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>

                    <div class="relative">

                        <div class="flex items-center justify-between">

                            <p class="text-sm font-medium text-yellow-100">
                                {{ __('messages.profit') }}
                            </p>

                            <svg
                                class="h-7 w-7 text-yellow-100"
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

                        </div>

                        <h3 class="mt-4 text-3xl font-bold">
                            {{ number_format($profit,2) }}
                        </h3>

                    </div>

                </div>



                {{-- Due --}}

                <div class="relative overflow-hidden rounded-2xl bg-red-600 p-6 text-white shadow-lg shadow-red-600/10">

                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>

                    <div class="relative">

                        <div class="flex items-center justify-between">

                            <p class="text-sm font-medium text-red-100">
                                {{ __('messages.due') }}
                            </p>

                            <svg
                                class="h-7 w-7 text-red-100"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 9v4m0 4h.01M10.3 3h3.4L21 17.7A2 2 0 0119.3 21H4.7A2 2 0 013 17.7L10.3 3z"
                                />
                            </svg>

                        </div>

                        <div class="mt-4 space-y-1 text-sm">

                            <p>
                                {{ __('messages.customers') }}:
                                <span class="font-bold">
                                    {{ number_format($customerDue,2) }}
                                </span>
                            </p>

                            <p>
                                {{ __('messages.suppliers') }}:
                                <span class="font-bold">
                                    {{ number_format($supplierDue,2) }}
                                </span>
                            </p>

                        </div>

                    </div>

                </div>


            </div>


            {{-- ========================================================= --}}
            {{-- TABLES --}}
            {{-- ========================================================= --}}

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">


                {{-- Low Stock Products --}}

                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4">

                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600">

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 9v4m0 4h.01M10.3 3h3.4L21 17.7A2 2 0 0119.3 21H4.7A2 2 0 013 17.7L10.3 3z"
                                />
                            </svg>

                        </div>

                        <div>

                            <h2 class="text-lg font-bold text-gray-800">
                                {{ __('messages.low_stock_products') }}
                            </h2>

                        </div>

                    </div>


                    <div class="p-6">

                        <table class="w-full">

                            <thead>

                                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400">

                                    <th class="pb-3">
                                        {{ __('messages.product') }}
                                    </th>

                                    <th class="pb-3 text-center">
                                        {{ __('messages.quantity') }}
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($lowStockProducts as $product)

                                    <tr class="border-t border-gray-100 transition hover:bg-gray-50">

                                        <td class="py-3 font-medium text-gray-700">

                                            {{ $product->name }}

                                        </td>


                                        <td class="text-center">

                                            <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">

                                                {{ $product->quantity }}

                                            </span>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="2"
                                            class="py-8 text-center text-sm text-gray-500"
                                        >
                                            {{ __('messages.no_low_stock_products') }}
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>



                {{-- Latest Sales --}}

                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4">

                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600">

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3 3h2l2.4 11.2a2 2 0 002 1.6h7.8a2 2 0 001.9-1.4L21 7H6"
                                />

                                <circle cx="9" cy="20" r="1" />
                                <circle cx="18" cy="20" r="1" />

                            </svg>

                        </div>

                        <h2 class="text-lg font-bold text-gray-800">
                            {{ __('messages.latest_sales') }}
                        </h2>

                    </div>


                    <div class="p-6">

                        <table class="w-full">

                            <thead>

                                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400">

                                    <th class="pb-3">
                                        {{ __('messages.invoice') }}
                                    </th>

                                    <th class="pb-3">
                                        {{ __('messages.total') }}
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($latestSales as $sale)

                                    <tr class="border-t border-gray-100 transition hover:bg-gray-50">

                                        <td class="py-3 font-medium text-gray-700">

                                            {{ $sale->invoice_number }}

                                        </td>

                                        <td class="font-semibold text-gray-800">

                                            {{ number_format($sale->total,2) }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="2"
                                            class="py-8 text-center text-sm text-gray-500"
                                        >
                                            {{ __('messages.no_sales') }}
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>



                {{-- Latest Purchases --}}

                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4">

                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">

                            <svg
                                class="h-5 w-5"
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

                        </div>

                        <h2 class="text-lg font-bold text-gray-800">
                            {{ __('messages.latest_purchases') }}
                        </h2>

                    </div>


                    <div class="p-6">

                        <table class="w-full">

                            <thead>

                                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400">

                                    <th class="pb-3">
                                        {{ __('messages.invoice') }}
                                    </th>

                                    <th class="pb-3">
                                        {{ __('messages.total') }}
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($latestPurchases as $purchase)

                                    <tr class="border-t border-gray-100 transition hover:bg-gray-50">

                                        <td class="py-3 font-medium text-gray-700">

                                            {{ $purchase->invoice_number }}

                                        </td>

                                        <td class="font-semibold text-gray-800">

                                            {{ number_format($purchase->total,2) }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="2"
                                            class="py-8 text-center text-sm text-gray-500"
                                        >
                                            {{ __('messages.no_purchases') }}
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


            </div>



            {{-- ========================================================= --}}
            {{-- TOP SELLING PRODUCTS --}}
            {{-- ========================================================= --}}

            <div class="mt-8 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4">

                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"
                            />
                        </svg>

                    </div>

                    <h2 class="text-lg font-bold text-gray-800">
                        {{ __('messages.top_selling_products') }}
                    </h2>

                </div>


                <div class="p-6">

                    <table class="w-full">

                        <thead>

                            <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400">

                                <th class="pb-3">
                                    {{ __('messages.product') }}
                                </th>

                                <th class="pb-3">
                                    {{ __('messages.sold_quantity') }}
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($topProducts as $item)

                                <tr class="border-t border-gray-100 transition hover:bg-gray-50">

                                    <td class="py-3 font-medium text-gray-700">

                                        {{ $item->product?->name ?? __('messages.deleted_product') }}

                                    </td>


                                    <td>

                                        <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">

                                            {{ $item->total_quantity }}

                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="2"
                                        class="py-8 text-center text-sm text-gray-500"
                                    >
                                        {{ __('messages.no_data') }}
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- EXPIRING PRODUCTS --}}
            {{-- ========================================================= --}}

            <div class="mt-8 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-4">

                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v4m0 4h.01M10.3 3h3.4L21 17.7A2 2 0 0119.3 21H4.7A2 2 0 013 17.7L10.3 3z"
                            />
                        </svg>

                    </div>

                    <div>

                        <h2 class="text-lg font-bold text-red-600">
                            {{ __('messages.expiring_products') }}
                        </h2>

                    </div>

                </div>


                <div class="p-6">

                    <table class="w-full">

                        <thead>

                            <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-400">

                                <th class="pb-3">
                                    {{ __('messages.product') }}
                                </th>

                                <th class="pb-3">
                                    {{ __('messages.expiry_date') }}
                                </th>

                                <th class="pb-3">
                                    {{ __('messages.remaining') }}
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        @forelse($expiringProducts as $product)

                            @php

                            $expire = \Carbon\Carbon::parse(
                                $product->purchaseItems->first()->expiry_date
                            );

                            $days = \Carbon\Carbon::now()
                                ->startOfDay()
                                ->diffInDays(
                                    $expire->copy()->startOfDay()
                                );

                            @endphp


                            <tr class="border-t border-gray-100 transition hover:bg-gray-50">

                                <td class="py-3 font-medium text-gray-700">

                                    {{ $product->name }}

                                </td>


                                <td class="text-gray-600">

                                    {{ $expire->format('Y-m-d') }}

                                </td>


                                <td>

                                    @if($days <= 7)

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">

                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>

                                            {{ $days }} {{ __('messages.days') }}

                                        </span>

                                    @elseif($days <= 15)

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-700">

                                            <span class="h-1.5 w-1.5 rounded-full bg-yellow-500"></span>

                                            {{ $days }} {{ __('messages.days') }}

                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">

                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>

                                            {{ $days }} {{ __('messages.days') }}

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="3"
                                    class="py-8 text-center text-sm text-gray-500"
                                >
                                    {{ __('messages.no_expiring_products') }}
                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- CHARTS --}}
            {{-- ========================================================= --}}

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">


                {{-- Sales Chart --}}

                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                    <div class="mb-6 flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-600">

                            <svg
                                class="h-5 w-5"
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

                        </div>

                        <div>

                            <h2 class="text-lg font-bold text-gray-800">

                                {{ __('messages.sales_last_7_days') }}

                            </h2>

                            <p class="text-xs text-gray-400">
                                {{ __('messages.sales') }}
                            </p>

                        </div>

                    </div>


                    <div class="h-72">

                        <canvas id="salesChart"></canvas>

                    </div>

                </div>



                {{-- Purchases Chart --}}

                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                    <div class="mb-6 flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">

                            <svg
                                class="h-5 w-5"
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

                        </div>

                        <div>

                            <h2 class="text-lg font-bold text-gray-800">

                                {{ __('messages.purchases_last_7_days') }}

                            </h2>

                            <p class="text-xs text-gray-400">
                                {{ __('messages.purchases') }}
                            </p>

                        </div>

                    </div>


                    <div class="h-72">

                        <canvas id="purchasesChart"></canvas>

                    </div>

                </div>


            </div>


        </div>

    </div>





@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>

const salesData = @json($salesChart);

const purchasesData = @json($purchasesChart);





new Chart(document.getElementById('salesChart'), {

    type: 'line',

    data: {

        labels: salesData.map(item => item.date),

        datasets: [{

            label: "{{ __('messages.sales') }}",

            data: salesData.map(item => item.total),

            borderWidth: 3,

            tension: 0.4,

            fill: false,

            pointRadius: 4,

            pointHoverRadius: 6

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                display: true

            }

        },

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});







new Chart(document.getElementById('purchasesChart'), {

    type: 'line',

    data: {

        labels: purchasesData.map(item => item.date),

        datasets: [{

            label: "{{ __('messages.purchases') }}",

            data: purchasesData.map(item => item.total),

            borderWidth: 3,

            tension: 0.4,

            fill: false,

            pointRadius: 4,

            pointHoverRadius: 6

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                display: true

            }

        },

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});



</script>


@endpush




</x-app-layout>
