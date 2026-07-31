{{--
    App palette. Single source of truth for the tokens the hand-written chrome
    CSS consumes, replacing the :root block that used to be duplicated in
    layouts/app, cart/index, orders/index and bot/index.

    Light is Catppuccin Latte, dark is Catppuccin Mocha — the same family, so
    hues stay consistent across modes.

    `html.dark` (0,1,1) deliberately outranks `:root` (0,1,0) on specificity
    rather than relying on source order, so the override holds wherever this
    partial ends up relative to other stylesheets.
--}}
<style>
    /* ── Light — Catppuccin Latte ── */
    :root {
        --base:     #EFF1F5;
        --mantle:   #E6E9EF;
        --crust:    #DCE0E8;
        --surface0: #CCD0DA;
        --surface1: #BCC0CC;
        --surface2: #ACB0BE;
        --text:     #4C4F69;
        --subtext:  #6C6F85;
        --mauve:    #8839EF;
        --blue:     #1E66F5;
        --green:    #40A02B;
        --red:      #D20F39;
        --yellow:   #DF8E1D;
        --peach:    #FE640B;
        --teal:     #179299;

        /* Accent tints. Previously hardcoded rgba() literals of the Mocha
           accents, which stayed washed out on a light background. */
        --mauve-soft:  rgba(136,  57, 239, .12);
        --green-soft:  rgba( 64, 160,  43, .12);
        --red-soft:    rgba(210,  15,  57, .12);
        --blue-soft:   rgba( 30, 102, 245, .12);
        --yellow-soft: rgba(223, 142,  29, .14);
        --peach-soft:  rgba(254, 100,  11, .12);

        --font: 'Inter', system-ui, sans-serif;
    }

    /* ── Dark — Catppuccin Mocha ── */
    html.dark {
        --base:     #1E1E2E;
        --mantle:   #181825;
        --crust:    #11111B;
        --surface0: #313244;
        --surface1: #45475A;
        --surface2: #585B70;
        --text:     #CDD6F4;
        --subtext:  #A6ADC8;
        --mauve:    #CBA6F7;
        --blue:     #89B4FA;
        --green:    #A6E3A1;
        --red:      #F38BA8;
        --yellow:   #F9E2AF;
        --peach:    #FAB387;
        --teal:     #94E2D5;

        --mauve-soft:  rgba(203, 166, 247, .15);
        --green-soft:  rgba(166, 227, 161, .15);
        --red-soft:    rgba(243, 139, 168, .15);
        --blue-soft:   rgba(137, 180, 250, .15);
        --yellow-soft: rgba(249, 226, 175, .15);
        --peach-soft:  rgba(250, 179, 135, .15);
    }
</style>
