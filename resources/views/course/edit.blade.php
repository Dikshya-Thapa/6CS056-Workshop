<x-layouts.app title="Edit Course">

    <div class="w-full max-w-2xl mx-auto">

        <div class="mb-6">

            <span class="text-xs font-bold tracking-widest text-blue-600">
                MANAGEMENT
            </span>

            <h1 class="mt-2 text-2xl font-bold text-gray-900">
                Edit Course
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Update existing course information.
            </p>

        </div>

        <div class="bg-white rounded-xl border border-gray-200
                    shadow-sm p-4 sm:p-6 lg:p-8">

            <form action="{{ route('courses.update', $course) }}"
                  method="POST"
                  class="space-y-4">

                @csrf
                @method('PUT')

                @include('course._form', ['course' => $course])

                <div class="flex flex-col sm:flex-row gap-3 mt-6">

                    <button type="submit"
                            class="bg-blue-600 text-white px-5 py-2.5
                                   rounded-lg font-medium
                                   hover:bg-blue-700 cursor-pointer">

                        Update Course

                    </button>

                    <a href="{{ route('courses.index') }}"
                       class="bg-gray-100 text-gray-700 px-5 py-2.5
                              rounded-lg text-center hover:bg-gray-200">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>