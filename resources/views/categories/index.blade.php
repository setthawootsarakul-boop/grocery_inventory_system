<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-col-mobile items-start gap-2">
            <h1>📂 หมวดหมู่สินค้า</h1>
            <a href="{{ route('categories.create') }}" class="btn btn-primary w-full-mobile text-center">
                + เพิ่มหมวดหมู่
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="card" style="background: #d1fae5; border-color: #10b981; color: #065f46; margin-bottom: 2rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="card" style="background: #fee2e2; border-color: #ef4444; color: #991b1b; margin-bottom: 2rem;">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 30%;">ชื่อหมวดหมู่</th>
                        <th style="width: 40%;">รายละเอียด</th>
                        <th style="width: 15%;">จำนวนสินค้า</th>
                        <th style="width: 15%; text-align: right;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td class="text-muted">{{ Str::limit($category->description, 50) }}</td>
                            <td><span class="badge"
                                    style="background: #f1f5f9; color: var(--secondary);">{{ $category->products_count }}
                                    รายการ</span></td>
                            <td style="text-align: right;">
                                <div class="flex gap-2 flex-wrap" style="justify-content: flex-end;">
                                    <a href="{{ route('stock.bulk', $category) }}" class="btn btn-primary"
                                        style="background: #0ea5e9; padding: 5px 12px;">📊 ปรับสต๊อกหมวดนี้</a>
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline"
                                        style="padding: 5px 10px;">แก้ไข</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                        onsubmit="return confirm('ลบหมวดหมู่และสินค้าทั้งหมดในนี้?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 5px 10px;">ลบ</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="padding: 3rem;">ยังไม่มีข้อมูลหมวดหมู่
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>