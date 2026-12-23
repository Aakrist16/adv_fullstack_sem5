@extends('components.layouts.app')

@section('title', 'Courses')

@section('content')

    <x-navbar />

    <h1>All Courses</h1>

    <x-alert />

    <a href="{{ route('courses.create') }}">Add New Course</a>

    <br><br>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <br>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse ($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} days</td>
                    <td>Rs. {{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        |
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        |
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse
        </tbody>

    </table>

    <x-footer />

    <script>
        const searchInput = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');

        let searchTimeout;
        let courseController = null;

        // Build table row
        function buildTableRow(course) {
            const row = document.createElement('tr');

            const values = [
                course.id,
                course.name,
                course.duration + ' days',
                'Rs. ' + course.fee,
                course.difficulty,
                course.is_active ? 'Yes' : 'No'
            ];

            values.forEach(value => {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
            });

            const actionsCell = document.createElement('td');

            const viewLink = document.createElement('a');
            viewLink.href = `/courses/${course.id}`;
            viewLink.textContent = 'View';

            const editLink = document.createElement('a');
            editLink.href = `/courses/${course.id}/edit`;
            editLink.textContent = 'Edit';

            const separator1 = document.createTextNode(' | ');
            const separator2 = document.createTextNode(' | ');

            const deleteForm = document.createElement('form');
            deleteForm.method = 'POST';
            deleteForm.action = `/courses/${course.id}`;
            deleteForm.style.display = 'inline';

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

            deleteForm.appendChild(methodInput);
            deleteForm.appendChild(deleteButton);

            deleteForm.addEventListener('submit', function(event) {
                if (!confirm('Are you sure you want to delete this course?')) {
                    event.preventDefault();
                }
            });

            actionsCell.appendChild(viewLink);
            actionsCell.appendChild(separator1);
            actionsCell.appendChild(editLink);
            actionsCell.appendChild(separator2);
            actionsCell.appendChild(deleteForm);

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
                            <td colspan="7">No courses found.</td>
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
                        <td colspan="7">Something went wrong. Please try again.</td>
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
