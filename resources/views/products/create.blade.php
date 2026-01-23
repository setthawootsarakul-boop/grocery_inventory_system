<x-app-layout>
    <x-slot name="header">
        <h1>➕ เพิ่มสินค้าใหม่</h1>
    </x-slot>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="grid-2">
                <div class="form-group">
                    <label for="name">ชื่อสินค้า <span style="color: red;">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label for="category_id">หมวดหมู่ <span style="color: red;">*</span></label>
                    <select name="category_id" id="category_id" required>
                        <option value="">เลือกหมวดหมู่</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="sku">SKU / รหัสสินค้า</label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku') }}" placeholder="เว้นว่างไว้หากไม่มี">
                </div>

                <div class="form-group">
                    <label for="unit_price">ราคาต่อหน่วย (฿) <span style="color: red;">*</span></label>
                    <input type="number" step="0.01" name="unit_price" id="unit_price"
                        value="{{ old('unit_price', 0) }}" required>
                </div>

                <div class="form-group">
                    <label for="quantity">จำนวนเริ่มต้นในคลัง <span style="color: red;">*</span></label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 0) }}" required>
                </div>

                <div class="form-group">
                    <label for="min_stock_level">ระดับแจ้งเตือนสต๊อกต่ำ <span style="color: red;">*</span></label>
                    <input type="number" name="min_stock_level" id="min_stock_level"
                        value="{{ old('min_stock_level', 5) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="description">รายละเอียดสินค้า</label>
                <textarea name="description" id="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="notes">หมายเหตุเพิ่มเติม</label>
                <textarea name="notes" id="notes" rows="2">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-2 flex-col-mobile"
                style="justify-content: flex-end; margin-top: 2rem; border-top: 1px solid var(--border); padding-top: 1.5rem;">
                <a href="{{ route('products.index') }}" class="btn btn-outline w-full-mobile"
                    style="padding: 0.75rem 2rem;">ยกเลิก</a>
                <button type="submit" class="btn btn-primary w-full-mobile"
                    style="padding: 0.75rem 2.5rem;">บันทึกข้อมูลสินค้า</button>
            </div>
        </form>
    </div>
</x-app-layout>