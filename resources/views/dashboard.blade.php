<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دار سُفرة | لوحة التشغيل</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="matami-admin">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="{{ route('restaurant.home') }}"><span>د</span><strong>دار سُفرة</strong></a>
        <div class="branch-card"><i></i><div><strong>فرع وسط المدينة</strong><small>مفتوح حتى ١١ م</small></div></div>
        <nav class="admin-nav">
            <button class="active" data-view="overview"><span>▦</span> نظرة عامة</button>
            <button data-view="orders"><span>≡</span> الطلبات <b>{{ count($orders) }}</b></button>
            <button data-view="floor"><span>⌗</span> الطاولات</button>
            <button data-view="menu"><span>◫</span> القائمة</button>
            <button data-view="team"><span>◎</span> الفريق</button>
            <button data-view="reports"><span>▥</span> التقارير</button>
        </nav>
        <div class="admin-profile"><span>م ش</span><div><strong>محمود شاهات</strong><small>مدير التشغيل</small></div></div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <button class="admin-mobile-menu" id="admin-menu-toggle" type="button">☰</button>
            <div><small>اليوم</small><strong>{{ now()->locale('ar')->translatedFormat('l، d F') }}</strong></div>
            <div class="admin-top-actions">
                <label class="admin-search"><span>⌕</span><input id="dashboard-search" type="search" placeholder="ابحث عن طلب أو عميل" aria-label="البحث في لوحة التحكم"></label>
                <a href="{{ route('restaurant.home') }}" target="_blank" rel="noreferrer">عرض الموقع ↗</a>
                <button type="button" class="admin-notification" aria-label="الإشعارات">♧<i></i></button>
            </div>
        </header>

        @if(session('message'))
            <div class="toast" role="status">✓ {{ session('message') }}<button onclick="this.parentElement.remove()">×</button></div>
        @endif

        <div class="admin-content">
            <section class="admin-panel active" data-panel="overview">
                <div class="admin-heading"><div><p>مركز التشغيل</p><h1>مساء الخير، محمود</h1><span>كل ما تحتاجه لمتابعة اليوم من مكان واحد.</span></div><a href="{{ route('orders.create') }}">＋ طلب جديد</a></div>
                <div class="kpi-grid">
                    <article class="kpi main-kpi"><div><span>إيراد اليوم</span><i>•••</i></div><strong>٤٬٢٨٦<small>.٥٠ ج.م</small></strong><p>↗ ١٢٫٤٪ عن يوم أمس</p><div class="mini-line"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                    <article class="kpi"><div><span>الطلبات</span><b>≡</b></div><strong>٨٤</strong><p class="positive">↗ ٨٫٢٪ عن الأمس</p><div class="kpi-bars"><i style="height:35%"></i><i style="height:58%"></i><i style="height:48%"></i><i style="height:82%"></i><i style="height:64%"></i><i style="height:96%"></i></div></article>
                    <article class="kpi"><div><span>متوسط الطلب</span><b>↗</b></div><strong>٥١<small>.٠٣ ج.م</small></strong><p class="positive">↗ ٣٫١٪ عن الأمس</p></article>
                    <article class="kpi"><div><span>دوران الطاولات</span><b>◷</b></div><strong>١<small>.٨ مرة</small></strong><p>٥ طاولات مشغولة حاليًا</p></article>
                </div>

                <div class="admin-grid">
                    <section class="admin-card live-orders">
                        <div class="card-heading"><div><h2>الطلبات المباشرة</h2><p>تابع حالة المطبخ والطاولات</p></div><button data-view="orders">عرض الكل ←</button></div>
                        <div class="admin-order-list">
                            @foreach($orders as $order)
                                <div class="admin-order-row">
                                    <span class="order-accent {{ $order['accent'] }}"></span>
                                    <div><strong>{{ $order['id'] }}</strong><small>{{ $order['table'] }} · {{ $order['guest'] }}</small></div>
                                    <span>{{ $order['items'] }}</span><b>{{ $order['total'] }}</b>
                                    <span class="order-status {{ $order['status'] }}">{{ $order['status'] === 'preparing' ? 'قيد التحضير' : ($order['status'] === 'ready' ? 'جاهز' : 'تم التقديم') }}</span>
                                    @if($order['status'] !== 'served')
                                        <form method="POST" action="{{ route('orders.status', $order['id']) }}">@csrf<input type="hidden" name="status" value="{{ $order['status'] === 'preparing' ? 'ready' : 'served' }}"><button type="submit">←</button></form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                    <section class="admin-card sales-card">
                        <div class="card-heading"><div><h2>مبيعات اليوم</h2><p>من الساعة ٨ صباحًا إلى ٨ مساءً</p></div><b>اليوم⌄</b></div>
                        <div class="sales-chart">
                            <div class="chart-scale"><span>٥٠٠٠</span><span>٤٠٠٠</span><span>٣٠٠٠</span><span>٢٠٠٠</span><span>١٠٠٠</span></div>
                            <svg viewBox="0 0 420 170" preserveAspectRatio="none"><defs><linearGradient id="salesFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#df7355" stop-opacity=".32"/><stop offset="1" stop-color="#df7355" stop-opacity="0"/></linearGradient></defs><path d="M0,150 C50,130 70,100 110,112 S150,60 190,82 S230,55 270,68 S320,35 360,48 S390,20 420,15 L420,170 L0,170Z" fill="url(#salesFill)"/><path d="M0,150 C50,130 70,100 110,112 S150,60 190,82 S230,55 270,68 S320,35 360,48 S390,20 420,15" fill="none" stroke="#df7355" stroke-width="4"/></svg>
                        </div>
                    </section>
                </div>

                <div class="admin-grid lower-admin-grid">
                    <section class="admin-card floor-card">
                        <div class="card-heading"><div><h2>خريطة الطاولات</h2><p>حالة الصالة الآن</p></div><button data-view="floor">إدارة الطاولات ←</button></div>
                        <div class="admin-tables">
                            @foreach($tables as $table)
                                <div class="admin-table {{ $table['status'] }}"><strong>{{ str_replace('Table ', 'ط', $table['name']) }}</strong><span>{{ $table['seats'] }} مقاعد</span></div>
                            @endforeach
                        </div>
                    </section>
                    <section class="admin-card team-card">
                        <div class="card-heading"><div><h2>الفريق على الخدمة</h2><p>{{ count($staff) }} أعضاء متاحون الآن</p></div><button data-view="team">الفريق ←</button></div>
                        @foreach($staff as $member)
                            <div class="admin-team-row"><span class="team-avatar {{ $member['color'] }}">{{ $member['initials'] }}</span><div><strong>{{ $member['name'] }}</strong><small>{{ $member['role'] }}</small></div><b>{{ $member['status'] === 'Break' ? 'استراحة' : 'في الخدمة' }}</b></div>
                        @endforeach
                    </section>
                </div>
            </section>

            <section class="admin-panel" data-panel="orders">
                <div class="admin-heading"><div><p>المطبخ والخدمة</p><h1>قائمة الطلبات</h1><span>قائمة موحدة لكل الطلبات المفتوحة.</span></div><a href="{{ route('orders.create') }}">＋ طلب جديد</a></div>
                <section class="admin-card full-admin-card">
                    <div class="orders-toolbar">
                        <div class="orders-filters" role="group" aria-label="تصفية الطلبات">
                            <button class="selected" type="button" data-order-filter="all">الكل</button>
                            <button type="button" data-order-filter="preparing">قيد التحضير</button>
                            <button type="button" data-order-filter="ready">جاهز</button>
                            <button type="button" data-order-filter="served">تم التقديم</button>
                        </div>
                        <span>{{ count($orders) }} طلبات اليوم</span>
                    </div>
                    @foreach($orders as $order)
                        <div class="admin-order-wide" data-order-status="{{ $order['status'] }}">
                            <div><strong>{{ $order['id'] }}</strong><small>{{ $order['table'] }} · {{ $order['guest'] }}</small></div>
                            <span>{{ $order['items'] }}</span><span class="order-status {{ $order['status'] }}">{{ $order['status'] === 'preparing' ? 'قيد التحضير' : ($order['status'] === 'ready' ? 'جاهز' : 'تم التقديم') }}</span><b>{{ $order['total'] }}</b>
                            @if($order['status'] !== 'served')
                                <form method="POST" action="{{ route('orders.status', $order['id']) }}">@csrf<input type="hidden" name="status" value="{{ $order['status'] === 'preparing' ? 'ready' : 'served' }}"><button>تحديث الحالة</button></form>
                            @endif
                        </div>
                    @endforeach
                </section>
            </section>

            <section class="admin-panel" data-panel="floor">
                <div class="admin-heading"><div><p>الصالة</p><h1>خريطة الطاولات</h1><span>اضغط على الطاولة لتغيير حالتها.</span></div></div>
                <section class="admin-card full-admin-card floor-full">
                    @foreach($tables as $table)
                        <form method="POST" action="{{ route('tables.status', str_replace(' ', '-', strtolower($table['name']))) }}">@csrf<input type="hidden" name="status" value="{{ $table['status'] === 'available' ? 'occupied' : 'available' }}"><button class="floor-table {{ $table['status'] }}" type="submit"><strong>{{ str_replace('Table ', 'ط', $table['name']) }}</strong><span>{{ $table['seats'] }} مقاعد</span><small>{{ $table['status'] === 'available' ? 'متاحة' : ($table['status'] === 'occupied' ? 'مشغولة' : 'محجوزة') }}</small></button></form>
                    @endforeach
                </section>
            </section>

            <section class="admin-panel" data-panel="menu">
                <div class="admin-heading"><div><p>المطبخ والقائمة</p><h1>أداء الأصناف</h1><span>الأصناف الأعلى طلبًا في الفترة الحالية.</span></div></div>
                <div class="admin-menu-grid">
                    @foreach($menu as $item)
                        <article class="admin-menu-card"><div class="admin-dish-image {{ $item['image'] }}"></div><div><small>{{ $item['category'] }}</small><h2>{{ $item['name'] }}</h2><p><b>{{ $item['price'] }}</b><span>{{ $item['orders'] }} اليوم</span></p></div></article>
                    @endforeach
                </div>
            </section>

            <section class="admin-panel" data-panel="team">
                <div class="admin-heading"><div><p>الموظفون</p><h1>فريق اليوم</h1><span>متابعة المناوبات والحالة الحالية.</span></div></div>
                <section class="admin-card full-admin-card team-full">
                    @foreach($staff as $member)
                        <div class="admin-team-row"><span class="team-avatar {{ $member['color'] }}">{{ $member['initials'] }}</span><div><strong>{{ $member['name'] }}</strong><small>{{ $member['role'] }}</small></div><b>{{ $member['status'] === 'Break' ? 'استراحة' : 'في الخدمة' }}</b><span>٥ م — ١١ م</span></div>
                    @endforeach
                </section>
            </section>

            <section class="admin-panel" data-panel="reports">
                <div class="admin-heading"><div><p>التحليلات</p><h1>التقارير الأسبوعية</h1><span>قراءة واضحة لأداء المطعم وتحسين الخدمة.</span></div></div>
                <div class="report-admin-grid">
                    <article class="report-feature"><small>أداء الإيراد</small><h2>ارتفع الإيراد بنسبة ١٢٫٤٪</h2><p>خدمة الغداء كانت الأكثر نشاطًا، بقيادة السلمون المشوي والعصائر الموسمية.</p></article>
                    <article class="admin-card"><small>الأكثر طلبًا</small><h2>بيتزا مارغريتا</h2><b>١٦ طلبًا</b></article>
                    <article class="admin-card"><small>ساعات الذروة</small><h2>١٢ ظ — ١:٣٠ ظ</h2><b>٣٨٪ من الإيرادات</b></article>
                </div>
            </section>
        </div>
    </main>

    <script>
        document.querySelectorAll('[data-view]').forEach(control => control.addEventListener('click', () => {
            const view = control.dataset.view;
            document.querySelectorAll('.admin-nav button').forEach(item => item.classList.toggle('active', item.dataset.view === view));
            document.querySelectorAll('[data-panel]').forEach(panel => panel.classList.toggle('active', panel.dataset.panel === view));
            document.querySelector('.admin-sidebar').classList.remove('open');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }));
        document.getElementById('admin-menu-toggle').addEventListener('click', () => document.querySelector('.admin-sidebar').classList.toggle('open'));
        document.querySelectorAll('[data-order-filter]').forEach(button => button.addEventListener('click', () => {
            document.querySelectorAll('[data-order-filter]').forEach(filter => filter.classList.toggle('selected', filter === button));
            document.querySelectorAll('.admin-order-wide').forEach(order => {
                order.hidden = button.dataset.orderFilter !== 'all' && order.dataset.orderStatus !== button.dataset.orderFilter;
            });
        }));
        document.getElementById('dashboard-search').addEventListener('input', event => {
            const query = event.target.value.trim().toLocaleLowerCase('ar');
            document.querySelectorAll('.admin-order-row, .admin-order-wide, .admin-team-row, .admin-menu-card').forEach(item => {
                item.hidden = query !== '' && !item.textContent.toLocaleLowerCase('ar').includes(query);
            });
        });
    </script>
</body>
</html>
