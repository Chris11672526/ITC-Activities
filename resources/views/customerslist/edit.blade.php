<x-app-layout>

<div class="py-12">
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-6">Edit Account</h2>

    <form action="{{ route('customerlist.update', $account->account_id) }}"
          method="POST"
          class="space-y-4">

        @csrf
        @method('PUT')

        <!-- CUSTOMER -->
        <div>
            <label class="block text-sm font-medium">Customer</label>
            <select name="customer_id" class="w-full border rounded p-2">
                @foreach($customers as $c)
                    <option value="{{ $c->id }}"
                        @selected($c->id == $account->customer_id)>
                        {{ $c->first_name }} {{ $c->last_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- BRANCH -->
        <div>
            <label class="block text-sm font-medium">Branch</label>
            <select name="branch_id" class="w-full border rounded p-2">
                @foreach($branches as $b)
                    <option value="{{ $b->branch_id }}"
                        @selected($b->branch_id == $account->branch_id)>
                        {{ $b->branch_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- TYPE -->
        <div>
            <label class="block text-sm font-medium">Account Type</label>
            <input type="text" name="account_type"
                   value="{{ $account->account_type }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- BALANCE -->
        <div>
            <label class="block text-sm font-medium">Balance</label>
            <input type="number" name="balance"
                   value="{{ $account->balance }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- BUTTON -->
        <button class="bg-yellow-500 text-white px-4 py-2 rounded w-full">
            Update Account
        </button>

    </form>

</div>
</div>

</x-app-layout>