@extends('layouts.app')

@section('title', 'Edit Expense - ExSPLicIT')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white">
    <x-navbar />

    <div class="pt-24 pb-16 px-6">
        <div class="max-w-2xl mx-auto">
            <x-bento-card variant="form">
                <h2 class="text-green-900 mb-6">Edit Expense</h2>

                @if($errors->any())
                    <x-alert type="error" class="mb-6">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-alert>
                @endif

                <form method="POST" action="{{ route('expenses.update', $expense) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-input
                        label="Expense Title"
                        name="title"
                        value="{{ old('title', $expense->title) }}"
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
                        >{{ old('description', $expense->description) }}</textarea>
                    </div>

                    <x-input
                        label="Amount (₱)"
                        type="number"
                        name="amount"
                        value="{{ old('amount', $expense->amount) }}"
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
                        value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                        :error="$errors->first('expense_date')"
                        required
                    />

                    <div class="bg-gray-50 p-4 rounded-2xl">
                        <p class="text-sm text-gray-600">
                            <strong>Note:</strong> Paid by and Split type cannot be changed after creation.
                        </p>
                        <p class="text-sm text-gray-500 mt-2">
                            Paid by: <strong>{{ $expense->payer->name }}</strong> • 
                            Split: <strong>{{ ucfirst($expense->split_type) }}</strong>
                        </p>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <x-button type="submit" class="flex-1">
                            Update Expense
                        </x-button>
                        <x-button variant="secondary" href="{{ route('expenses.show', $expense) }}" class="flex-1">
                            Cancel
                        </x-button>
                    </div>
                </form>
            </x-bento-card>
        </div>
    </div>
</div>
@endsection
