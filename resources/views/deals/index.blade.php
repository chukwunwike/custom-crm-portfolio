<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Sales Pipeline') }}
        </h2>
    </x-slot>

    <div class="py-6 h-[calc(100vh-140px)]">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 h-full flex gap-4 overflow-x-auto pb-4">
            
            @foreach($stages as $stage)
            <div class="w-80 flex-shrink-0 flex flex-col bg-gray-100 rounded-lg">
                <div class="p-3 font-semibold text-gray-700 bg-gray-200 rounded-t-lg border-b border-gray-300">
                    {{ $stage }} 
                    <span class="text-xs text-gray-500 float-right mt-1">
                        {{ $deals->has($stage) ? $deals[$stage]->count() : 0 }}
                    </span>
                </div>
                
                <div class="flex-1 p-2 space-y-3 overflow-y-auto">
                    @if($deals->has($stage))
                        @foreach($deals[$stage] as $deal)
                            <div class="bg-white p-3 rounded shadow-sm border border-gray-200">
                                <form action="{{ route('deals.update', $deal->id) }}" method="POST" class="mb-2">
                                    @csrf @method('PUT')
                                    <div class="font-medium text-gray-900 mb-1 text-sm leading-tight">{{ $deal->name }}</div>
                                    <div class="text-green-600 font-bold mb-2">${{ number_format($deal->expected_revenue) }}</div>
                                    <div class="text-xs text-gray-500 mb-2 truncate">
                                        {{ $deal->contact->full_name ?? 'N/A' }} 
                                        @if($deal->contact && $deal->contact->company)
                                            - {{ $deal->contact->company->name }}
                                        @endif
                                    </div>
                                    <select name="stage" onchange="this.form.submit()" class="text-xs border-gray-300 rounded block w-full py-1">
                                        @foreach($stages as $s)
                                            <option value="{{ $s }}" {{ $s === $deal->stage ? 'selected' : '' }}>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center p-4 text-xs text-gray-400 border-2 border-dashed border-gray-300 rounded">
                            No deals in this stage
                        </div>
                    @endif
                </div>
            </div>
            @endforeach

        </div>
    </div>
</x-app-layout>
