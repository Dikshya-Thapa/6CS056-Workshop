<dialog
    id="logout-modal"
    aria-labelledby="logout-modal-title"
    aria-describedby="logout-modal-description"
    class="fixed inset-0 m-auto w-[calc(100%-2rem)]
           max-w-md rounded-2xl bg-white p-0
           shadow-2xl backdrop:bg-gray-900/60">

    <div class="p-6 sm:p-7">

        <div class="flex items-center justify-between mb-5">

            <div class="flex items-center justify-center
                        w-14 h-14 rounded-full bg-blue-100">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-7 h-7 text-blue-600"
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

            </div>

            <button
                type="button"
                id="close-logout-modal"
                aria-label="Close confirmation"
                class="text-gray-400 hover:text-gray-700
                       text-2xl cursor-pointer">

                &times;

            </button>

        </div>

        <h2 id="logout-modal-title"
            class="text-xl font-bold text-gray-900">

            Confirm Logout

        </h2>

        <p id="logout-modal-description"
           class="mt-3 text-sm leading-relaxed text-gray-500">

            Are you sure you want to log out of your account?
            You will need to sign in again to access the dashboard.

        </p>

        <div class="mt-6 pt-5 border-t border-gray-200
                    flex flex-col-reverse sm:flex-row
                    sm:justify-end gap-3">

            <button
                type="button"
                id="cancel-logout"
                autofocus
                class="px-5 py-2.5 rounded-lg
                       border border-gray-300
                       text-sm font-semibold text-gray-700
                       hover:bg-gray-100 cursor-pointer">

                Cancel

            </button>

            <button
                type="button"
                id="confirm-logout"
                class="px-5 py-2.5 rounded-lg
                       bg-blue-600 text-white
                       text-sm font-semibold
                       hover:bg-blue-700 cursor-pointer">

                Yes, Logout

            </button>

        </div>

    </div>

</dialog>

<script>

    (() => {

        const logoutModal = document
            .querySelector('#logout-modal');

        const cancelLogout = document
            .querySelector('#cancel-logout');

        const confirmLogout = document
            .querySelector('#confirm-logout');

        const closeLogoutModal = document
            .querySelector('#close-logout-modal');

        let selectedLogoutForm = null;

        // Open logout confirmation modal
        document.addEventListener('submit', function (event) {

            const form = event.target;

            if (!form.matches('form[data-logout-form]')) {
                return;
            }

            event.preventDefault();

            selectedLogoutForm = form;

            logoutModal.showModal();

        });

        // Cancel logout
        function closeModal() {

            logoutModal.close();

            selectedLogoutForm = null;

        }

        cancelLogout.addEventListener('click', closeModal);

        closeLogoutModal.addEventListener('click', closeModal);

        logoutModal.addEventListener('close', function () {

            selectedLogoutForm = null;

        });

        // Confirm logout
        confirmLogout.addEventListener('click', function () {

            if (selectedLogoutForm) {

                const form = selectedLogoutForm;

                logoutModal.close();

                selectedLogoutForm = null;

                HTMLFormElement.prototype.submit.call(form);

            }

        });

    })();

</script>