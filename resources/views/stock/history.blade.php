<x-app-layout>
    <x-slot name="header">
        <h1>📜 ประวัติการปรับปรุงสต๊อก</h1>
    </x-slot>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>วัน-เวลา</th>
                        <th>สินค้า / SKU</th>
                        <th>ประเภท</th>
                        <th>จำนวน</th>
                        <th>เหตุผล</th>
                        <th>ผู้ทำรายการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adjustments as $adjustment)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $adjustment->created_at->format('d/m/Y') }}</div>
                                <small style="color: var(--secondary);">{{ $adjustment->created_at->format('H:i') }}
                                    น.</small>
                            </td>
                            <td>
                                <strong>{{ $adjustment->product->name }}</strong><br>
                                <small>{{ $adjustment->product->sku ?? '-' }}</small>
                            </td>
                            <td>
                                @if($adjustment->type === 'in')
                                    <span class="badge badge-success">📦 รับเข้า</span>
                                @else
                                    <span class="badge badge-danger">📤 นำออก</span>
                                @endif
                            </td>
                            <td>
                                <strong
                                    style="font-size: 1.1rem; color: {{ $adjustment->type === 'in' ? 'var(--primary)' : 'var(--danger)' }}">
                                    {{ $adjustment->type === 'in' ? '+' : '-' }}{{ $adjustment->amount }}
                                </strong>
                            </td>
                            <td>{{ $adjustment->reason }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div
                                        style="width: 24px; height: 24px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 10px;">
                                        👤</div>
                                    {{ $adjustment->user->name }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted" style="padding: 4rem;">
                                ไม่พบประวัติการปรับปรุงสต๊อก
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $adjustments->links() }}
        </div>
    </div>
</x-app-layout>