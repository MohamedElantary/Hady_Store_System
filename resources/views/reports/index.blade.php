<x-app-layout>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl">
                        📊
                    </div>

                    <div>

                        <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                            {{ __('messages.reports') }}
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('messages.reports') }}
                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- Filters Card --}}
        <form
            method="GET"
            class="mb-8 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
        >

            {{-- Card Header --}}
            <div class="flex items-center gap-3 border-b border-gray-200 px-6 py-5">

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100 text-xl">
                    🔎
                </div>

                <div>

                    <h2 class="text-lg font-bold text-gray-800">
                        {{ __('messages.filter') }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ __('messages.reports') }}
                    </p>

                </div>

            </div>


            {{-- Filters --}}
            <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-3">

                <div>

                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        {{ __('messages.from_date') }}
                    </label>

                    <input
                        type="date"
                        name="from_date"
                        value="{{ request('from_date') }}"
                        class="w-full rounded-lg border-gray-300 px-4 py-2.5 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        {{ __('messages.to_date') }}
                    </label>

                    <input
                        type="date"
                        name="to_date"
                        value="{{ request('to_date') }}"
                        class="w-full rounded-lg border-gray-300 px-4 py-2.5 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                <div class="flex items-end">

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white shadow-sm transition hover:bg-indigo-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >

                        <span>
                            🔎
                        </span>

                        {{ __('messages.filter') }}

                    </button>

                </div>

            </div>

        </form>


        {{-- Summary Cards --}}
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-5">


            {{-- Sales --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="p-6">

                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-100 text-xl">
                        🛒
                    </div>

                    <p class="text-sm font-semibold text-gray-500">
                        {{ __('messages.sales') }}
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($summary['salesTotal'], 2) }}
                    </h2>

                </div>

            </div>


            {{-- Purchases --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="p-6">

                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-100 text-xl">
                        📥
                    </div>

                    <p class="text-sm font-semibold text-gray-500">
                        {{ __('messages.purchases') }}
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($summary['purchasesTotal'], 2) }}
                    </h2>

                </div>

            </div>


            {{-- Profit --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="p-6">

                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 text-xl">
                        📈
                    </div>

                    <p class="text-sm font-semibold text-gray-500">
                        {{ __('messages.profit') }}
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-green-600">
                        {{ number_format($summary['profit'], 2) }}
                    </h2>

                </div>

            </div>


            {{-- Customer Due --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="p-6">

                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-red-100 text-xl">
                        👥
                    </div>

                    <p class="text-sm font-semibold text-gray-500">
                        {{ __('messages.customer_due') }}
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-red-600">
                        {{ number_format($summary['customerDue'], 2) }}
                    </h2>

                </div>

            </div>


            {{-- Supplier Due --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="p-6">

                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-orange-100 text-xl">
                        🚚
                    </div>

                    <p class="text-sm font-semibold text-gray-500">
                        {{ __('messages.supplier_due') }}
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-orange-600">
                        {{ number_format($summary['supplierDue'], 2) }}
                    </h2>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
