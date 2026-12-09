@foreach ($lowBalances as $alert)
    @php $depleted = ($alert['state'] ?? 'menipis') === 'habis'; @endphp
    <div role="alert" class="rounded-2xl border px-4 py-3 text-sm {{ $depleted ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
        <p class="font-semibold">Saldo {{ $alert['label'] }} {{ $depleted ? 'habis' : 'menipis' }}.</p>
        <p class="mt-0.5">
            @if ($depleted)
                Saldo saat ini Rp 0. Segera ajukan deposit.
            @else
                Saldo saat ini Rp {{ number_format($alert['balance'], 0, ',', '.') }}, sudah berada pada atau di bawah ambang Rp {{ number_format($alert['threshold'], 0, ',', '.') }}. Segera ajukan deposit.
            @endif
        </p>
    </div>
@endforeach
