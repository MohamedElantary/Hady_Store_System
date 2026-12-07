
<x-app-layout>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Success Message --}}
        @if(session('success'))

            <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-700 shadow-sm">

                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100 text-lg">
                    ✓
                </div>

                <p class="font-semibold">
                    {{ session('success') }}
                </p>

            </div>

        @endif


        {{-- Page Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl">
                        📦
                    </div>

                    <div>

                        <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                            {{ __('messages.products') }}
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('messages.products') }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- Add Product --}}
            <a
                href="{{ route('products.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm transition duration-200 hover:bg-indigo-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >

                <span class="text-lg">
                    +
                </span>

                {{ __('messages.add_product') }}

            </a>

        </div>


        {{-- Products Card --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">


            {{-- Card Header --}}
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">

                <div>

                    <h2 class="text-lg font-bold text-gray-800">
                        {{ __('messages.products') }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ $products->total() }}
                        {{ __('messages.products') }}
                    </p>

                </div>


                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100 text-xl">
                    📦
                </div>

            </div>


            {{-- Table --}}
            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.image') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.name') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.category') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.brand') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.unit') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.purchase_price') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.sale_price') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.quantity') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.expiry_date') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.status') }}
                            </th>

                            <th class="whitespace-nowrap px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.actions') }}
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100 bg-white">

                        @forelse($products as $product)

                            <tr class="group transition duration-150 hover:bg-indigo-50/40">


                                {{-- Image --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    @if($product->image)

                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="h-14 w-14 rounded-xl border border-gray-200 object-cover shadow-sm transition duration-200 group-hover:scale-105"
                                        >

                                    @else

                                        <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-gray-200 bg-gray-100 text-xs text-gray-400">
                                            {{ __('messages.not_available') }}
                                        </div>

                                    @endif

                                </td>


                                {{-- Name --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-100 text-lg">
                                            📦
                                        </div>

                                        <span class="font-semibold text-gray-800">
                                            {{ $product->name }}
                                        </span>

                                    </div>

                                </td>


                                {{-- Category --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <span class="rounded-lg bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-700">
                                        {{ $product->category->name }}
                                    </span>

                                </td>


                                {{-- Brand --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <span class="rounded-lg bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-700">
                                        {{ $product->brand->name }}
                                    </span>

                                </td>


                                {{-- Unit --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <span class="rounded-lg bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-700">
                                        {{ $product->unit->name }}
                                    </span>

                                </td>


                                {{-- Purchase Price --}}
                                <td class="whitespace-nowrap px-5 py-4 text-center">

                                    <span class="font-semibold text-gray-700">
                                        {{ number_format($product->purchase_price, 2) }}
                                    </span>

                                </td>


                                {{-- Sale Price --}}
                                <td class="whitespace-nowrap px-5 py-4 text-center">

                                    <span class="font-bold text-indigo-600">
                                        {{ number_format($product->sale_price, 2) }}
                                    </span>

                                </td>


                                {{-- Quantity --}}
                                <td class="whitespace-nowrap px-5 py-4 text-center">

                                    @if($product->quantity <= $product->reorder_level)

                                        <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-700">
                                            {{ $product->quantity }}
                                        </span>

                                    @else

                                        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-700">
                                            {{ $product->quantity }}
                                        </span>

                                    @endif

                                </td>


                                {{-- Expiry Date --}}
                                <td class="whitespace-nowrap px-5 py-4 text-center">

                                    @if($product->nearest_expire_date)

                                        @php

                                            $days = now()->diffInDays(
                                                \Carbon\Carbon::parse($product->nearest_expire_date),
                                                false
                                            );

                                        @endphp


                                        @if($days <= 30)

                                            <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700">

                                                {{ \Carbon\Carbon::parse($product->nearest_expire_date)->format('Y-m-d') }}

                                            </span>

                                        @else

                                            <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1.5 text-sm font-medium text-green-700">

                                                {{ \Carbon\Carbon::parse($product->nearest_expire_date)->format('Y-m-d') }}

                                            </span>

                                        @endif

                                    @else

                                        <span class="text-gray-400">
                                            —
                                        </span>

                                    @endif

                                </td>


                                {{-- Status --}}
                                <td class="whitespace-nowrap px-5 py-4 text-center">

                                    @if($product->is_active)

                                        <span class="inline-flex items-center gap-2 rounded-full bg-green-100 px-3 py-1.5 text-sm font-medium text-green-700">

                                            <span class="h-2 w-2 rounded-full bg-green-500"></span>

                                            {{ __('messages.active') }}

                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700">

                                            <span class="h-2 w-2 rounded-full bg-red-500"></span>

                                            {{ __('messages.inactive') }}

                                        </span>

                                    @endif

                                </td>


                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-5 py-4 text-center">

                                    <div class="flex items-center justify-center gap-2">


                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('products.edit', $product) }}"
                                            class="inline-flex items-center gap-2 rounded-lg bg-yellow-50 px-3 py-2 text-sm font-semibold text-yellow-700 transition hover:bg-yellow-100"
                                        >

                                            <span>
                                                ✏️
                                            </span>

                                            {{ __('messages.edit') }}

                                        </a>


                                        {{-- Delete --}}
                                        <form
                                            action="{{ route('products.destroy', $product) }}"
                                            method="POST"
                                            class="inline"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                onclick="return confirm('{{ __('messages.delete_product_confirm') }}')"
                                                class="inline-flex items-center gap-2 rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100"
                                            >

                                                <span>
                                                    🗑️
                                                </span>

                                                {{ __('messages.delete') }}

                                            </button>

                                        </form>

                                    </div>

                                </td>


                            </tr>


                        @empty

                            <tr>

                                <td
                                    colspan="11"
                                    class="px-6 py-16 text-center"
                                >

                                    <div class="flex flex-col items-center justify-center">

                                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-3xl">
                                            📦
                                        </div>

                                        <p class="font-semibold text-gray-700">
                                            {{ __('messages.no_products_found') }}
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            <div class="border-t border-gray-200 bg-gray-50 px-5 py-4">

                {{ $products->links() }}

            </div>

        </div>

    </div>

</x-app-layout>

