<x-app-layout>

<div class="py-12">
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-6">Create Account</h2>

    <form action="{{ route('customerlist.store') }}" method="POST" class="space-y-4">

        @csrf

        <!-- CUSTOMER -->
        <div>
            <label class="block text-sm font-medium">Customer</label>
            <select name="customer_id" class="w-full border rounded p-2">
                @foreach($customers as $c)
                    <option value="{{ $c->id }}">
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
                    <option value="{{ $b->branch_id }}">
                        {{ $b->branch_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- TYPE -->
        <div>
            <label class="block text-sm font-medium">Account Type</label>
            <input type="text" name="account_type"
                   class="w-full border rounded p-2"
                   placeholder="Savings / Checking">
        </div>

        <!-- BALANCE -->
        <div>
            <label class="block text-sm font-medium">Balance</label>
            <input type="number" name="balance"
                   class="w-full border rounded p-2">
        </div>

        <!-- BUTTON -->
        <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">
            Save Account
        </button>

    </form>

</div>
</div>

</x-app-layout>