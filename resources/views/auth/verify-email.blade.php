@extends('layout/app')

@section('content')
    <main class="mx-auto mt-16 max-w-lg px-6 py-12">
        <h1 class="text-2xl font-bold text-gray-900">Verify your email address</h1>
        <p class="mt-4 text-sm text-gray-600">
            Before continuing, please verify your email address using the link we sent you.
            If you did not receive the email, request another one below.
        </p>

        @if (session('status') === 'verification-link-sent')
            <p class="mt-4 text-sm font-medium text-green-700">
                A new verification link has been sent to your email address.
            </p>
        @endif

        <div class="mt-6 flex items-center gap-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Resend verification email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-semibold text-gray-700 hover:text-gray-900">
                    Sign out
                </button>
            </form>
        </div>
    </main>
@endsection
