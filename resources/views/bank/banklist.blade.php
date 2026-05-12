<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bank Accounts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Card Container -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100" id = "BAN">

                    <h2 class="text-2xl font-bold text-center mb-6">Bank Accounts List</h2>

                    <div class="overflow-x-auto">
                        <table id = "account-table" class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" >
                            <thead class="bg-gray-800 text-white">
                                <tr>
                                    <th class="px-6 py-3 text-center text-sm font-medium uppercase">Account ID</th>
                                    <th class="px-6 py-3 text-center text-sm font-medium uppercase">Customer Name</th>
                                    <th class="px-6 py-3 text-center text-sm font-medium uppercase">Branch ID</th>
                                    <th class="px-6 py-3 text-center text-sm font-medium uppercase">Account Type</th>
                                    <th class="px-6 py-3 text-center text-sm font-medium uppercase">Balance</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
                                @if(!empty($banks) && count($banks) > 0)
                                    @foreach($banks as $bank)
                                        <tr class="hover:bg-gray-100 dark:hover:bg-gray-700">
                                            <td class="px-6 py-4 text-center">{{ $bank->account_id }}</td>
                                            <td class="px-6 py-4 text-center">{{ $bank->last_name}} {{ $bank->last_name }}</td>
                                            <td class="px-6 py-4 text-center">{{ $bank->branch_id }}</td>
                                            <td class="px-6 py-4 text-center">{{ $bank->account_type }}</td>
                                            <td class="px-6 py-4 text-center">₱ {{ number_format($bank->balance, 2) }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="px-6 py-4 text-center" colspan="5">No accounts found</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>