<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب جديد | دار سُفرة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="order-create-page">
        <a class="back-link" href="{{ route('dashboard') }}">â† Back to operations</a>
        <div class="create-heading"><div><p class="eyebrow">Workspace / Orders / New</p><h1>Start a new order</h1><p class="heading-copy">Capture the essentials and send it straight to the kitchen.</p></div><span class="live-pill"><span></span> Live service</span></div>
        <form method="POST" action="{{ route('orders.store') }}" class="create-layout">@csrf
            <section class="surface create-form"><div class="surface-heading"><div><h2>Order details</h2><p>Who are we taking care of?</p></div><span class="step-number">01</span></div><label for="guest">Guest name</label><input id="guest" name="guest" value="{{ old('guest') }}" placeholder="e.g. Maya Thompson" required>@error('guest')<span class="field-error">{{ $message }}</span>@enderror<label for="restaurant_table_id">Table</label><select id="restaurant_table_id" name="restaurant_table_id"><option value="">Bar service / takeaway</option>@foreach($tables as $table)<option value="{{ $table->id }}" @selected(old('restaurant_table_id') == $table->id)>{{ $table->name }} Â· {{ $table->seats }} seats Â· {{ ucfirst($table->status) }}</option>@endforeach</select>@error('restaurant_table_id')<span class="field-error">{{ $message }}</span>@enderror
                <div class="order-items-heading"><h2>Items</h2><span>Choose quantities</span></div>
                <div class="order-item-list">@foreach($menuItems as $item)<div class="order-item-input"><span class="menu-swatch {{ $item->image }}"></span><span><b>{{ $item->name }}</b><small>${{ number_format((float) $item->price, 2) }}</small></span><input class="quantity-input" type="number" name="items[{{ $item->id }}]" min="0" max="50" value="{{ old('items.'.$item->id, 0) }}" data-price="{{ $item->price }}" aria-label="Quantity of {{ $item->name }}"></div>@endforeach</div>
                @error('items')<span class="field-error">{{ $message }}</span>@enderror @error('items.*')<span class="field-error">{{ $message }}</span>@enderror
                <div class="order-summary"><span>Calculated total</span><strong id="order-total">$0.00</strong></div><div class="create-actions"><a class="outline-button" href="{{ route('dashboard') }}">Cancel</a><button class="primary-button" type="submit">Send to kitchen <span>â†’</span></button></div></section>
            <aside class="surface create-menu"><div class="surface-heading"><div><h2>Service note</h2><p>Orders go directly to the kitchen queue.</p></div><span class="step-number">02</span></div><div class="kitchen-note"><span>âœ³</span><p>Prices are read from the active menu. The server calculates the total again before saving, so the order cannot be altered by changing the browser form.</p></div><div class="order-tip"><b>Good to know</b><p>Select a table to automatically mark it occupied when the order is sent.</p></div></aside>
        </form>
    </main>
    <script>const inputs = document.querySelectorAll('.quantity-input'); const total = document.getElementById('order-total'); const updateTotal = () => { total.textContent = '$' + [...inputs].reduce((sum, input) => sum + Number(input.value || 0) * Number(input.dataset.price), 0).toFixed(2); }; inputs.forEach((input) => input.addEventListener('input', updateTotal)); updateTotal();</script>
</body>
</html>
