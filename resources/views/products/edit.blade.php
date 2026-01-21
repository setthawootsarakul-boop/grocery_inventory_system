<x-app-layout>
    <x-slot name="header">
        <h1>✏️ แก้ไขข้อมูลสินค้า</h1>
    </x-slot>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label for="name">ชื่อสินค้า <span style="color: red;">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="category_id">หมวดหมู่ <span style="color: red;">*</span></label>
                    <select name="category_id" id="category_id" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="sku">SKU / รหัสสินค้า</label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}">
                </div>

                <div class="form-group">
                    <label for="unit_price">ราคาต่อหน่วย (฿) <span style="color: red;">*</span></label>
                    <input type="number" step="0.01" name="unit_price" id="unit_price"
                        value="{{ old('unit_price', $product->unit_price) }}" required>
                </div>

                <div class="form-group">
                    <label for="quantity">จำนวนคงเหลือในคลัง <span style="color: red;">*</span></label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $product->quantity) }}"
                        required>
                    <small style="color: var(--warning); font-weight: 600;">⚠️ แนะนำให้ปรับสต๊อกผ่านเมนู "ปรับสต๊อก"
                        เพื่อบันทึกเหตุผล</small>
                </div>

                <div class="form-group">
                    <label for="min_stock_level">ระดับแจ้งเตือนสต๊อกต่ำ <span style="color: red;">*</span></label>
                    <input type="number" name="min_stock_level" id="min_stock_level"
                        value="{{ old('min_stock_level', $product->min_stock_level) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="description">รายละเอียดสินค้า</label>
                <textarea name="description" id="description"
                    rows="3">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="notes">หมายเหตุเพิ่มเติม</label>
                <textarea name="notes" id="notes" rows="2">{{ old('notes', $product->notes) }}</textarea>
            </div>

            <div class="flex gap-2"
                style="justify-content: flex-end; margin-top: 2rem; border-top: 1px solid var(--border); padding-top: 1.5rem;">
                <a href="{{ route('products.index') }}" class="btn btn-outline"
                    style="padding: 0.75rem 2rem;">ยกเลิก</a>
                <button type="submit" class="btn btn-primary"
                    style="padding: 0.75rem 2.5rem;">อัปเดตข้อมูลสินค้า</button>
            </div>
        </form>
    </div>
</x-app-layout>