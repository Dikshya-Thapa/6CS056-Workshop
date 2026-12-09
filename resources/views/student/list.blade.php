<x-layouts.app title="Students">

    <div class="page-heading">
        <div>
            <span class="eyebrow">MANAGEMENT</span>

            <h1>Students</h1>

            <p class="muted">
                View and manage student records.
            </p>
        </div>

        <a href="{{ route('students.create') }}" class="btn">
            + Add student
        </a>
    </div>

    <!-- Student Search -->
    <div class="form-group" style="margin-bottom: 20px;">

        <label for="student-search">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            style="
                display: block;
                width: 100%;
                max-width: 350px;
                padding: 12px;
                margin-top: 8px;
                border: 1px solid #d1d5db;
                border-radius: 8px;
            "
        >

    </div>

    <div class="panel table-panel">

        <div class="table-scroll">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">

                    {{-- Students will be loaded using Fetch API --}}

                </tbody>

            </table>

        </div>

        <!-- Pagination Controls -->
        <div
            id="student-pagination"
            style="
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 15px;
                padding: 20px;
            "
        >

            <button
                type="button"
                id="student-previous"
                class="btn"
                disabled
            >
                Previous
            </button>

            <span id="student-page">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="btn"
                disabled
            >
                Next
            </button>

        </div>

    </div>

    <style>
        #student-pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>

    <script>

        let currentStudentPage = 1;

        let lastStudentPage = 1;

        let studentController = null;

        let studentSearchTimeout;


        // Escape HTML values
        function escapeHtml(value) {

            const element = document.createElement('div');

            element.textContent = value ?? '';

            return element.innerHTML;
        }


        // Load students using Fetch API
        async function loadStudents(page = 1) {

            const search = document
                .querySelector('#student-search').value;

            // Abort previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController
            studentController = new AbortController();

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const tableBody = document
                .querySelector('#student-table-body');

            try {

                // Send request to Laravel
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        signal: studentController.signal,

                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                // Check response status
                if (!response.ok) {

                    throw new Error(
                        'Failed to load students'
                    );
                }

                // Convert response into JSON
                const data = await response.json();

                // Render students
                tableBody.innerHTML = renderStudents(data);

                // Update pagination state
                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;

                // Update pagination buttons
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="empty">
                            Failed to load students.
                        </td>
                    </tr>
                `;
            }
        }


        // Render student table
        function renderStudents(data) {

            let studentTableRows = '';

            const csrfToken = @json(csrf_token());

            // Handle empty results
            if (data.students.length === 0) {

                return `
                    <tr>
                        <td colspan="5" class="empty">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            // Create a table row for each student
            data.students.forEach(student => {

                const id = Number(student.id);

                studentTableRows += `
                    <tr>

                        <td class="muted">
                            #${id}
                        </td>

                        <td>
                            <strong>
                                ${escapeHtml(student.name)}
                            </strong>
                        </td>

                        <td>
                            ${escapeHtml(student.email)}
                        </td>

                        <td>
                            ${escapeHtml(student.phone)}
                        </td>

                        <td class="actions">

                            <a href="/students/${id}">
                                View
                            </a>

                            <a href="/students/${id}/edit">
                                Edit
                            </a>

                            <form
                                action="/students/${id}"
                                method="POST"
                                class="inline-form"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >

                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${csrfToken}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button
                                    type="submit"
                                    class="btn"
                                >
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>
                `;

            });

            return studentTableRows;
        }


        // Update pagination controls
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            const previousButton = document
                .querySelector('#student-previous');

            const nextButton = document
                .querySelector('#student-next');

            const pageLabel = document
                .querySelector('#student-page');

            // Disable Previous on first page
            previousButton.disabled =
                currentStudentPage === 1;

            // Disable Next on last page
            nextButton.disabled =
                currentStudentPage >= lastStudentPage;

            // Display current page
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

        }


        // Initial page load
        document.addEventListener(
            'DOMContentLoaded',
            function () {

                loadStudents(1);


                // Next button
                document
                    .querySelector('#student-next')
                    .addEventListener('click', function () {

                        if (currentStudentPage < lastStudentPage) {

                            loadStudents(
                                currentStudentPage + 1
                            );

                        }

                    });


                // Previous button
                document
                    .querySelector('#student-previous')
                    .addEventListener('click', function () {

                        if (currentStudentPage > 1) {

                            loadStudents(
                                currentStudentPage - 1
                            );

                        }

                    });


                // Debounced student search
                document
                    .querySelector('#student-search')
                    .addEventListener('input', function () {

                        clearTimeout(studentSearchTimeout);

                        // Cancel outdated request
                        if (studentController) {
                            studentController.abort();
                        }

                        // Search after 300 milliseconds
                        studentSearchTimeout = setTimeout(() => {

                            loadStudents(1);

                        }, 300);

                    });

            }
        );

    </script>

</x-layouts.app>