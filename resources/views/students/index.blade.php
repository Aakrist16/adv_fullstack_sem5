@extends('components.layouts.app')

@section('title', 'Students List')

@section('content')

    <x-navbar />

    <h1>Students List</h1>

    <x-alert />

    <a href="{{ route('students.create') }}">Add New Student</a>

    <br><br>

    {{-- Search Students --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
        >
    </div>

    <br>

    {{-- Students Table --}}
    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date of Birth</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="8">Loading students...</td>
            </tr>
        </tbody>

    </table>

    <br>

    {{-- Pagination --}}
    <div>
        <button type="button" id="previous-page" disabled>
            Previous
        </button>

        <span id="page-info">Page 1 of 1</span>

        <button type="button" id="next-page" disabled>
            Next
        </button>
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
                cell.textContent = value;
                row.appendChild(cell);
            });

            // Actions
            const actionsCell = document.createElement('td');

            const editLink = document.createElement('a');
            editLink.href = `/students/${student.id}/edit`;
            editLink.textContent = 'Edit';

            const deleteForm = document.createElement('form');
            deleteForm.method = 'POST';
            deleteForm.action = `/students/${student.id}`;
            deleteForm.style.display = 'inline';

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

            deleteForm.appendChild(csrfInput);
            deleteForm.appendChild(methodInput);
            deleteForm.appendChild(deleteButton);

            deleteForm.addEventListener('submit', function(event) {
                if (!confirm('Are you sure you want to delete this student?')) {
                    event.preventDefault();
                }
            });

            actionsCell.appendChild(editLink);
            actionsCell.appendChild(document.createTextNode(' | '));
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
                        <td colspan="8">No students found.</td>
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
                        <td colspan="8">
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
