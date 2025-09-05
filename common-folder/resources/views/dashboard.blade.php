<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 relative z-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-50">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg relative z-50">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            @php
                $role = auth()->user()->role;
            @endphp

          

            <!-- Buttons container -->
            <div class="mt-6 relative z-50 space-x-4">
                @if($role === 1)
                    <!-- Admin (1): 3 buttons -->
                    <a href="{{ route('hospital.dashboard') }}"
                       class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded shadow relative z-50">
                        Hospital Dashboard
                    </a>

                    <a href="{{ url('/') }}"
                       class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded shadow relative z-50">
                        Website
                    </a>

                    <a href="{{ route('admin.dashboard') }}"
                       class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded shadow relative z-50">
                        Admin Dashboard
                    </a>
                @elseif($role === 2)
                    <!-- Hospital (2): 2 buttons -->
                    <a href="{{ route('hospital.dashboard') }}"
                       class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded shadow relative z-50">
                        Hospital Dashboard
                    </a>

                    <a href="{{ url('/') }}"
                       class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded shadow relative z-50">
                        Website
                    </a>
                @else
                    <!-- User (0) or other: 1 button -->
                    <a href="{{ url('/') }}"
                       class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded shadow relative z-50">
                        Website
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
