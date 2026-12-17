<x-layouts.app title="Course Details">

    <div class="w-full max-w-4xl mx-auto">

        <div class="mb-6">

            <span class="text-xs font-bold tracking-widest text-blue-600">
                MANAGEMENT
            </span>

            <h1 class="mt-2 text-3xl font-bold text-gray-900">
                Course Details
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                View information about the selected course.
            </p>

        </div>

        <div class="bg-white border border-gray-200
                    rounded-xl shadow-sm p-4 sm:p-6 lg:p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>

                    <p class="text-sm text-gray-500">Course ID</p>

                    <p class="mt-1 text-lg font-semibold">
                        #{{ $course->id }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Course Name</p>

                    <p class="mt-1 text-lg font-semibold">
                        {{ $course->name }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Duration</p>

                    <p class="mt-1 text-lg font-semibold">
                        {{ $course->duration }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Fee</p>

                    <p class="mt-1 text-lg font-semibold">
                        Rs. {{ number_format($course->fee, 2) }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Difficulty</p>

                    <p class="mt-1 text-lg font-semibold capitalize">
                        {{ $course->difficulty }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Status</p>

                    <span class="inline-flex mt-2 px-3 py-1
                        rounded-full text-sm font-medium
                        {{ $course->is_active
                            ? 'bg-green-100 text-green-700'
                            : 'bg-gray-100 text-gray-600' }}">

                        {{ $course->is_active ? 'Active' : 'Inactive' }}

                    </span>

                </div>

                <div class="md:col-span-2">

                    <p class="text-sm text-gray-500">Description</p>

                    <p class="mt-2 text-gray-900 leading-relaxed break-words">

                        {{ $course->description ?? 'No description available.' }}

                    </p>

                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-8
                        border-t border-gray-200 pt-6">

                <a href="{{ route('courses.index') }}"
                   class="bg-gray-100 text-gray-700 px-5 py-2.5
                          rounded-lg hover:bg-gray-200">

                    Back

                </a>

                <a href="{{ route('courses.edit', $course) }}"
                   class="bg-blue-600 text-white px-5 py-2.5
                          rounded-lg hover:bg-blue-700">

                    Edit

                </a>

                <x-delete-form
                    :action="route('courses.destroy', $course)"
                />

            </div>

        </div>

    </div>

</x-layouts.app>