<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-col-mobile items-start gap-2">
            <h1>📦 จัดการสินค้า</h1>
            <div class="flex gap-2 w-full-mobile">
                <a href="{{ route('reports.inventory') }}" class="btn btn-outline w-full-mobile">📥 รายงานสินค้า</a>
                <a href="{{ route('products.create') }}" class="btn btn-primary w-full-mobile">+ เพิ่มสินค้า</a>
            </div>
        </div>
    </x-slot>

    <!-- Filter Card -->
    <div class="card" style="padding: 1rem;">
        <form action="{{ route('products.index') }}" method="GET" class="flex gap-2 items-center flex-col-mobile"
            style="flex-wrap: wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 ค้นชื่อหรือ SKU..."
                style="flex: 2; min-width: 200px;" class="w-full-mobile">
            <select name="category_id" style="flex: 1; min-width: 150px;" class="w-full-mobile"
                onchange="this.form.submit()">
                <option value="">ทุกหมวดหมู่</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <div class="flex gap-2 w-full-mobile">
                <a href="{{ route('products.index') }}" class="btn btn-outline w-full-mobile">ล้างค่า</a>
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="card" style="background: #d1fae5; border-color: #10b981; color: #065f46; margin-bottom: 2rem;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>สินค้า / SKU</th>
                        <th>หมวดหมู่</th>
                        <th>ราคา</th>
                        <th>สต๊อก</th>
                        <th>สถานะ</th>
                        <th style="text-align: right;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong><br>
                                <small style="color: var(--secondary);">{{ $product->sku ?? '-' }}</small>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td><strong>{{ number_format($product->unit_price, 2) }} ฿</strong></td>
                            <td style="font-size: 1.1rem; font-weight: 700;">{{ $product->quantity }}</td>
                            <td>
                                @if($product->quantity <= 0)
                                    <span class="badge badge-danger">หมด</span>
                                @elseif($product->quantity <= $product->min_stock_level)
                                    <span class="badge badge-warning">ใกล้หมด</span>
                                @else
                                    <span class="badge badge-success">ปกติ</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="flex gap-2 flex-wrap" style="justify-content: flex-end;">
                                    <a href="{{ route('stock.adjust', $product) }}" class="btn btn-primary"
                                        style="background: #0ea5e9; padding: 5px 12px;">📊 ปรับสต๊อก</a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline"
                                        style="padding: 5px 10px;">แก้ไข</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST"
                                        onsubmit="return confirm('ลบสินค้านี้ออกจากคลัง?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 5px 10px;">ลบ</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted" style="padding: 4rem;">
                                ไม่พบข้อมูลสินค้า
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>