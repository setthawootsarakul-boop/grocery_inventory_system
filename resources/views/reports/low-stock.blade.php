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
            text-align: left;
            word-wrap: break-word;
        }

        th {
            background-color: #fff5f5;
            color: #c53030;
            font-weight: bold;
            font-size: 11px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            color: #c53030;
        }

        h1 {
            margin: 0;
            font-size: 18px;
        }

        p {
            margin: 2px 0;
            font-size: 10px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .low-stock {
            color: #c53030;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>รายงานสินค้าควรสั่งเพิ่ม (ใกล้หมด)</h1>
        <p>วันที่ออกรายงาน: {{ date('d/m/Y H:i') }} น.</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40%;">ชื่อสินค้า</th>
                <th style="width: 25%;">หมวดหมู่</th>
                <th style="width: 15%; text-align: right;">คงเหลือ</th>
                <th style="width: 20%; text-align: right;">ขั้นต่ำ</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td style="font-weight: bold;">{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td class="text-right low-stock">{{ $product->quantity }}</td>
                    <td class="text-right">{{ $product->min_stock_level }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">ไม่มีสินค้าที่ต้องการการเติมสต๊อก</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>