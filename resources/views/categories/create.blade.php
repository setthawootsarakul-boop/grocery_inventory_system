<x-app-layout>
    <x-slot name="header">
        <h1>➕ เพิ่มหมวดหมู่สินค้า</h1>
    </x-slot>

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">ชื่อหมวดหมู่ <span style="color: red;">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    placeholder="เช่น อาหารแห้ง, เครื่องเทศ">
                @error('name') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="description">รายละเอียดเพิ่มเติม</label>
                <textarea name="description" id="description" rows="4"
                    placeholder="ระบุรายละเอียดของหมวดหมู่นี้...">{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-2 flex-col-mobile" style="justify-content: flex-end; margin-top: 2rem;">
                <a href="{{ route('categories.index') }}" class="btn btn-outline w-full-mobile"
                    style="padding: 0.75rem 2rem;">ยกเลิก</a>
                <button type="submit" class="btn btn-primary w-full-mobile"
                    style="padding: 0.75rem 2.5rem;">บันทึกหมวดหมู่</button>
            </div>
        </form>
    </div>
</x-app-layout>