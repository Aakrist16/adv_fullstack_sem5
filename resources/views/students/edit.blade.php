@extends('components.layouts.app')

@section('title', 'Edit Student')

@section('content')

    <x-navbar />

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                Edit Student
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Update the student information below.
            </p>
        </div>

        <x-alert />

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('students.update', $student->id) }}" method="POST">

                @csrf
                @method('PUT')

                <x-students.form :student="$student" />

                <div class="mt-6 flex flex-wrap items-center gap-3">

                    <button
                        type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                    >
                        Update Student
                    </button>

                    <a
                        href="{{ route('students.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100"
                    >
                        Back to Students
                    </a>

                </div>

            </form>

        </div>

    </div>

    <x-footer />

@endsection
