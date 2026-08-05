<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QR Label Roll Print</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Battambang&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;700&display=swap');

    body {
      font-family: 'Noto Sans Khmer', 'Battambang', sans-serif !important;
      margin: 0;
      padding: 0;
      background: #fff;
    }
    /* ✅ Label size — exactly matches your roll size */
  @media print {
    @page {
      size: 26.4mm 34mm;
      margin: 0;
    }
  }

    html, body {
      width: 26.4mm;
      margin: 0;
      padding: 0;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }

    .print-area {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      width: 26.4mm;
      margin: 0 auto;
    }

    /* Each label box */
    .label {
      width: 26.4mm;
      height: 34mm;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      border: none;
      page-break-inside: avoid; /* continuous */
    }

    /* img.logo {
      width: 8mm;
      height: 8mm;
      object-fit: cover;
      border-radius: 50%;
      border: 0.2mm solid #000;
      margin-bottom: 0.5mm;
    } */

    .barcode-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      font-size: 6px;
    }

    .barcode-container p {
      margin: 0;
      font-size: 6.5px;
      font-weight: bold;
    }

    @media print {
      html, body {
        width: 26.4mm;
      }

      .label {
        page-break-after: auto;
      }

     
      .label:last-child {
        page-break-after: avoid;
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
      @endphp
      <div class="label">
        <div class="barcode-container">
           <div style="margin-top:0px;padding:0px">
            <p style="font-size: 10px">{{$client->first_name}} {{$client->last_name}}</p>
          </div>
          <div>
            {!! QrCode::size(85)->generate('PO'.$complete) !!}
            <!-- {!! DNS1D::getBarcodeHTML(strval('PO'.$complete), 'C128', 2, 80) !!} -->
          </div>
          <p style="font-size: 7px">{{$logo}}:{{$complete}}</p>
        </div>
      </div>
    @endforeach
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script>
    $(document).ready(function() {
      window.print();
    });
  </script>
</body>
</html>
