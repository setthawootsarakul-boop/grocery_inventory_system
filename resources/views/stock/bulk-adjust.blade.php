<x-app-layout>
    <x-slot name="header">
        <h1>📊 ปรับสต๊อกทั้งหมวดหมู่: {{ $category->name }}</h1>
    </x-slot>

    <div class="card">
        <form action="{{ route('stock.bulk.update') }}" method="POST">
            @csrf

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>สินค้า</th>
                            <th>คงเหลือปัจจุบัน</th>
                            <th>ปรับยอด (+/-)</th>
                            <th>เหตุผล (ถ้ามี)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $index => $product)
                            <tr>
                                <td>
                                    <strong>{{ $product->name }}</strong><br>
                                    <small class="text-muted">{{ $product->sku }}</small>
                                    <input type="hidden" name="adjustments[{{ $index }}][product_id]"
                                        value="{{ $product->id }}">
                                </td>
                                <td>
                                    <span class="badge {{ $product->quantity <= 0 ? 'badge-danger' : 'badge-success' }}">
                                        {{ $product->quantity }}
                                    </span>
                                </td>
                                <td>
                                    <input type="number" name="adjustments[{{ $index }}][amount]" class="form-control"
                                        placeholder="0" style="width: 100px; text-align: center;">
                                    <br><small class="text-muted">ใส่ - เพื่อลด</small>
                                </td>
                                <td>
                                    <input type="text" name="adjustments[{{ $index }}][reason]" class="form-control"
                                        placeholder="ระบุเหตุผล (ไม่บังคับ)">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex gap-2" style="justify-content: flex-end; padding: 2rem;">
                <a href="{{ route('categories.index') }}" class="btn btn-outline" style="padding: 1rem 2rem;">ยกเลิก</a>
                <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">💾 บันทึกทั้งหมด</button>
            </div>
        </form>
    </div>
</x-app-layout>