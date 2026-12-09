<x-layouts.app title="Courses">

    <div class="page-heading">
        <div>
            <span class="eyebrow">MANAGEMENT</span>

            <h1>Courses</h1>

            <p class="muted">
                Organize the training courses available to students.
            </p>
        </div>

        <a href="{{ route('courses.create') }}" class="btn">
            + Add course
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="form-group" style="margin-bottom: 20px;">

        <label for="course-search">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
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
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">

                    @forelse($courses as $course)

                        <tr>

                            <td>{{ $course->id }}</td>

                            <td>{{ $course->name }}</td>

                            <td>{{ $course->duration }}</td>

                            <td>
                                Rs. {{ number_format($course->fee, 2) }}
                            </td>

                            <td>{{ $course->difficulty }}</td>

                            <td>
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </td>

                            <td>

                                <a href="{{ route('courses.show', $course) }}">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('courses.destroy', $course) }}"
                                    method="POST"
                                    class="inline-form"
                                    style="display: inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this record?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <script>

        const searchInput = document.querySelector('#course-search');

        const courseResults = document.querySelector('#course-results');

        let searchTimeout;

        let courseController = null;


        function escapeHtml(value) {

            const element = document.createElement('div');

            element.textContent = value ?? '';

            return element.innerHTML;

        }


        async function searchCourses(search) {

            // Cancel the previous request
            if (courseController) {
                courseController.abort();
            }

            // Create a new AbortController
            courseController = new AbortController();

            // Create search query parameters
            const params = new URLSearchParams({
                search: search
            });

            try {

                // Send Fetch API request
                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        signal: courseController.signal,

                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to load courses');
                }

                // Convert response to JSON
                const courses = await response.json();

                // Handle empty search results
                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                // Update course table
                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                // Handle genuine errors
                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Failed to load courses.
                        </td>
                    </tr>
                `;
            }

        }


        function buildTableRow(course) {

            const csrfToken = @json(csrf_token());

            const id = Number(course.id);

            const status = Number(course.is_active) === 1
                ? 'Active'
                : 'Inactive';

            return `
                <tr>

                    <td>${id}</td>

                    <td>${escapeHtml(course.name)}</td>

                    <td>${escapeHtml(course.duration)}</td>

                    <td>
                        Rs. ${Number(course.fee).toFixed(2)}
                    </td>

                    <td>${escapeHtml(course.difficulty)}</td>

                    <td>${status}</td>

                    <td>

                        <a href="/courses/${id}">
                            View
                        </a>

                        <a href="/courses/${id}/edit">
                            Edit
                        </a>

                        <form
                            action="/courses/${id}"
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

                            <button type="submit" class="btn">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>
            `;

        }


        // Debounced search
        searchInput.addEventListener('input', function () {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Cancel outdated request
            if (courseController) {
                courseController.abort();
            }

            // Search after 300 milliseconds
            searchTimeout = setTimeout(() => {

                searchCourses(this.value);

            }, 300);

        });

    </script>

</x-layouts.app> 