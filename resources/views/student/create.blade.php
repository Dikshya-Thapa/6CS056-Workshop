<x-layouts.app title="Create Student">

    <div class="w-full max-w-2xl mx-auto">

        <div class="mb-6">

            <span class="text-xs font-bold tracking-widest text-blue-600">
                MANAGEMENT
            </span>

            <h1 class="mt-2 text-2xl font-bold text-gray-900">
                Create Student
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Register a new student in the training institute.
            </p>

        </div>

        <div class="bg-white rounded-xl border border-gray-200
                    shadow-sm p-4 sm:p-6 lg:p-8">

            <form action="{{ route('students.store') }}"
                  method="POST"
                  class="space-y-4">

                @csrf

                <x-students.form />

                <div class="flex flex-col sm:flex-row gap-3 mt-6">

                    <button type="submit"
                            class="bg-blue-600 text-white px-5 py-2.5
                                   rounded-lg font-medium
                                   hover:bg-blue-700 cursor-pointer">

                        Create Student

                    </button>

                    <a href="{{ route('students.index') }}"
                       class="bg-gray-100 text-gray-700 px-5 py-2.5
                              rounded-lg text-center hover:bg-gray-200">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>