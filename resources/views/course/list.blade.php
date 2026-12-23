@extends('components.layouts.app')

@section('title', 'Courses')

@section('content')

    <x-navbar />

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    All Courses
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Manage and view all available courses.
                </p>
            </div>

            <a href="{{ route('courses.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                + Add New Course
            </a>

        </div>

        <x-alert />

        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:max-w-md"
            >

        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">ID</th>
                            <th class="px-6 py-4 font-semibold">Name</th>
                            <th class="px-6 py-4 font-semibold">Duration</th>
                            <th class="px-6 py-4 font-semibold">Fee</th>
                            <th class="px-6 py-4 font-semibold">Difficulty</th>
                            <th class="px-6 py-4 font-semibold">Active</th>
                            <th class="px-6 py-4 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-100">

                        @forelse ($courses as $course)

                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                    {{ $course->id }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-900">
                                    {{ $course->name }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                    {{ $course->duration }} days
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                    Rs. {{ $course->fee }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                    {{ $course->difficulty }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $course->is_active ? 'Yes' : 'No' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        <a href="{{ route('courses.show', $course) }}"
                                           class="font-medium text-blue-600 hover:text-blue-800">
                                            View
                                        </a>

                                        <a href="{{ route('courses.edit', $course) }}"
                                           class="font-medium text-amber-600 hover:text-amber-800">
                                            Edit
                                        </a>

                                        <x-delete-form :action="route('courses.destroy', $course)" />

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <x-footer />

    <script>
        const searchInput = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');

        let searchTimeout;
        let courseController = null;

        // Build table row
        function buildTableRow(course) {
            const row = document.createElement('tr');
            row.className = 'transition hover:bg-gray-50';

            const values = [
                course.id,
                course.name,
                course.duration + ' days',
                'Rs. ' + course.fee,
                course.difficulty,
                course.is_active ? 'Yes' : 'No'
            ];

            values.forEach((value, index) => {
                const cell = document.createElement('td');
                cell.className = 'whitespace-nowrap px-6 py-4 text-gray-600';

                if (index === 1) {
                    cell.className += ' font-medium text-gray-900';
                }

                if (index === 5) {
                    const badge = document.createElement('span');

                    badge.className = course.is_active
                        ? 'rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700'
                        : 'rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700';

                    badge.textContent = value;
                    cell.appendChild(badge);
                } else {
                    cell.textContent = value;
                }

                row.appendChild(cell);
            });

            const actionsCell = document.createElement('td');
            actionsCell.className = 'whitespace-nowrap px-6 py-4';

            const actionsWrapper = document.createElement('div');
            actionsWrapper.className = 'flex items-center gap-3';

            const viewLink = document.createElement('a');
            viewLink.href = `/courses/${course.id}`;
            viewLink.textContent = 'View';
            viewLink.className = 'font-medium text-blue-600 hover:text-blue-800';

            const editLink = document.createElement('a');
            editLink.href = `/courses/${course.id}/edit`;
            editLink.textContent = 'Edit';
            editLink.className = 'font-medium text-amber-600 hover:text-amber-800';

            const deleteForm = document.createElement('form');
            deleteForm.method = 'POST';
            deleteForm.action = `/courses/${course.id}`;

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            );

            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken.content;
                deleteForm.appendChild(csrfInput);
            }

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.textContent = 'Delete';
            deleteButton.className = 'font-medium text-red-600 hover:text-red-800';

            deleteForm.appendChild(methodInput);
            deleteForm.appendChild(deleteButton);

            deleteForm.addEventListener('submit', function(event) {
                if (!confirm('Are you sure you want to delete this course?')) {
                    event.preventDefault();
                }
            });

            actionsWrapper.appendChild(viewLink);
            actionsWrapper.appendChild(editLink);
            actionsWrapper.appendChild(deleteForm);

            actionsCell.appendChild(actionsWrapper);
            row.appendChild(actionsCell);

            return row;
        }

        // Search courses using Fetch API
        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            try {
                const params = new URLSearchParams({
                    search: search
                });

                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: courseController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch courses.');
                }

                const courses = await response.json();

                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courses.forEach(course => {
                    courseResults.appendChild(buildTableRow(course));
                });

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-red-600">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Debounce search input
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(searchInput.value);
            }, 300);

        });
    </script>

@endsection
