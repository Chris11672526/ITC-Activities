<x-app-layout>

<!-- DATA TABLE STYLES -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- CREATE BUTTON -->
        <a href="{{ route('customerlist.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded inline-block">
            Create Account
        </a>

        <!-- TABLE -->
                    <div class="overflow-x-auto mt-6 bg-white shadow rounded-lg">

                <table id="accountsTable" class="min-w-full text-sm text-gray-800">

                    <!-- HEADER -->
                    <thead class="bg-gray-900 text-white text-sm uppercase">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Customer</th>
                            <th class="px-4 py-3 text-left">Branch</th>
                            <th class="px-4 py-3 text-left">Type</th>
                            <th class="px-4 py-3 text-left">Balance</th>
                            <th class="px-4 py-3 text-left">Date Opened</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-gray-200">

                        @foreach($accounts as $account)
                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3 text-gray-900">
                                {{ $account->account_id }}
                            </td>

                            <td class="px-4 py-3 font-medium text-gray-900">
                                {{ $account->customer }}
                            </td>

                            <td class="px-4 py-3 text-gray-700">
                                {{ $account->branch_name }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded">
                                    {{ $account->account_type }}
                                </span>
                            </td>

                            <td class="px-4 py-3 font-semibold text-green-700">
                                ₱{{ number_format($account->balance, 2) }}
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ \Carbon\Carbon::parse($account->date_opened)->format('M d, Y') }}
                            </td>

                            <td class="px-4 py-3 flex gap-2">

                                <a href="{{ route('customerlist.edit', $account->account_id) }}"
                                class="px-3 py-1 text-xs bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                    Edit
                                </a>

                                <form action="{{ route('customerlist.destroy', $account->account_id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this account?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="px-3 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>
                        @endforeach

                    </tbody>

                </table>
            </div>
    </div>
</div>

<!-- jQuery (required for DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<!-- INIT DATA TABLE -->
<script>
$(document).ready(function () {
    $('#accountsTable').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        ordering: true,
        searching: true
    });
});
</script>

</x-app-layout>