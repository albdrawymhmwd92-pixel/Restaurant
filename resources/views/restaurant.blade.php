<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دار سُفرة | تجربة طعام عربية عصرية</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=DM+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="matami-site">
    <header class="matami-header">
        <a class="matami-brand" href="{{ route('restaurant.home') }}" aria-label="دار سُفرة">
            <span class="brand-symbol">د</span>
            <span>دار سُفرة</span>
        </a>
        <nav class="matami-nav" id="main-nav">
            <a href="#menu">القائمة</a>
            <a href="#story">قصتنا</a>
            <a href="#reserve">الحجز</a>
            <a href="#visit">تواصل معنا</a>
        </nav>
        <div class="header-actions">
            <button class="lang-switch" id="language-toggle" type="button"><span>AR</span><b></b><span>EN</span></button>
            <button class="header-cart cart-trigger" type="button">
                <span>السلة</span>
                <b id="cart-count">0</b>
            </button>
            <a class="header-admin" href="{{ route('dashboard') }}">لوحة التحكم</a>
        </div>
        <button class="mobile-toggle" id="mobile-toggle" type="button" aria-label="فتح القائمة">☰</button>
    </header>

    @if(session('reservation'))
        <div class="site-toast" role="status">{{ session('reservation') }}<button type="button" onclick="this.parentElement.remove()">×</button></div>
    @endif
    @if(session('checkout'))
        <div class="site-toast" role="status">{{ session('checkout') }}<button type="button" onclick="this.parentElement.remove()">×</button></div>
    @endif

    <main>
        <section class="matami-hero">
            <div class="hero-content">
                <div class="hero-kicker"><span></span><b>مفتوح الآن</b><small>حتى الساعة ١١ مساءً</small></div>
                <h1>نكهات <em>تروي حكايتك.</em></h1>
                <p>اكتشف أطباقنا الشرقية بروح معاصرة، في مساحة مصممة للجلسات الهادئة واللقاءات التي تستحق التذكر.</p>
                <div class="hero-buttons">
                    <a class="primary-cta" href="#menu">اطلب الآن <span>←</span></a>
                    <a class="secondary-cta" href="#reserve">احجز طاولتك <span>↙</span></a>
                </div>
                <div class="hero-social-proof">
                    <div class="guest-avatars"><i>ن</i><i>م</i><i>س</i></div>
                    <div><strong>أكثر من ٢,٥٠٠ ضيف سعيد</strong><span>التقييم ٤.٩ من ٥</span></div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-image"></div>
                <div class="floating-card">
                    <small>سلطات طازجة</small>
                    <strong>سلطة خضراء</strong>
                    <span>من قائمة اليوم</span>
                </div>
                <div class="hero-badge"><strong>٢٠١٨</strong><span>منذ</span></div>
            </div>
        </section>

        <section class="story-strip" id="story">
            <div class="story-label"><span>١</span><b>قصتنا</b></div>
            <h2>نؤمن بأن أجمل النكهات تبدأ من لحظة <em>الضيافة.</em></h2>
            <p>نختار مكوناتنا بعناية، ونمزج الوصفات العربية الأصيلة مع تقنيات الطهي المعاصرة ليصل الطبق إليك متوازنًا ومبهجًا.</p>
        </section>

        <section class="menu-section" id="menu">
            <div class="menu-heading">
                <div>
                    <p class="section-label">القائمة الموسمية</p>
                    <h2>اختر ما تشتهيه <em>اليوم</em></h2>
                </div>
                <button class="secondary-cta cart-trigger" type="button">عرض السلة <span>←</span></button>
            </div>
            <div class="category-pills">
                <button class="active" type="button" data-category="all">الكل</button>
                @foreach($categories as $category)
                    <button type="button" data-category="{{ $category }}">{{ $category }}</button>
                @endforeach
            </div>
            <div class="modern-menu-grid">
                @foreach($menuItems as $item)
                    <article class="modern-dish" data-menu-category="{{ $item->category }}">
                        <div class="dish-photo {{ $item->image }}">
                            <span class="dish-tag">{{ $item->category }}</span>
                            <button class="quick-add add-to-cart" type="button" data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->price }}" aria-label="إضافة {{ $item->name }}">+</button>
                        </div>
                        <div class="dish-details">
                            <h3>{{ $item->name }}</h3>
                            <p>مكونات منتقاة بعناية وتحضير يليق بمائدتك.</p>
                            <div><strong>{{ number_format((float) $item->price, 0) }} ج.م</strong><button class="add-text add-to-cart" type="button" data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->price }}">أضف للطلب</button></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="reserve-section" id="reserve">
            <div class="reserve-visual">
                <div class="reserve-image"></div>
                <div class="reserve-stamp"><strong>مائدة</strong><span>موسمية</span></div>
            </div>
            <div class="reserve-content">
                <p class="section-label">احجز موعدك</p>
                <h2>اجعل من مساءك <em>قصة جميلة</em></h2>
                <p>اختر اليوم والوقت وعدد الضيوف، وسنجهز لك أفضل زاوية في المطعم.</p>
                <form class="modern-reserve-form" method="POST" action="{{ route('reservations.store') }}">
                    @csrf
                    <div class="form-grid">
                        <label>الاسم
                            <input name="name" value="{{ old('name') }}" placeholder="اسمك الكامل" required>
                        </label>
                        <label>البريد الإلكتروني
                            <input name="email" type="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                        </label>
                        <label>التاريخ
                            <input name="date" type="date" value="{{ old('date') }}" required>
                        </label>
                        <label>الوقت
                            <input name="time" type="time" value="{{ old('time', '19:00') }}" required>
                        </label>
                        <label>عدد الضيوف
                            <select name="guests">
                                @for($guestCount = 1; $guestCount <= 12; $guestCount++)
                                    <option value="{{ $guestCount }}">{{ $guestCount }} {{ $guestCount === 1 ? 'ضيف' : 'ضيوف' }}</option>
                                @endfor
                            </select>
                        </label>
                    </div>
                    <button class="primary-cta" type="submit">طلب الحجز <span>←</span></button>
                </form>
            </div>
        </section>

        <section class="visit-section" id="visit">
            <div class="visit-heading"><p class="section-label">نرحب بكم</p><h2>تجدوننا في قلب <em>المدينة</em></h2></div>
            <div class="visit-grid">
                <article><span>01</span><b>العنوان</b><p>١٨ شارع النيل<br>وسط القاهرة</p></article>
                <article><span>02</span><b>مواعيد العمل</b><p>يومياً<br>١١:٣٠ ص — ١١:٠٠ م</p></article>
                <article><span>03</span><b>تواصل مباشر</b><p><a href="tel:+2025550182">٠٢ ٥٥٥٠ ١٨٢</a><br><a href="mailto:hello@matami.test">hello@matami.test</a></p></article>
            </div>
        </section>
    </main>

    <footer class="matami-footer">
        <a class="matami-brand" href="#"><span class="brand-symbol">د</span><span>دار سُفرة</span></a>
        <p>طعام جميل، وأناس جميلون، ولحظات تدوم.</p>
        <div><a href="{{ route('restaurant.home') }}">الرئيسية</a><a href="#menu">القائمة</a><a href="{{ route('dashboard') }}">الفريق</a></div>
    </footer>

    <aside class="cart-panel" id="cart-drawer" aria-hidden="true">
        <div class="cart-head"><div><p>طلبك</p><h2>سلّة دار سُفرة</h2></div><button id="cart-close" type="button">×</button></div>
        <div class="cart-items" id="cart-items"><p class="cart-empty">السلة فارغة، أضف طبقًا من القائمة.</p></div>
        <div class="cart-total"><span>الإجمالي</span><strong id="cart-total">٠٫٠٠ ج.م</strong></div>
        <form class="checkout-form" method="POST" action="{{ route('checkout.store') }}">
            @csrf
            <div id="checkout-items"></div>
            <label>الاسم <input name="name" required placeholder="اسمك"></label>
            <label>البريد الإلكتروني <input name="email" type="email" required placeholder="name@example.com"></label>
            <div class="fulfillment-options">
                <label><input type="radio" name="fulfillment_type" value="dine_in" checked> تناول في المطعم</label>
                <label><input type="radio" name="fulfillment_type" value="delivery"> توصيل</label>
            </div>
            <div id="dine-in-fields">
                <label>رقم الطاولة
                    <select id="checkout-table" name="restaurant_table_id" required>
                        <option value="">اختر طاولتك</option>
                        @foreach($tables as $table)
                            <option value="{{ $table->id }}">{{ $table->name }} — {{ $table->seats }} مقاعد</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <div id="delivery-fields" hidden><label>عنوان التوصيل <input id="delivery-address" name="delivery_address" placeholder="الشارع، المنطقة، المدينة"></label></div>
            <label>طريقة الدفع
                <select name="payment_method"><option value="pay_at_table">الدفع عند الطاولة</option><option value="card">الدفع بالبطاقة</option></select>
            </label>
            <button class="primary-cta checkout-submit" type="submit">إتمام الطلب <span>←</span></button>
        </form>
    </aside>

    <script>
        const cart = {};
        const drawer = document.getElementById('cart-drawer');
        const itemsBox = document.getElementById('cart-items');
        const countBox = document.getElementById('cart-count');
        const totalBox = document.getElementById('cart-total');
        const checkoutItems = document.getElementById('checkout-items');

        function openCart() { drawer.classList.add('open'); drawer.setAttribute('aria-hidden', 'false'); }
        function closeCart() { drawer.classList.remove('open'); drawer.setAttribute('aria-hidden', 'true'); }

        document.querySelectorAll('.cart-trigger').forEach(button => button.addEventListener('click', openCart));
        document.getElementById('cart-close').addEventListener('click', closeCart);
        document.getElementById('mobile-toggle').addEventListener('click', () => document.getElementById('main-nav').classList.toggle('open'));

        document.querySelectorAll('.add-to-cart').forEach(button => button.addEventListener('click', () => {
            const id = button.dataset.id;
            cart[id] = cart[id] || { id, name: button.dataset.name, price: Number(button.dataset.price), quantity: 0 };
            cart[id].quantity++;
            renderCart();
            openCart();
        }));

        function renderCart() {
            const items = Object.values(cart);
            const count = items.reduce((sum, item) => sum + item.quantity, 0);
            const total = items.reduce((sum, item) => sum + item.quantity * item.price, 0);
            countBox.textContent = count;
            totalBox.textContent = total.toLocaleString('ar-EG', { minimumFractionDigits: 2 }) + ' ج.م';
            checkoutItems.innerHTML = items.map(item => `<input type="hidden" name="items[${item.id}]" value="${item.quantity}">`).join('');
            itemsBox.innerHTML = items.length ? items.map(item => `
                <div class="cart-line"><div><b>${item.name}</b><small>${item.price.toFixed(2)} ج.م</small></div>
                <div class="cart-quantity"><button type="button" data-minus="${item.id}">−</button><span>${item.quantity}</span><button type="button" data-plus="${item.id}">+</button></div></div>`).join('') : '<p class="cart-empty">السلة فارغة، أضف طبقًا من القائمة.</p>';
            document.querySelectorAll('[data-minus]').forEach(button => button.addEventListener('click', () => { cart[button.dataset.minus].quantity--; if (cart[button.dataset.minus].quantity <= 0) delete cart[button.dataset.minus]; renderCart(); }));
            document.querySelectorAll('[data-plus]').forEach(button => button.addEventListener('click', () => { cart[button.dataset.plus].quantity++; renderCart(); }));
        }

        document.querySelectorAll('[name="fulfillment_type"]').forEach(radio => radio.addEventListener('change', () => {
            const delivery = radio.value === 'delivery' && radio.checked;
            document.getElementById('delivery-fields').hidden = !delivery;
            document.getElementById('dine-in-fields').hidden = delivery;
            document.getElementById('checkout-table').required = !delivery;
            document.getElementById('delivery-address').required = delivery;
        }));

        document.querySelectorAll('[data-category]').forEach(button => button.addEventListener('click', () => {
            document.querySelectorAll('[data-category]').forEach(item => item.classList.remove('active'));
            button.classList.add('active');
            document.querySelectorAll('[data-menu-category]').forEach(item => {
                item.hidden = button.dataset.category !== 'all' && item.dataset.menuCategory !== button.dataset.category;
            });
        }));

        document.getElementById('language-toggle').addEventListener('click', () => {
            const html = document.documentElement;
            const english = html.lang === 'ar';
            html.lang = english ? 'en' : 'ar';
            html.dir = english ? 'ltr' : 'rtl';
            document.getElementById('language-toggle').classList.toggle('english', english);
        });
    </script>
</body>
</html>
