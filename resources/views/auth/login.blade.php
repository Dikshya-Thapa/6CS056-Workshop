<x-layouts.app title="Login">

    <div class="flex items-center justify-center min-h-[65vh] py-8">

        <div class="w-full max-w-md bg-white border border-gray-200
                    rounded-xl shadow-sm p-6 sm:p-8">

            <div class="text-center mb-6">

                <span class="inline-flex bg-blue-600 text-white
                             px-4 py-3 rounded-xl font-bold text-xl">

                    TI

                </span>

                <h1 class="mt-4 text-2xl font-bold text-gray-900">
                    Welcome Back
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Sign in to your Training Institute account.
                </p>

            </div>

            <form action="{{ route('login.store') }}"
                  method="POST"
                  class="space-y-4">

                @csrf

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
                    autocomplete="current-password"
                    required
                />

                <button type="submit"
                        class="w-full bg-blue-600 text-white
                               py-3 rounded-lg font-semibold
                               hover:bg-blue-700 cursor-pointer">

                    Login

                </button>

            </form>

            <p class="mt-6 text-center text-sm text-gray-500">

                Don't have an account?

                <a href="{{ route('register') }}"
                   class="text-blue-600 font-semibold hover:underline">

                    Register

                </a>

            </p>

        </div>

    </div>

</x-layouts.app>