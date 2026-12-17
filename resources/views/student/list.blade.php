<x-layouts.app title="Students">

    <div class="flex flex-col gap-4 mb-6
                md:flex-row md:items-center md:justify-between">

        <div>

            <span class="text-xs font-bold tracking-widest text-blue-600">
                MANAGEMENT
            </span>

            <h1 class="mt-2 text-3xl font-bold text-gray-900">
                Students
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                View and manage student records.
            </p>

        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center
                  bg-blue-600 text-white px-5 py-2.5
                  rounded-lg font-medium hover:bg-blue-700">

            + Add student

        </a>

    </div>

    <div class="mb-6">

        <label for="student-search"
               class="block mb-2 text-sm font-semibold text-gray-700">

            Search Students

        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="block w-full sm:max-w-sm rounded-lg
                   border border-gray-300 bg-white px-4 py-3
                   focus:border-blue-500 focus:ring-2
                   focus:ring-blue-200 focus:outline-none"
        >

    </div>

    <div class="bg-white border border-gray-200
                rounded-xl shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="bg-gray-100 text-gray-600">

                    <tr>
                        <th class="px-4 py-3 font-semibold">S.N.</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>

                </thead>

                <tbody id="student-table-body">

                    {{-- Students will be loaded using Fetch API --}}

                </tbody>

            </table>

        </div>

        <div id="student-pagination"
             class="flex flex-wrap justify-center items-center
                    gap-3 border-t border-gray-200 p-4 sm:p-6">

            <button
                type="button"
                id="student-previous"
                class="bg-blue-600 text-white px-4 py-2.5
                       rounded-lg font-medium hover:bg-blue-700
                       cursor-pointer disabled:opacity-50
                       disabled:cursor-not-allowed"
                disabled
            >

                Previous

            </button>

            <span id="student-page"
                  class="text-sm font-medium text-gray-600">

                Page 1

            </span>

            <button
                type="button"
                id="student-next"
                class="bg-blue-600 text-white px-4 py-2.5
                       rounded-lg font-medium hover:bg-blue-700
                       cursor-pointer disabled:opacity-50
                       disabled:cursor-not-allowed"
                disabled
            >

                Next

            </button>

        </div>

    </div>

    <script>

        let currentStudentPage = 1;

        let lastStudentPage = 1;

        let studentController = null;

        let studentSearchTimeout;

        function escapeHtml(value) {

            const element = document.createElement('div');

            element.textContent = value ?? '';

            return element.innerHTML;
        }

        async function loadStudents(page = 1) {

            const search = document
                .querySelector('#student-search').value;

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const tableBody = document
                .querySelector('#student-table-body');

            try {

                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        signal: studentController.signal,

                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students');
                }

                const data = await response.json();

                tableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5"
                            class="px-4 py-10 text-center text-red-600">

                            Failed to load students.

                        </td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {

            let studentTableRows = '';

            const csrfToken = @json(csrf_token());

            if (data.students.length === 0) {

                return `
                    <tr>
                        <td colspan="5"
                            class="px-4 py-10 text-center text-gray-500">

                            No students found.

                        </td>
                    </tr>
                `;
            }

             data.students.forEach((student, index) => {

             const id = Number(student.id);

             const serialNumber = (data.current_page - 1) * 10 + index + 1;

                studentTableRows += `
                    <tr class="border-b border-gray-100
                               hover:bg-gray-50">

                         <td class="px-4 py-4 text-gray-500">
                              ${serialNumber}
                        </td>

                        <td class="px-4 py-4 font-semibold">
                            ${escapeHtml(student.name)}
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">
                            ${escapeHtml(student.email)}
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">
                            ${escapeHtml(student.phone)}
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">

                            <div class="flex items-center gap-3">

                                <a href="/students/${id}"
                                   class="text-blue-600 font-medium
                                          hover:underline">

                                    View

                                </a>

                                <a href="/students/${id}/edit"
                                   class="text-amber-600 font-medium
                                          hover:underline">

                                    Edit

                                </a>

                                <form action="/students/${id}"
                                      method="POST"
                                      class="inline-flex"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">

                                    <input type="hidden"
                                           name="_token"
                                           value="${csrfToken}">

                                    <input type="hidden"
                                           name="_method"
                                           value="DELETE">

                                    <button type="submit"
                                            class="bg-red-600 text-white
                                                   px-3 py-2 rounded-md
                                                   text-sm font-medium
                                                   hover:bg-red-700 cursor-pointer">

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>
                `;
            });

            return studentTableRows;
        }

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

            previousButton.disabled =
                currentStudentPage === 1;

            nextButton.disabled =
                currentStudentPage >= lastStudentPage;

            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

            document
                .querySelector('#student-next')
                .addEventListener('click', function () {

                    if (currentStudentPage < lastStudentPage) {

                        loadStudents(currentStudentPage + 1);

                    }

                });

            document
                .querySelector('#student-previous')
                .addEventListener('click', function () {

                    if (currentStudentPage > 1) {

                        loadStudents(currentStudentPage - 1);

                    }

                });

            document
                .querySelector('#student-search')
                .addEventListener('input', function () {

                    clearTimeout(studentSearchTimeout);

                    if (studentController) {
                        studentController.abort();
                    }

                    studentSearchTimeout = setTimeout(() => {

                        loadStudents(1);

                    }, 300);

                });

        });

    </script>

</x-layouts.app>