<x-layouts.app title="Edit Student">

    <div class="w-full max-w-2xl mx-auto">

        <div class="mb-6">

            <span class="text-xs font-bold tracking-widest text-blue-600">
                MANAGEMENT
            </span>

            <h1 class="mt-2 text-3xl font-bold text-gray-900">
                Edit Student
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Update existing student information.
            </p>

        </div>

        <div class="bg-white rounded-xl border border-gray-200
                    shadow-sm p-4 sm:p-6 lg:p-8">

            <form action="{{ route('students.update', $student) }}"
                  method="POST"
                  class="space-y-4">

                @csrf
                @method('PUT')

                <x-students.form :student="$student" />

                <div class="flex flex-col sm:flex-row gap-3
                            mt-6 pt-5 border-t border-gray-200">

                    <button type="submit"
                            class="bg-blue-600 text-white px-5 py-2.5
                                   rounded-lg font-semibold
                                   hover:bg-blue-700 cursor-pointer
                                   transition">

                        Update Student

                    </button>

                    <a href="{{ route('students.index') }}"
                       class="bg-gray-100 text-gray-700 px-5 py-2.5
                              rounded-lg text-center font-medium
                              hover:bg-gray-200 transition">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>