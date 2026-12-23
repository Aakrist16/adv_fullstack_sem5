@extends('components.layouts.app')

@section('title', 'Students List')

@section('content')

    <x-navbar />

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Students List
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Manage and view all registered students.
                </p>
            </div>

            <a
                href="{{ route('students.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                + Add New Student
            </a>

        </div>

        <x-alert />

        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <label for="student-search" class="mb-2 block text-sm font-semibold text-gray-700">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search by name, email or phone..."
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >

        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[900px] text-left text-sm">

                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">

                        <tr>
                            <th class="px-5 py-4">ID</th>
                            <th class="px-5 py-4">Name</th>
                            <th class="px-5 py-4">Email</th>
                            <th class="px-5 py-4">Phone</th>
                            <th class="px-5 py-4">Address</th>
                            <th class="px-5 py-4">Date of Birth</th>
                            <th class="px-5 py-4">Age</th>
                            <th class="px-5 py-4">Actions</th>
                        </tr>

                    </thead>

                    <tbody id="student-table-body" class="divide-y divide-gray-100 text-gray-700">

                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-gray-500">
                                Loading students...
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="flex flex-col items-center justify-between gap-4 border-t border-gray-200 px-5 py-4 sm:flex-row">

                <span id="page-info" class="text-sm text-gray-600">
                    Page 1 of 1
                </span>

                <div class="flex items-center gap-2">

                    <button
                        type="button"
                        id="previous-page"
                        disabled
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        Previous
                    </button>

                    <button
                        type="button"
                        id="next-page"
                        disabled
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        Next
                    </button>

                </div>

            </div>

        </div>

    </div>

    <x-footer />

    <script>
        const searchInput = document.getElementById('student-search');
        const studentTableBody = document.getElementById('student-table-body');

        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        let currentStudentPage = 1;
        let lastStudentPage = 1;

        let studentController = null;
        let searchTimeout;

        const csrfToken = @json(csrf_token());

        // Calculate student age
        function calculateAge(dateOfBirth) {
            if (!dateOfBirth) {
                return '';
            }

            const birthDate = new Date(dateOfBirth);

            if (isNaN(birthDate.getTime())) {
                return '';
            }

            const today = new Date();

            let age = today.getFullYear() - birthDate.getFullYear();

            const monthDifference = today.getMonth() - birthDate.getMonth();

            if (
                monthDifference < 0 ||
                (monthDifference === 0 && today.getDate() < birthDate.getDate())
            ) {
                age--;
            }

            return age;
        }

        // Build student table row
        function buildStudentRow(student) {
            const row = document.createElement('tr');

            row.className = 'transition hover:bg-gray-50';

            const dateOfBirth = student.date_of_birth
                ? student.date_of_birth.substring(0, 10)
                : '';

            const values = [
                student.id,
                student.name,
                student.email,
                student.phone,
                student.address || '',
                dateOfBirth,
                calculateAge(student.date_of_birth)
            ];

            values.forEach(value => {
                const cell = document.createElement('td');

                cell.className = 'whitespace-nowrap px-5 py-4';

                cell.textContent = value;

                row.appendChild(cell);
            });

            // Actions
            const actionsCell = document.createElement('td');

            actionsCell.className = 'whitespace-nowrap px-5 py-4';

            const editLink = document.createElement('a');

            editLink.href = `/students/${student.id}/edit`;
            editLink.textContent = 'Edit';
            editLink.className = 'mr-3 font-semibold text-blue-600 transition hover:text-blue-800';

            const deleteForm = document.createElement('form');

            deleteForm.method = 'POST';
            deleteForm.action = `/students/${student.id}`;
            deleteForm.className = 'inline';

            const csrfInput = document.createElement('input');

            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;

            const methodInput = document.createElement('input');

            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';

            const deleteButton = document.createElement('button');

            deleteButton.type = 'submit';
            deleteButton.textContent = 'Delete';
            deleteButton.className = 'font-semibold text-red-600 transition hover:text-red-800';

            deleteForm.appendChild(csrfInput);
            deleteForm.appendChild(methodInput);
            deleteForm.appendChild(deleteButton);

            deleteForm.addEventListener('submit', function(event) {
                if (!confirm('Are you sure you want to delete this student?')) {
                    event.preventDefault();
                }
            });

            actionsCell.appendChild(editLink);
            actionsCell.appendChild(deleteForm);

            row.appendChild(actionsCell);

            return row;
        }

        // Render students
        function renderStudents(students) {
            studentTableBody.innerHTML = '';

            if (students.length === 0) {
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;

                return;
            }

            students.forEach(student => {
                studentTableBody.appendChild(buildStudentRow(student));
            });
        }

        // Update pagination buttons
        function updateStudentPagination() {
            pageInfo.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;

            nextButton.disabled = currentStudentPage >= lastStudentPage;
        }

        // Load students using Fetch API
        async function loadStudents(page = 1) {

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const params = new URLSearchParams({
                    search: searchInput.value,
                    page: page
                });

                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: studentController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                renderStudents(data.students);

                updateStudentPagination();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-red-600">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Previous page
        previousButton.addEventListener('click', function() {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Next page
        nextButton.addEventListener('click', function() {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Search with debounce
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function() {
                loadStudents(1);
            }, 300);

        });

        // Load first page when page opens
        loadStudents();

    </script>

@endsection
