<script>
    (() => {
        const key = 'tracktally-theme';
        const validChoices = ['light', 'dark'];
        const root = document.documentElement;
        const accountChoice = @json(session('theme_preference'));
        const updateUrl = @json(
            session()->has('debtor_id')
                ? route('debtor.profile.theme.update')
                : (session()->has('user_id') ? route('profile.theme.update') : null)
        );
        const csrfToken = @json(csrf_token());

        function normalizeChoice(choice) {
            return choice === 'dark' ? 'dark' : 'light';
        }

        function readChoice() {
            if (validChoices.includes(accountChoice)) {
                return accountChoice;
            }

            try {
                const savedChoice = window.localStorage.getItem(key);
                const preference = normalizeChoice(savedChoice);

                if (savedChoice !== preference) {
                    window.localStorage.setItem(key, preference);
                }

                return preference;
            } catch (error) {
                console.warn('Unable to read the saved theme preference.', error);
                return 'light';
            }
        }

        function setSaveStatus(message) {
            const status = document.querySelector('[data-theme-status]');

            if (status) {
                status.textContent = message;
            }
        }

        async function saveAccountPreference(preference) {
            if (!updateUrl) {
                return;
            }

            try {
                const response = await fetch(updateUrl, {
                    method: 'PATCH',
                    keepalive: true,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ theme_preference: preference }),
                });

                if (!response.ok) {
                    throw new Error(`Theme preference request failed (${response.status}).`);
                }

                const result = await response.json();

                if (result.theme_preference !== preference) {
                    throw new Error('The saved theme preference did not match the selected theme.');
                }

                setSaveStatus('Theme preference saved to your account.');
            } catch (error) {
                console.error('Unable to save the account theme preference.', error);
                setSaveStatus('Theme changed on this device, but could not be saved to your account.');
            }
        }

        function applyChoice(choice, persist = false) {
            const preference = normalizeChoice(choice);

            root.dataset.themePreference = preference;
            root.dataset.theme = preference;

            document.querySelectorAll('[data-theme-option]').forEach((option) => {
                option.checked = option.value === preference;
            });

            if (persist) {
                try {
                    window.localStorage.setItem(key, preference);
                } catch (error) {
                    console.error('Unable to save the theme preference.', error);
                }

                void saveAccountPreference(preference);
            }
        }

        window.trackTallySetTheme = (choice) => applyChoice(choice, true);
        const initialChoice = readChoice();
        applyChoice(initialChoice);

        if (validChoices.includes(accountChoice)) {
            try {
                window.localStorage.setItem(key, initialChoice);
            } catch (error) {
                console.error('Unable to sync the account theme preference to this device.', error);
            }
        }

        document.addEventListener('change', (event) => {
            const option = event.target;

            if (option instanceof HTMLInputElement
                && option.matches('[data-theme-option]')
                && option.checked) {
                applyChoice(option.value, true);
            }
        });

        window.addEventListener('storage', (event) => {
            if (event.key === key) {
                applyChoice(event.newValue);
            }
        });
    })();
</script>

<link rel="stylesheet" href="{{ asset('css/theme.css') }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])
