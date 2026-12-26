@extends('layout/app')

@section('content')
    <main class="mx-auto mt-16 max-w-lg px-6 py-12">
        <h1 class="text-2xl font-bold text-gray-900">Confirm your password</h1>
        <p class="mt-4 text-sm text-gray-600">
            Please confirm your password before continuing.
        </p>

        @include('components/alerts/alert')

        <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="password" class="block text-sm font-medium text-gray-900">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                    class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <button type="submit"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Confirm password
            </button>
        </form>
    </main>
@endsection
