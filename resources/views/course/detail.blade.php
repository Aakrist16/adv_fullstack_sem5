@extends('components.layouts.app')

@section('title', 'Course Details')

@section('content')

    <x-navbar />

    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                Course Details
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                View complete information about this course.
            </p>
        </div>

        <x-alert />

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">Course ID</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $course->id }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Course Name</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $course->name }}</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm font-medium text-gray-500">Description</p>
                    <p class="mt-1 text-gray-800">{{ $course->description ?: 'No description available.' }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Duration</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $course->duration }} days</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Fee</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">Rs. {{ $course->fee }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Difficulty</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $course->difficulty }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Status</p>
                    <span class="mt-1 inline-block rounded-full px-3 py-1 text-sm font-medium {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

            </div>

            <div class="mt-8 flex flex-wrap gap-3 border-t border-gray-200 pt-6">

                <a href="{{ route('courses.edit', $course) }}"
                   class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

    <x-footer />

@endsection
