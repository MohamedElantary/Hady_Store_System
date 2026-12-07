<x-app-layout>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Success Message --}}
        @if(session('success'))

            <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-700 shadow-sm">

                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100 text-lg">
                    ✓
                </div>

                <div>
                    <p class="font-semibold">
                        {{ session('success') }}
                    </p>
                </div>

            </div>

        @endif


        {{-- Page Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl">
                        👥
                    </div>

                    <div>

                        <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                            {{ __('messages.customers') }}
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('messages.customers') }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- Add Customer --}}
            <a
                href="{{ route('customers.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm transition duration-200 hover:bg-indigo-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >

                <span class="text-lg">
                    +
                </span>

                {{ __('messages.add_customer') }}

            </a>

        </div>


        {{-- Customers Card --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            {{-- Card Header --}}
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">

                <div>

                    <h2 class="text-lg font-bold text-gray-800">
                        {{ __('messages.customers') }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ $customers->count() }}
                        {{ __('messages.customers') }}
                    </p>

                </div>


                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100 text-xl">
                    👥
                </div>

            </div>


            {{-- Table --}}
            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    {{-- Table Header --}}
                    <thead class="bg-gray-50">

                        <tr>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                #
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.name') }}
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.phone') }}
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.balance') }}
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.status') }}
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                {{ __('messages.actions') }}
                            </th>

                        </tr>

                    </thead>


                    {{-- Table Body --}}
                    <tbody class="divide-y divide-gray-100 bg-white">

                        @forelse($customers as $customer)

                            <tr class="group transition duration-150 hover:bg-indigo-50/40">

                                {{-- Number --}}
                                <td class="whitespace-nowrap px-6 py-4">

                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-sm font-semibold text-gray-600 transition group-hover:bg-indigo-100 group-hover:text-indigo-700">

                                        {{ $customers->firstItem() + $loop->index }}

                                    </span>

                                </td>


                                {{-- Name --}}
                                <td class="whitespace-nowrap px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-100 text-lg">
                                            👤
                                        </div>

                                        <div>

                                            <p class="font-semibold text-gray-800">
                                                {{ $customer->name }}
                                            </p>

                                        </div>

                                    </div>

                                </td>


                                {{-- Phone --}}
                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">

                                    {{ $customer->phone }}

                                </td>


                                {{-- Balance --}}
                                <td class="whitespace-nowrap px-6 py-4">

                                    @if($customer->balance > 0)

                                        <span class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700">

                                            <span class="h-2 w-2 rounded-full bg-red-500"></span>

                                            {{ number_format($customer->balance, 2) }}

                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-2 rounded-full bg-green-100 px-3 py-1.5 text-sm font-medium text-green-700">

                                            <span class="h-2 w-2 rounded-full bg-green-500"></span>

                                            0.00

                                        </span>

                                    @endif

                                </td>


                                {{-- Status --}}
                                <td class="whitespace-nowrap px-6 py-4">

                                    @if($customer->is_active)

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
                                <td class="whitespace-nowrap px-6 py-4 text-center">

                                    <div class="flex flex-wrap items-center justify-center gap-2">


                                        {{-- Show --}}
                                        <a
                                            href="{{ route('customers.show', $customer) }}"
                                            class="inline-flex items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100"
                                        >

                                            <span>
                                                👁️
                                            </span>

                                            {{ __('messages.show') }}

                                        </a>


                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('customers.edit', $customer) }}"
                                            class="inline-flex items-center gap-2 rounded-lg bg-yellow-50 px-3 py-2 text-sm font-semibold text-yellow-700 transition hover:bg-yellow-100"
                                        >

                                            <span>
                                                ✏️
                                            </span>

                                            {{ __('messages.edit') }}

                                        </a>


                                        {{-- Statement --}}
                                        <a
                                            href="{{ route('customers.statement', $customer) }}"
                                            class="inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100"
                                        >

                                            <span>
                                                📄
                                            </span>

                                            {{ __('messages.Statement') }}

                                        </a>


                                        {{-- Delete --}}
                                        <form
                                            action="{{ route('customers.destroy', $customer) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('{{ __('messages.are_you_sure') }}')"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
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
                                    colspan="6"
                                    class="px-6 py-16 text-center"
                                >

                                    <div class="flex flex-col items-center justify-center">

                                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-3xl">
                                            👥
                                        </div>

                                        <p class="font-semibold text-gray-700">
                                            {{ __('messages.no_customers_found') }}
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Pagination --}}
        <div class="mt-6">

            {{ $customers->links() }}

        </div>

    </div>

</x-app-layout>
