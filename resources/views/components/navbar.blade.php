<nav class="bg-gray-900 text-white shadow-sm">

    <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8
                flex flex-col gap-4 md:flex-row
                md:items-center md:justify-between">

        <!-- Application Logo -->
        <a href="{{ url('/') }}"
           class="flex items-center gap-3 text-xl font-bold">

            <span class="bg-blue-600 rounded-lg px-3 py-2">
                TI
            </span>

            Training Institute

        </a>

        <!-- Navigation Links -->
        <div class="flex flex-wrap items-center gap-2">

            @auth

                <!-- Courses -->
                <a href="{{ route('courses.index') }}"
                   class="px-4 py-2 rounded-lg transition
                   {{ request()->routeIs('courses.*')
                       ? 'bg-blue-600 text-white'
                       : 'text-gray-300 hover:bg-gray-700' }}">

                    Courses

                </a>

                <!-- Students -->
                <a href="{{ route('students.index') }}"
                   class="px-4 py-2 rounded-lg transition
                   {{ request()->routeIs('students.*')
                       ? 'bg-blue-600 text-white'
                       : 'text-gray-300 hover:bg-gray-700' }}">

                    Students

                </a>

                <!-- User Information -->
                <div class="flex items-center gap-3 px-3 py-2">

                    <!-- Profile Initial -->
                    <span class="flex items-center justify-center
                                 w-10 h-10 rounded-full
                                 bg-gray-700 text-white font-bold">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </span>

                    <!-- Username and Role -->
                    <div class="flex flex-col gap-1">

                        <span class="text-sm font-semibold text-white">

                            {{ auth()->user()->name }}

                        </span>

                        @if(auth()->user()->role === 'admin')

                            <span class="w-fit bg-blue-600 text-white
                                         text-xs font-semibold
                                         px-3 py-1 rounded-full">

                                Admin

                            </span>

                        @else

                            <span class="w-fit bg-gray-700 text-gray-200
                                         text-xs font-semibold
                                         px-3 py-1 rounded-full">

                                User

                            </span>

                        @endif

                    </div>

                </div>

                <!-- Logout -->
                   <form action="{{ route('logout') }}"
                    method="POST"
                   data-logout-form>

                   @csrf

                 <button type="submit"
                 class="inline-flex items-center gap-2
                   px-4 py-2 rounded-lg
                   border border-gray-600
                   text-gray-300 hover:bg-gray-700
                   cursor-pointer transition">

              <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4
                     M16 17l5-5-5-5
                     M21 12H9"/>

           </svg>

           Logout

        </button>

     </form>

            @endauth

            @guest

                <!-- Login -->
                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded-lg transition
                   {{ request()->routeIs('login')
                       ? 'bg-blue-600 text-white'
                       : 'text-gray-300 hover:bg-gray-700' }}">

                    Login

                </a>

                <!-- Register -->
                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-lg transition
                   {{ request()->routeIs('register')
                       ? 'bg-blue-600 text-white'
                       : 'text-gray-300 hover:bg-gray-700' }}">

                    Register

                </a>

            @endguest

        </div>

    </div>

</nav>