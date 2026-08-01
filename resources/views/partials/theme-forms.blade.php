{{--
    Shared form and button styling, lifted out of layouts/app so the guest
    layout can use the same visual language. Both layouts include this, which
    is what lets the Breeze x-components (text-input, primary-button, …) render
    identically on the auth pages and inside the app.

    Depends on partials/theme-tokens for its colours, so it themes with the
    rest of the app automatically.
--}}
<style>
    /* ── BUTTONS ── */
    .btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        padding: 9px 18px; border-radius: 8px;
        font-size: 13px; font-weight: 600; border: none;
        cursor: pointer; text-decoration: none;
        font-family: var(--font);
        transition: opacity .15s, background .15s;
    }
    .btn:hover { opacity: .85; }
    .btn:focus-visible { outline: 2px solid var(--mauve); outline-offset: 2px; }
    .btn:disabled { opacity: .5; cursor: not-allowed; }
    .btn-mauve   { background: var(--mauve); color: var(--crust); }
    .btn-surface { background: var(--surface0); color: var(--text); }
    .btn-red     { background: var(--red-soft); color: var(--red); }
    .btn-green   { background: var(--green-soft); color: var(--green); }
    .btn-block   { width: 100%; }

    /* ── FORMS ── */
    .form-label {
        font-size: 12px; font-weight: 600; color: var(--subtext);
        margin-bottom: 6px; display: block; letter-spacing: .4px;
    }
    .form-input, .form-select, .form-textarea {
        width: 100%; padding: 10px 14px;
        background: var(--surface0); border: 1px solid var(--surface1);
        border-radius: 8px; color: var(--text); font-size: 13px;
        outline: none; transition: border-color .15s, box-shadow .15s;
        font-family: var(--font);
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        border-color: var(--mauve);
        box-shadow: 0 0 0 3px var(--mauve-soft);
    }
    .form-input::placeholder, .form-textarea::placeholder { color: var(--surface2); }
    .form-input:disabled, .form-textarea:disabled { opacity: .6; cursor: not-allowed; }
    .form-error { font-size: 12px; color: var(--red); margin-top: 6px; }
    .form-error ul { list-style: none; margin: 0; padding: 0; }
    .form-hint { font-size: 13px; color: var(--subtext); line-height: 1.6; }
    .form-status { font-size: 13px; font-weight: 600; color: var(--green); }

    /* Checkboxes keep the native control but adopt the accent colour. */
    .form-check {
        display: inline-flex; align-items: center; gap: 8px;
        font-size: 13px; color: var(--subtext); cursor: pointer;
    }
    .form-check input[type="checkbox"] {
        width: 15px; height: 15px; cursor: pointer;
        accent-color: var(--mauve);
    }

    /* ── LINKS ── */
    .link-muted {
        font-size: 13px; color: var(--subtext);
        text-decoration: underline; text-underline-offset: 2px;
        background: none; border: none; padding: 0; cursor: pointer;
        font-family: var(--font); transition: color .15s;
    }
    .link-muted:hover { color: var(--text); }
</style>
