@extends('layout/app')

@section('content')
    <main class="mx-auto mt-16 max-w-lg px-6 py-12">
        <h1 class="text-2xl font-bold text-gray-900">Reset your password</h1>
        <p class="mt-4 text-sm text-gray-600">
            Enter your email address and we will send you a password reset link.
        </p>

        @include('components/alerts/alert')

        @if (session('status'))
            <p class="mt-4 text-sm font-medium text-green-700">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-gray-900">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                    class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <button type="submit"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Send reset link
            </button>
        </form>

        <a href="{{ route('login') }}" class="mt-6 inline-block text-sm font-semibold text-indigo-600 hover:text-indigo-500">
            Back to sign in
        </a>
    </main>
@endsection
