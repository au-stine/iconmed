{{--
    Three-way theme control. Behaviour and styling live in
    partials/theme-script, which must already be included in <head>.

    Plain buttons with a data attribute — the delegated listener picks them up,
    so this can be dropped anywhere without extra wiring.
--}}
<div class="theme-switch" role="group" aria-label="Colour theme">
    <button type="button" data-theme-set="light" title="Light" aria-label="Light theme">
        <x-icon name="sun" size="14" />
    </button>
    <button type="button" data-theme-set="system" title="Match system" aria-label="Match system theme">
        <x-icon name="system" size="14" />
    </button>
    <button type="button" data-theme-set="dark" title="Dark" aria-label="Dark theme">
        <x-icon name="moon" size="14" />
    </button>
</div>
