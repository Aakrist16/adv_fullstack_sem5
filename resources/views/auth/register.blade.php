@extends('components.layouts.app')

@section('title', 'Register')

@section('content')

    <div class="flex min-h-screen items-center justify-center bg-gray-100 px-4 py-10">

        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-lg">

            <div class="mb-8 text-center">

                <h1 class="text-3xl font-bold text-gray-900">
                    Create Account
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Register for the Student Management System.
                </p>

            </div>

            <x-alert />

            <form action="{{ route('register') }}" method="POST">

                @csrf

                <div class="mb-5">

                    <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-5">

                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-5">

                    <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-6">

                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-gray-700">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Create Account
                </button>

            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?

                <a
                    href="{{ route('login') }}"
                    class="font-semibold text-blue-600 transition hover:text-blue-800"
                >
                    Login
                </a>
            </p>

        </div>

    </div>

@endsection
