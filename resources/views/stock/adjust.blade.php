<x-app-layout>
    <x-slot name="header">
        <h1>📊 ปรับปรุงสต๊อกสินค้า</h1>
    </x-slot>

    <div class="flex flex-col-mobile" style="gap: 2rem; align-items: flex-start;">
        <!-- Product info card -->
        <div class="card w-full-mobile" style="flex: 1;">
            <div class="card-header">
                <h3>ข้อมูลสินค้าปัจจุบัน</h3>
            </div>
            <div style="font-size: 1.1rem; space-y: 1rem;">
                <div class="mb-4">
                    <label style="color: var(--secondary);">ชื่อสินค้า</label>
                    <div style="font-weight: 700; font-size: 1.5rem;">{{ $product->name }}</div>
                </div>
                <div class="mb-4">
                    <label style="color: var(--secondary);">คงเหลือปัจจุบัน</label>
                    <div style="font-weight: 800; font-size: 3rem; color: var(--primary);">{{ $product->quantity }}
                        <small style="font-size: 1rem; color: var(--secondary);">ชิ้น</small>
                    </div>
                </div>
                <div class="flex gap-2 flex-wrap">
                    <div class="badge" style="background: #f1f5f9;">SKU: {{ $product->sku ?? '-' }}</div>
                    <div class="badge" style="background: #f1f5f9;">หมวดหมู่: {{ $product->category->name }}</div>
                </div>
            </div>
        </div>

        <!-- Adjustment form card -->
        <div class="card w-full-mobile" style="flex: 1.5; border-top: 5px solid var(--primary);">
            <div class="card-header">
                <h3>ทำรายการปรับสต๊อก</h3>
            </div>
            <form action="{{ route('stock.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="form-group">
                    <label>ลักษณะการปรับ <span style="color: red;">*</span></label>
                    <div class="flex gap-4 flex-col-mobile">
                        <label
                            style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; border: 1px solid var(--border); padding: 1rem; border-radius: 0.5rem; flex: 1;">
                            <input type="radio" name="type" value="in" checked style="width: auto;">
                            <strong>➕ รับเข้าสินค้า</strong>
                        </label>
                        <label
                            style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; border: 1px solid var(--border); padding: 1rem; border-radius: 0.5rem; flex: 1;">
                            <input type="radio" name="type" value="out" style="width: auto;">
                            <strong>➖ นำสินค้าออก</strong>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="amount">จำนวนที่ปรับ <span style="color: red;">*</span></label>
                    <input type="number" name="amount" id="amount" min="1" required
                        style="font-size: 1.5rem; font-weight: 700; text-align: center;">
                </div>

                <div class="form-group">
                    <label for="reason">เหตุผลในการปรับ</label>
                    <select name="reason" id="reason">
                        <option value="">-- เลือกเหตุผล --</option>
                        <option value="เติมสต๊อกสินค้า">📦 เติมสต๊อกสินค้า / รับสินค้าใหม่</option>
                        <option value="สินค้าชำรุด/พัง">❌ สินค้าชำรุด / เสียหาย</option>
                        <option value="สินค้าหมดอายุ">⏰ สินค้าหมดอายุ</option>
                        <option value="ปรับปรุงยอด (Stock Count)">📝 ปรับปรุงยอดจากการนับจริง</option>
                        <option value="อื่นๆ">💡 อื่นๆ</option>
                    </select>
                </div>

                <div class="flex gap-2 flex-col-mobile" style="justify-content: flex-end; margin-top: 2rem;">
                    <a href="{{ route('products.index') }}" class="btn btn-outline w-full-mobile"
                        style="padding: 0.75rem 2rem;">ยกเลิก</a>
                    <button type="submit" class="btn btn-primary w-full-mobile"
                        style="padding: 0.75rem 2.5rem; background: #0ea5e9;">ยืนยันการปรับสต๊อก</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>