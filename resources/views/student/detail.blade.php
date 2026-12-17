<x-layouts.app title="Student Details">

    <div class="w-full max-w-4xl mx-auto">

        <div class="mb-6">

            <span class="text-xs font-bold tracking-widest text-blue-600">
                MANAGEMENT
            </span>

            <h1 class="mt-2 text-3xl font-bold text-gray-900">
                Student Details
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                View information about the selected student.
            </p>

        </div>

        <div class="bg-white border border-gray-200
                    rounded-xl shadow-sm p-4 sm:p-6 lg:p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>

                    <p class="text-sm text-gray-500">Student ID</p>

                    <p class="mt-1 text-lg font-semibold">
                        #{{ $student->id }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Full Name</p>

                    <p class="mt-1 text-lg font-semibold break-words">
                        {{ $student->name }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Email Address</p>

                    <p class="mt-1 text-lg font-semibold break-all">
                        {{ $student->email }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Phone Number</p>

                    <p class="mt-1 text-lg font-semibold">
                        {{ $student->phone }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Date of Birth</p>

                    <p class="mt-1 text-lg font-semibold">

                        {{ $student->date_of_birth
                            ? \Illuminate\Support\Carbon::parse(
                                $student->date_of_birth
                            )->format('d M Y')
                            : 'Not provided' }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Address</p>

                    <p class="mt-1 text-lg font-semibold break-words">
                        {{ $student->address ?? 'Not provided' }}
                    </p>

                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-8
                        border-t border-gray-200 pt-6">

                <a href="{{ route('students.index') }}"
                   class="bg-gray-100 text-gray-700 px-5 py-2.5
                          rounded-lg hover:bg-gray-200">

                    Back

                </a>

                <a href="{{ route('students.edit', $student) }}"
                   class="bg-blue-600 text-white px-5 py-2.5
                          rounded-lg hover:bg-blue-700">

                    Edit

                </a>

                <x-delete-form
                    :action="route('students.destroy', $student)"
                />

            </div>

        </div>

    </div>

</x-layouts.app>