<x-layouts.app title="Courses">

    <div class="flex flex-col gap-4 mb-6
                md:flex-row md:items-center md:justify-between">

        <div>
            <span class="text-xs font-bold tracking-widest text-blue-600">
                MANAGEMENT
            </span>

            <h1 class="mt-2 text-3xl font-bold text-gray-900">
                Courses
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Organize the training courses available to students.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center
                  bg-blue-600 text-white px-5 py-2.5
                  rounded-lg font-medium hover:bg-blue-700">

            + Add course

        </a>

    </div>

    <div class="mb-6">

        <label for="course-search"
               class="block mb-2 text-sm font-semibold text-gray-700">

            Search Courses

        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full sm:max-w-sm rounded-lg
                   border border-gray-300 bg-white px-4 py-3
                   focus:border-blue-500 focus:ring-2
                   focus:ring-blue-200 focus:outline-none"
        >

    </div>

    <div class="bg-white border border-gray-200
                rounded-xl shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-gray-100 text-gray-600">

                    <tr>
                        <th class="px-4 py-3 font-semibold">S.N.</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>

                </thead>

                <tbody id="course-results">

                    @forelse($courses as $course)

                        <tr class="border-b border-gray-100
                                   hover:bg-gray-50">

                            <td class="px-4 py-4 text-gray-500">
                                  {{ $loop->iteration }}
                            </td>
                            <td class="px-4 py-4 font-semibold">
                                {{ $course->name }}
                            </td>

                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ $course->duration }}
                            </td>

                            <td class="px-4 py-4 whitespace-nowrap">
                                Rs. {{ number_format($course->fee, 2) }}
                            </td>

                            <td class="px-4 py-4 capitalize">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-4 py-4">

                                <span class="px-3 py-1 rounded-full
                                    text-xs font-semibold
                                    {{ $course->is_active
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-100 text-gray-600' }}">

                                    {{ $course->is_active
                                        ? 'Active'
                                        : 'Inactive' }}

                                </span>

                            </td>

                            <td class="px-4 py-4 whitespace-nowrap">

                                <div class="flex items-center gap-3">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="text-blue-600 font-medium
                                              hover:underline">

                                        View

                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="text-amber-600 font-medium
                                              hover:underline">

                                        Edit

                                    </a>

                                    <x-delete-form
                                        :action="route('courses.destroy', $course)"
                                    />

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="px-4 py-10 text-center text-gray-500">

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

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {

                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        signal: courseController.signal,

                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load courses');
                }

                const courses = await response.json();

                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7"
                                class="px-4 py-10 text-center text-gray-500">

                                No courses found.

                            </td>
                        </tr>
                    `;

                    return;
                }

                courseResults.innerHTML = courses
                     .map((course, index) => buildTableRow(course, index + 1))
                    .join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7"
                            class="px-4 py-10 text-center text-red-600">

                            Failed to load courses.

                        </td>
                    </tr>
                `;
            }
        }

         function buildTableRow(course, serialNumber) {

            const csrfToken = @json(csrf_token());

            const id = Number(course.id);

            const active = Number(course.is_active) === 1;

            const status = active ? 'Active' : 'Inactive';

            const statusClass = active
                ? 'bg-green-100 text-green-700'
                : 'bg-gray-100 text-gray-600';

            return `
                <tr class="border-b border-gray-100 hover:bg-gray-50">

                    <td class="px-4 py-4 text-gray-500">
                        #${id}
                    </td>

                    <td class="px-4 py-4 font-semibold">
                        ${escapeHtml(course.name)}
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap">
                        ${escapeHtml(course.duration)}
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap">
                        Rs. ${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="px-4 py-4 capitalize">
                        ${escapeHtml(course.difficulty)}
                    </td>

                    <td class="px-4 py-4">

                        <span class="px-3 py-1 rounded-full
                                     text-xs font-semibold ${statusClass}">

                            ${status}

                        </span>

                    </td>

                    <td class="px-4 py-4 whitespace-nowrap">

                        <div class="flex items-center gap-3">

                            <a href="/courses/${id}"
                               class="text-blue-600 font-medium
                                      hover:underline">

                                View

                            </a>

                            <a href="/courses/${id}/edit"
                               class="text-amber-600 font-medium
                                      hover:underline">

                                Edit

                            </a>

                            <form action="/courses/${id}"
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
        }

        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            if (courseController) {
                courseController.abort();
            }

            searchTimeout = setTimeout(() => {

                searchCourses(this.value);

            }, 300);

        });

    </script>

</x-layouts.app>