@php($statusLabels = \App\Models\Order::STATUSES)
<span class="status-badge status-{{ $status }}">{{ $statusLabels[$status] ?? ucfirst($status) }}</span>
