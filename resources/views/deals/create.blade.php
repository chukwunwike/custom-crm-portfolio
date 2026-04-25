<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Deal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('deals.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-medium">Deal Name</label>
                        <input type="text" name="name" class="w-full border rounded" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium">Expected Revenue</label>
                        <input type="number" name="expected_revenue" class="w-full border rounded">
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium">Contact ID</label>
                        <input type="number" name="contact_id" class="w-full border rounded" required>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create Deal</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
