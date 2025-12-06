@extends('layouts.app')

@section('title', 'Add Expense - ExSPLicIT')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white">
    <x-navbar />

    <div class="pt-24 pb-16 px-6">
        <div class="max-w-2xl mx-auto">
            <x-bento-card variant="form">
                <h2 class="text-green-900 mb-6">Add New Expense</h2>

                @if($errors->any())
                    <x-alert type="error" class="mb-6">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-alert>
                @endif

                <form method="POST" action="{{ route('expenses.store') }}" class="space-y-5">
                    @csrf

                    <x-input
                        label="Expense Title"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="e.g., Groceries, Electricity Bill"
                        :error="$errors->first('title')"
                        required
                    />

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea
                            name="description"
                            rows="3"
                            class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition-all"
                            placeholder="Additional details about this expense..."
                        >{{ old('description') }}</textarea>
                    </div>

                    <x-input
                        label="Amount (₱)"
                        type="number"
                        name="amount"
                        value="{{ old('amount') }}"
                        placeholder="0.00"
                        step="0.01"
                        min="0.01"
                        :error="$errors->first('amount')"
                        required
                    />

                    <x-input
                        label="Expense Date"
                        type="date"
                        name="expense_date"
                        value="{{ old('expense_date', date('Y-m-d')) }}"
                        :error="$errors->first('expense_date')"
                        required
                    />

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Who Paid? <span class="text-red-500">*</span></label>
                        <select name="paid_by" class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition-all" required>
                            <option value="">Select member</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ old('paid_by') == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Split Type <span class="text-red-500">*</span></label>
                        <select name="split_type" class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition-all" required>
                            <option value="equal" {{ old('split_type', 'equal') == 'equal' ? 'selected' : '' }}>
                                Equal Split (divided among all members)
                            </option>
                            <option value="custom" {{ old('split_type') == 'custom' ? 'selected' : '' }}>
                                Custom Split (coming soon)
                            </option>
                        </select>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <x-button type="submit" class="flex-1">
                            Add Expense
                        </x-button>
                        <x-button variant="secondary" href="{{ route('expenses.index') }}" class="flex-1">
                            Cancel
                        </x-button>
                    </div>
                </form>
            </x-bento-card>
        </div>
    </div>
</div>
@endsection
