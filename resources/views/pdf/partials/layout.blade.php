{{--
    Shared shell for every generated document.

    Print-oriented on purpose: white ground, black text, no theme tokens. These
    are paper artefacts, not screens, and must stay legible photocopied or
    faxed — so nothing here depends on the light/dark setting.

    dompdf supports neither flexbox nor grid, so layout is tables and floats.
--}}
@php
    $company = config('company');
    // dompdf needs the gd extension to rasterise PNGs. Without it, embedding
    // the logo throws — fall back to a typographic wordmark instead.
    $canEmbedLogo = extension_loaded('gd') && file_exists(public_path('images/logo.png'));
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }} {{ $reference }}</title>
    <style>
        @page { margin: 26mm 16mm 22mm 16mm; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px; color: #1A1A1A; margin: 0;
        }

        .letterhead { width: 100%; border-bottom: 2px solid #1A1A1A; padding-bottom: 10px; margin-bottom: 18px; }
        .letterhead td { vertical-align: top; }
        .logo { height: 46px; }
        .wordmark { font-size: 19px; font-weight: bold; letter-spacing: -.4px; }
        .tagline { font-size: 9px; color: #666; margin-top: 2px; }
        .company-meta { font-size: 9px; color: #444; line-height: 1.6; text-align: right; }

        .doc-title { font-size: 21px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px; }
        .doc-ref { font-size: 10px; color: #555; }

        .panels { width: 100%; margin: 16px 0 14px; }
        .panels td { vertical-align: top; width: 50%; padding-right: 14px; }
        .panel-label { font-size: 8px; font-weight: bold; text-transform: uppercase; letter-spacing: .8px; color: #777; margin-bottom: 4px; }
        .panel-body { font-size: 10px; line-height: 1.65; }
        .panel-body strong { font-size: 11px; }

        table.items { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.items thead th {
            background: #F0F0F0; border-bottom: 1.5px solid #1A1A1A;
            font-size: 8px; font-weight: bold; text-transform: uppercase; letter-spacing: .6px;
            padding: 7px 8px; text-align: left;
        }
        table.items tbody td { padding: 8px; border-bottom: .5px solid #DDD; font-size: 10px; }
        table.items tbody tr:nth-child(even) td { background: #FAFAFA; }
        .num { text-align: right; white-space: nowrap; }
        .center { text-align: center; }
        .muted { color: #777; font-size: 9px; }

        table.totals { width: 46%; margin-left: 54%; margin-top: 12px; border-collapse: collapse; }
        table.totals td { padding: 5px 8px; font-size: 10px; }
        table.totals tr.grand td {
            border-top: 1.5px solid #1A1A1A; font-size: 12px; font-weight: bold; padding-top: 8px;
        }

        .stamp {
            display: inline-block; border: 2px solid #1A1A1A; border-radius: 4px;
            padding: 5px 12px; font-size: 11px; font-weight: bold;
            text-transform: uppercase; letter-spacing: 1.2px;
        }
        .stamp-muted { border-color: #999; color: #666; }

        .note { margin-top: 16px; font-size: 9px; color: #555; line-height: 1.6; }
        .sign-row { width: 100%; margin-top: 34px; }
        .sign-row td { width: 50%; padding-right: 24px; font-size: 9px; color: #555; vertical-align: bottom; }
        .sign-line { border-bottom: .8px solid #999; height: 30px; margin-bottom: 4px; }

        .footer {
            position: fixed; bottom: -14mm; left: 0; right: 0;
            font-size: 8px; color: #888; text-align: center;
            border-top: .5px solid #DDD; padding-top: 5px;
        }
    </style>
</head>
<body>

    <table class="letterhead">
        <tr>
            <td style="width:55%;">
                @if($canEmbedLogo)
                    <img class="logo" src="{{ public_path('images/logo.png') }}" alt="{{ $company['name'] }}">
                @else
                    <div class="wordmark">{{ $company['name'] }}</div>
                    <div class="tagline">{{ $company['tagline'] }}</div>
                @endif
            </td>
            <td class="company-meta">
                @foreach($company['address'] as $line)
                    {{ $line }}<br>
                @endforeach
                Tel: {{ $company['phone'] }}<br>
                {{ $company['email'] }}<br>
                PIN: {{ $company['kra_pin'] }}
            </td>
        </tr>
    </table>

    <table style="width:100%;">
        <tr>
            <td>
                <div class="doc-title">{{ $title }}</div>
                <div class="doc-ref">
                    No. <strong>{{ $reference }}</strong>
                    &nbsp;&middot;&nbsp; Issued {{ $generatedAt->format('d M Y, H:i') }}
                </div>
            </td>
            <td style="text-align:right;">
                @yield('stamp')
            </td>
        </tr>
    </table>

    @yield('content')

    <div class="footer">
        {{ $company['name'] }} &middot; {{ $company['email'] }} &middot; {{ $company['phone'] }}
        &nbsp;|&nbsp; {{ $title }} {{ $reference }}
    </div>

    {{-- dompdf resolves page numbers only in an inline script block. --}}
    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_text(
                $pdf->get_width() / 2 - 8, $pdf->get_height() - 34,
                "{PAGE_NUM} of {PAGE_COUNT}", null, 7, [0.53, 0.53, 0.53]
            );
        }
    </script>

</body>
</html>
