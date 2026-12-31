<?php
use Illuminate\Support\Facades\Route;

blade('orders', <<<'BLADE'
<style>
  li { padding: 8px 12px; margin: 6px 0; border-radius: 8px; background: #f6f8fa; }
  .paid { background: #dafbe1; }
  .last { border-bottom: 3px solid #1f6feb; }
</style>

<h2>Orders: {{ count($orders) }}</h2>
<ul>
  @forelse ($orders as $order)
    <li @class(['paid' => $order['paid'], 'last' => $loop->last])>
      {{ $loop->iteration }}. {{ $order['client'] }}: {{ $order['sum'] }} UAH
      @if ($order['paid']) ✅ @else ⏳ @endif
    </li>
  @empty
    <li>No orders yet</li>
  @endforelse
</ul>
BLADE);

Route::get('/orders', fn () => view('orders', ['orders' => [
    ['client' => 'Olena', 'sum' => 240, 'paid' => true],
    ['client' => '<script>alert(1)</script>', 'sum' => 95, 'paid' => false],
    ['client' => 'Max', 'sum' => 410, 'paid' => true],
]]));

echo visit('/orders', quiet: true)->getContent();
