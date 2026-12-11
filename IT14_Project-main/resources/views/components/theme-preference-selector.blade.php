@props(['preference' => 'light'])

<div class="theme-options" role="radiogroup" aria-label="Color theme">
    <label class="theme-option">
        <input
            type="radio"
            name="theme_preference"
            value="light"
            data-theme-option
            @checked($preference === 'light')
        >
        <span class="theme-option-icon" aria-hidden="true">&#9728;</span>
        <span class="theme-option-copy">
            <strong>Light Mode</strong>
            <small>Use the light appearance</small>
        </span>
    </label>

    <label class="theme-option">
        <input
            type="radio"
            name="theme_preference"
            value="dark"
            data-theme-option
            @checked($preference === 'dark')
        >
        <span class="theme-option-icon" aria-hidden="true">&#9790;</span>
        <span class="theme-option-copy">
            <strong>Dark Mode</strong>
            <small>Use the dark appearance</small>
        </span>
    </label>
</div>

<p class="theme-save-status" data-theme-status role="status" aria-live="polite"></p>
