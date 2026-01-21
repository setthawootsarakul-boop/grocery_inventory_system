<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        @font-face {
            font-family: 'Sarabun';
            src: url("{{ public_path('fonts/Sarabun-Regular.ttf') }}") format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'Sarabun';
            src: url("{{ public_path('fonts/Sarabun-Bold.ttf') }}") format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        @page {
            margin: 1cm;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            font-size: 13px;
            /* Reduced font size to see more data */
            line-height: 1.2;
            color: #333;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            table-layout: fixed;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 4px 6px;
            /* Tightened padding */
            text-align: left;
            word-wrap: break-word;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        h1 {
            margin: 0;
            font-size: 18px;
        }

        p {
            margin: 2px 0;
            color: #666;
            font-size: 10px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>รายงานสินค้าคงเหลือทั้งหมด</h1>
        <p>วันที่ออกรายงาน: {{ date('d/m/Y H:i') }} น.</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 7%; text-align: center;">ลำดับ</th>
                <th style="width: 15%;">SKU</th>
                <th style="width: 33%;">ชื่อสินค้า</th>
                <th style="width: 20%;">หมวดหมู่</th>
                <th style="width: 12%; text-align: right;">ราคา</th>
                <th style="width: 13%; text-align: right;">คงเหลือ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $product->sku ?? '-' }}</td>
                    <td style="font-weight: bold;">{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td class="text-right">{{ number_format($product->unit_price, 2) }}</td>
                    <td class="text-right">{{ $product->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>รวมทั้งสิ้น {{ $products->count() }} รายการ</p>
    </div>
</body>

</html>