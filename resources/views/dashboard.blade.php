<x-app-layout>
    <x-slot name="header">
        <h1>📊 ภาพรวมระบบคลังสินค้า</h1>
    </x-slot>

    <div class="stats-grid">
        <div class="stat-card" style="border-left-color: #3b82f6;">
            <div class="stat-label">สินค้าทั้งหมด</div>
            <div class="stat-value">{{ $totalProducts }}</div>
            <div class="text-muted">รายการ</div>
        </div>

        <div class="stat-card" style="border-left-color: #8b5cf6;">
            <div class="stat-label">หมวดหมู่</div>
            <div class="stat-value">{{ $totalCategories }}</div>
            <div class="text-muted">หมวด</div>
        </div>

        <div class="stat-card" style="border-left-color: #10b981;">
            <div class="stat-label">มูลค่าสินค้าในคลัง</div>
            <div class="stat-value text-primary" style="color: var(--primary);">{{ number_format($totalStockValue, 2) }}
                ฿</div>
            <div class="text-muted">รวมทุกรายการ</div>
        </div>

        <div class="stat-card" style="border-left-color: #ef4444;">
            <div class="stat-label">สินค้าใกล้หมด/หมด</div>
            <div class="stat-value text-danger" style="color: var(--danger);">{{ $lowStockCount + $outOfStockCount }}
            </div>
            <div class="text-muted">ควรสั่งเพิ่ม</div>
        </div>
    </div>

    <!-- Stock Movement Chart -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3>📈 ความเคลื่อนไหวสต๊อก (7 วันล่าสุด)</h3>
        </div>
        <div style="height: 350px; padding: 1rem;">
            <canvas id="stockChart"></canvas>
        </div>
    </div>

    <div class="grid-2-1">
        <!-- Alerts Area -->
        <div class="card">
            <div class="card-header">
                <h3>⚠️ รายการสินค้าที่ต้องดำเนินการ</h3>
                @if($lowStockCount > 0)
                    <a href="{{ route('reports.low-stock') }}" class="btn btn-outline"
                        style="font-size: 12px; padding: 5px 10px;">ดาวน์โหลด PDF</a>
                @endif
            </div>

            @if($lowStockProducts->count() > 0)
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>สินค้า</th>
                                <th>หมวดหมู่</th>
                                <th>คงเหลือ</th>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockProducts as $product)
                                <tr>
                                    <td>
                                        <strong>{{ $product->name }}</strong><br>
                                        <small style="color: var(--secondary);">{{ $product->sku }}</small>
                                    </td>
                                    <td>{{ $product->category->name }}</td>
                                    <td>
                                        <span class="badge {{ $product->quantity <= 0 ? 'badge-danger' : 'badge-warning' }}">
                                            {{ $product->quantity }} ชิ้น
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('stock.adjust', $product) }}" class="btn btn-primary"
                                            style="padding: 5px 12px; font-size: 12px;">เติมสต๊อก</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center" style="padding: 3rem;">
                    <span style="font-size: 3rem;">✅</span>
                    <p style="margin-top: 1rem; color: var(--secondary);">สต๊อกสินค้าปกติดี ไม่พบสินค้าใกล้หมด</p>
                </div>
            @endif
        </div>

        <!-- Shortcuts Area -->
        <div class="card">
            <div class="card-header">
                <h3>🚀 ทางลัด</h3>
            </div>
            <div class="flex" style="flex-direction: column; gap: 1rem;">
                <a href="{{ route('products.create') }}" class="btn btn-primary" style="padding: 1.25rem;">➕
                    เพิ่มสินค้าใหม่</a>
                <a href="{{ route('categories.create') }}" class="btn btn-outline" style="padding: 1.25rem;">📂
                    จัดการหมวดหมู่</a>
                <a href="{{ route('stock.history') }}" class="btn btn-secondary" style="padding: 1.25rem;">📜
                    ดูประวัติสต๊อก</a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('stockChart');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                            label: 'รับเข้า (In)',
                            data: {!! json_encode($chartInData) !!},
                            backgroundColor: '#10b981',
                            borderRadius: 5,
                            barPercentage: 0.6,
                        },
                        {
                            label: 'นำออก (Out)',
                            data: {!! json_encode($chartOutData) !!},
                            backgroundColor: '#ef4444',
                            borderRadius: 5,
                            barPercentage: 0.6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    family: "'Inter', sans-serif",
                                    size: 14
                                },
                                padding: 20
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            titleFont: {
                                size: 14,
                                family: "'Inter', sans-serif"
                            },
                            bodyFont: {
                                size: 13,
                                family: "'Inter', sans-serif"
                            },
                            displayColors: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false,
                            },
                            ticks: {
                                font: {
                                    family: "'Inter', sans-serif"
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    family: "'Inter', sans-serif"
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                }
            });
        });
    </script>
</x-app-layout>