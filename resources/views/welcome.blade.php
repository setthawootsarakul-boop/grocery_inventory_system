<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Grocery Inventory System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --bg-light: #f9fafb;
            --text-main: #111827;
            --text-muted: #4b5563;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
            margin: 0;
            line-height: 1.6;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 1.25rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .logo-text {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .hero-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 8rem 2rem;
            text-align: center;
        }

        .hero-badge {
            display: inline-block;
            background: #ecfdf5;
            color: var(--primary-dark);
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 2rem;
        }

        .hero-title {
            font-size: 4.5rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            color: var(--text-main);
            letter-spacing: -0.025em;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto 3rem;
        }

        .cta-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .btn-premium {
            padding: 1rem 2.5rem;
            font-size: 1.125rem;
            font-weight: 700;
            border-radius: 0.75rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-premium-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.39);
        }

        .btn-premium-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.23);
        }

        .btn-premium-outline {
            background: white;
            color: var(--text-main);
            border: 1px solid #e5e7eb;
        }

        .btn-premium-outline:hover {
            border-color: #d1d5db;
            background: #f9fafb;
            transform: translateY(-2px);
        }

        .features-section {
            background: white;
            padding: 8rem 2rem;
            border-top: 1px solid #f3f4f6;
        }

        .section-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
        }

        .feature-item {
            text-align: left;
        }

        .feature-icon-box {
            width: 56px;
            height: 56px;
            background: #f0fdf4;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--text-main);
        }

        .feature-desc {
            color: var(--text-muted);
            line-height: 1.6;
        }

        .footer-minimal {
            border-top: 1px solid #f3f4f6;
            padding: 4rem 2rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            .hero-title { font-size: 3rem; }
            .hero-section { padding: 4rem 1.5rem; }
            .cta-group { flex-direction: column; }
            .btn-premium { width: 100%; }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="logo-text">
            <span>🏪</span>
            <span>{{ config('app.name') }}</span>
        </div>
        <div class="nav-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-premium btn-premium-primary" style="padding: 0.75rem 1.5rem; font-size: 1rem;">หน้าจัดการสินค้า</a>
                @else
                    <a href="{{ route('login') }}" class="btn-premium btn-premium-outline" style="padding: 0.75rem 1.5rem; font-size: 1rem; margin-right: 0.5rem;">ล็อกอิน</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-premium btn-premium-primary" style="padding: 0.75rem 1.5rem; font-size: 1rem;">เริ่มใช้งาน</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <main>
        <section class="hero-section">
            <span class="hero-badge">Smart Inventory Solution</span>
            <h1 class="hero-title">จัดการสินค้าคงคลัง<br>ให้เป็นเรื่องง่ายและชัดเจน</h1>
            <p class="hero-subtitle">ระบบบริหารจัดการสต๊อกสินค้าของชำยุคใหม่ ที่เน้นความเรียบหรู ใช้งานง่าย และข้อมูลที่แม่นยำ เพื่อความสำเร็จของธุรกิจคุณ</p>
            <div class="cta-group">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-premium btn-premium-primary">ไปยังแผงควบคุมหลัก</a>
                @else
                    <a href="{{ route('register') }}" class="btn-premium btn-premium-primary">เปิดบัญชีใช้งานฟรี</a>
                    <a href="{{ route('login') }}" class="btn-premium btn-premium-outline">เข้าสู่ระบบเดิม</a>
                @endauth
            </div>
        </section>

        <section class="features-section">
            <div class="section-grid">
                <div class="feature-item">
                    <div class="feature-icon-box">�</div>
                    <h3 class="feature-title">ติดตามสต๊อกแม่นยำ</h3>
                    <p class="feature-desc">บันทึกทุกการเคลื่อนไหวของสินค้า แยกหมวดหมู่ชัดเจน ค้นหาที่รวดเร็วทันใจ</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon-box">⚡</div>
                    <h3 class="feature-title">ทำงานรวดเร็ว</h3>
                    <p class="feature-desc">ออกแบบมาให้ประหยัดเวลาการทำงาน ลดความซับซ้อน แต่ได้ประสิทธิภาพสูงสุด</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon-box">�</div>
                    <h3 class="feature-title">แจ้งเตือนสินค้าต่ำ</h3>
                    <p class="feature-desc">ระบบแจ้งเตือนอัจฉริยะเมื่อสินค้าถึงจุดต้องเติม ไม่พลาดโอกาสการขาย</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer-minimal">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved. Precise. Simple. Elegant.</p>
    </footer>
</body>

</html>