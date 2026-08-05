<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Print Barcode</title>
    <style>
        /* ទាញយក Font ដែលពេញនិយមសម្រាប់ភាសាខ្មែរ */
        @import url('https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&family=Freehand&display=swap');

        body {
            font-family: 'Kantumruy Pro', sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
            -webkit-print-color-adjust: exact;
        }

        @media print {
        @page {
            /* ទំហំត្រូវនឹង Driver: Width 1.34in, Height 1.04in */
            size: 34mm 26.4mm; 
            margin: 0;
        }

    .label {
        width: 34mm;
        height: 26.4mm;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center; 
        padding: 0;
        margin: 0;
        overflow: hidden; 
    }

    .header-title {
        font-size: 10px; 
        font-weight: bold;
        margin-bottom: 1mm;
    }

    .barcode-section {
        display: block;
        width: 100%;
        text-align: center;
    }
    .barcode-section > div {
        margin: 0 auto !important; 
    }

    .footer-section p {
        font-size: 9px;
        margin-top: 1mm;
    }

    }
    </style>
</head>

<body>
    <div class="print-area">
        @foreach ($data as $row)
            @php
                $logo = \Modules\Setting\Entities\Setting::where('setting_key', 'core.company_name')->value('setting_value');
                $complete = $row->number_qrcode;
                $branch = \Modules\Branch\Entities\Branch::where('id', auth()->user()->branch_id)->first();
            @endphp
            <div class="label">
                <div class="header-title">
                    {{-- {{$client->first_name}} {{$client->last_name}} --}}
                </div>
                <div class="barcode-section">
                 {!! DNS1D::getBarcodeSVG(strval('TE'.$complete), 'C128', 1.1, 45, 'black', false) !!}
                </div>
                <div class="footer-section">
                    <p>TE{{$complete}}</p>
                </div>
            </div>
        @endforeach
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            setTimeout(function() {
                window.print();
            }, 500); // ពន្យារពេលបន្តិចដើម្បីឱ្យ Barcode Render ចប់
        });
    </script>
</body>
</html>