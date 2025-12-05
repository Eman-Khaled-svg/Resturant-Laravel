{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

@extends('layouts.admin_layout')
@section('content')

<h1 class='text-center mt-5 '>Admin Dashboard</h1>
<p class="d-flex justify-content-center align-items-center" style="font-size: 100px; margin-top: 80px; border: 2px solid red; background-color: yellow; border-radius: 8px;">this is Admin</p>

@endsection