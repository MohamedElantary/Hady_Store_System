<x-app-layout>

<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- Page Header --}}
    <div class="mb-6 flex items-center justify-between">

        <h1 class="text-2xl font-bold text-gray-800">
            {{ __('messages.sales') }}
        </h1>

        <a
            href="{{ route('sales.create') }}"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 font-semibold text-white shadow-sm transition hover:bg-indigo-700"
        >
            + {{ __('messages.new_sale') }}
        </a>

    </div>


    {{-- Success Message --}}
    @if(session('success'))

        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700 shadow-sm">

            {{ session('success') }}

        </div>

    @endif


    {{-- Search / Filter --}}
    <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">

        <form
            action="{{ route('sales.index') }}"
            method="GET"
        >

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-6">


                {{-- From Date --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        From Date
                    </label>

                    <input
                        type="date"
                        name="from_date"
                        value="{{ request('from_date') }}"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- To Date --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        To Date
                    </label>

                    <input
                        type="date"
                        name="to_date"
                        value="{{ request('to_date') }}"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- Invoice --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Invoice
                    </label>

                    <input
                        type="text"
                        name="invoice_number"
                        value="{{ request('invoice_number') }}"
                        placeholder="SAL000001"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- Customer --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Customer
                    </label>

                    <input
                        type="text"
                        name="customer"
                        value="{{ request('customer') }}"
                        placeholder="Customer Name"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- Payment --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Payment
                    </label>

                    <select
                        name="payment_method"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option value="">
                            All
                        </option>

                        <option
                            value="Cash"
                            @selected(request('payment_method') == 'Cash')
                        >
                            Cash
                        </option>

                        <option
                            value="Vodafone Cash"
                            @selected(request('payment_method') == 'Vodafone Cash')
                        >
                            Vodafone Cash
                        </option>

                    </select>

                </div>


                {{-- Buttons --}}
                <div class="flex items-end gap-2">

                    <button
                        type="submit"
                        class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-xl border-0 bg-indigo-600 px-4 font-semibold leading-none text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        🔎
                        Search
                    </button>

                    <a
                        href="{{ route('sales.index') }}"
                        class="inline-flex h-11 flex-1 items-center justify-center rounded-xl bg-gray-500 px-4 font-semibold leading-none text-white shadow-sm transition hover:bg-gray-600"
                    >
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </div>


    {{-- Sales Table --}}
    <div class="overflow-hidden rounded-xl bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200">

                {{-- Table Header --}}
                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                            {{ __('messages.invoice') }}
                        </th>

                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                            {{ __('messages.customer') }}
                        </th>

                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                            {{ __('messages.date') }}
                        </th>

                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                            {{ __('messages.total') }}
                        </th>

                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                            {{ __('messages.paid') }}
                        </th>

                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                            {{ __('messages.due') }}
                        </th>

                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                            {{ __('messages.actions') }}
                        </th>

                    </tr>

                </thead>


                {{-- Table Body --}}
                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($sales as $sale)

                        <tr class="transition hover:bg-gray-50">

                            {{-- Invoice --}}
                            <td class="px-6 py-4 font-semibold text-gray-800">

                                {{ $sale->invoice_number }}

                            </td>


                            {{-- Customer --}}
                            <td class="px-6 py-4 text-gray-700">

                                {{ $sale->customer?->name ?? __('messages.cash_customer') }}

                            </td>


                            {{-- Date --}}
                            <td class="px-6 py-4 text-center text-gray-600">

                                {{ $sale->sale_date->format('Y-m-d') }}

                            </td>


                            {{-- Total --}}
                            <td class="px-6 py-4 text-center font-medium text-gray-800">

                                {{ number_format($sale->total, 2) }}

                            </td>


                            {{-- Paid --}}
                            <td class="px-6 py-4 text-center text-green-600">

                                {{ number_format($sale->paid, 2) }}

                            </td>


                            {{-- Due --}}
                            <td class="px-6 py-4 text-center">

                                @if($sale->due > 0)

                                    <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-600">

                                        {{ number_format($sale->due, 2) }}

                                    </span>

                                @else

                                    <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-600">

                                        0.00

                                    </span>

                                @endif

                            </td>


                            {{-- Actions --}}
                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">


                                    {{-- Show --}}
                                    <a
                                        href="{{ route('sales.show', $sale) }}"
                                        class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700"
                                    >

                                        {{ __('messages.show') }}

                                    </a>


                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('sales.edit', $sale) }}"
                                        class="rounded-lg bg-yellow-500 px-3 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-yellow-600"
                                    >

                                        {{ __('messages.edit') }}

                                    </a>


                                    {{-- Delete --}}
                                    <form
                                        action="{{ route('sales.destroy', $sale) }}"
                                        method="POST"
                                        onsubmit="return confirm('{{ __('messages.delete_sale_confirm') }}')"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-red-700"
                                        >

                                            {{ __('messages.delete') }}

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-6 py-10 text-center text-gray-500"
                            >

                                {{ __('messages.no_sales_found') }}

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- Pagination --}}
    <div class="mt-6">

        {{ $sales->links() }}

    </div>

</div>

</x-app-layout>
