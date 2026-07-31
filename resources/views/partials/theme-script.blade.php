{{--
    Theme bootstrap. Must sit inside <head>, as early as possible and before
    any stylesheet that reads the tokens, so the resolved theme is on <html>
    before first paint. Otherwise the page flashes the wrong theme.

    Modes are 'light' | 'dark' | 'system' (the default). The mode is stored in
    localStorage; the *resolved* theme is expressed as a `dark` class on <html>
    — which is also what Tailwind's darkMode: 'class' strategy reads. So one
    switch drives both the hand-written chrome CSS and every Tailwind `dark:`
    utility, with no second source of truth.

    Pair with partials/theme-tokens for the app palette, and
    partials/theme-switch for the control itself.
--}}
<script>
(function () {
    var KEY  = 'iconmed-theme';
    var root = document.documentElement;
    var mql  = window.matchMedia('(prefers-color-scheme: dark)');

    function isDark(mode) {
        if (mode === 'dark')  return true;
        if (mode === 'light') return false;
        return mql.matches;
    }

    function apply(mode) {
        root.classList.toggle('dark', isDark(mode));
        root.setAttribute('data-theme-mode', mode);
    }

    var mode = 'system';
    try { mode = localStorage.getItem(KEY) || 'system'; } catch (e) { /* private mode */ }
    if (['light', 'dark', 'system'].indexOf(mode) === -1) mode = 'system';
    apply(mode);

    // Track the OS while the user is on 'system'.
    mql.addEventListener('change', function () {
        if (root.getAttribute('data-theme-mode') === 'system') apply('system');
    });

    // Keep other open tabs in step.
    window.addEventListener('storage', function (e) {
        if (e.key === KEY) apply(e.newValue || 'system');
    });

    // Delegated so it works no matter where the switch is rendered, and
    // without waiting for DOMContentLoaded.
    document.addEventListener('click', function (e) {
        var btn = e.target.closest && e.target.closest('[data-theme-set]');
        if (!btn) return;
        var next = btn.getAttribute('data-theme-set');
        try { localStorage.setItem(KEY, next); } catch (err) { /* private mode */ }
        apply(next);
    });
})();
</script>

<style>
    /* Deliberately palette-agnostic: neutral grey alphas and currentColor, so
       the control looks right in the app chrome, the auth pages and the
       marketing header without any of them needing to style it. */
    .theme-switch {
        display: inline-flex; align-items: center; gap: 2px;
        padding: 3px; border-radius: 100px;
        background: rgba(128, 128, 128, .16);
    }
    .theme-switch button {
        display: inline-flex; align-items: center; justify-content: center;
        width: 26px; height: 26px; padding: 0;
        border: none; border-radius: 100px;
        background: transparent; color: currentColor;
        cursor: pointer; opacity: .55;
        transition: background .15s, opacity .15s;
    }
    .theme-switch button:hover { opacity: .9; }
    .theme-switch button:focus-visible { outline: 2px solid currentColor; outline-offset: 1px; }

    html[data-theme-mode="light"]  .theme-switch [data-theme-set="light"],
    html[data-theme-mode="dark"]   .theme-switch [data-theme-set="dark"],
    html[data-theme-mode="system"] .theme-switch [data-theme-set="system"] {
        background: rgba(128, 128, 128, .3);
        opacity: 1;
    }
</style>
