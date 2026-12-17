<x-layouts.app title="Register">

    <div class="flex items-center justify-center min-h-[65vh] py-8">

        <div class="w-full max-w-md bg-white border border-gray-200
                    rounded-xl shadow-sm p-6 sm:p-8">

            <div class="text-center mb-6">

                <span class="inline-flex bg-blue-600 text-white
                             px-4 py-3 rounded-xl font-bold text-xl">

                    TI

                </span>

                <h1 class="mt-4 text-2xl font-bold text-gray-900">
                    Create Account
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Register for a Training Institute account.
                </p>

            </div>

            <form action="{{ route('register.store') }}"
                  method="POST"
                  class="space-y-4">

                @csrf

                <x-form-input
                    name="name"
                    label="Full Name"
                    autocomplete="name"
                    required
                />

                <x-form-input
                    name="email"
                    label="Email Address"
                    type="email"
                    autocomplete="email"
                    required
                />

                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                    autocomplete="new-password"
                    required
                />

                <x-form-input
                    name="password_confirmation"
                    label="Confirm Password"
                    type="password"
                    autocomplete="new-password"
                    required
                />

                <button type="submit"
                        class="w-full bg-blue-600 text-white
                               py-3 rounded-lg font-semibold
                               hover:bg-blue-700 cursor-pointer">

                    Register

                </button>

            </form>

            <p class="mt-6 text-center text-sm text-gray-500">

                Already have an account?

                <a href="{{ route('login') }}"
                   class="text-blue-600 font-semibold hover:underline">

                    Login

                </a>

            </p>

        </div>

    </div>

</x-layouts.app>