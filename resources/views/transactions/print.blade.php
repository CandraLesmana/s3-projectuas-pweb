<x-layout title="Bukti Transaksi #{{ $transaction->id }}">
    <div class="mx-auto max-w-md rounded-lg bg-white p-6 shadow print:shadow-none">
        <div class="text-center">
            <h1 class="text-xl font-bold">{{ config('app.name') }}</h1>
            <p class="text-sm text-slate-500">Bukti Transaksi</p>
        </div>

        <dl class="mt-4 grid grid-cols-2 gap-1 border-y border-dashed py-3 text-sm">
            <dt>No. Transaksi</dt><dd class="text-right">#{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</dd>
            <dt>Tanggal</dt><dd class="text-right">{{ $transaction->created_at->format('d/m/Y H:i') }}</dd>
            <dt>Pembeli</dt><dd class="text-right">{{ $transaction->customer_name }}</dd>
        </dl>

        <table class="mt-3 w-full text-sm">
            <thead>
                <tr class="text-left">
                    <th class="py-1">Produk</th>
                    <th class="py-1 text-center">Qty</th>
                    <th class="py-1 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->items as $item)
                    <tr>
                        <td class="py-1">
                            {{ $item['name'] }}
                            <div class="text-xs text-slate-500">@ Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                        </td>
                        <td class="py-1 text-center">{{ $item['quantity'] }}</td>
                        <td class="py-1 text-right">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3 flex justify-between border-t border-dashed pt-3 text-lg font-bold">
            <span>Total</span>
            <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
        </div>

        <p class="mt-6 text-center text-sm text-slate-500">Terima kasih atas pembelian Anda!</p>

        <div class="mt-6 flex gap-2 print:hidden">
            <button onclick="window.print()" class="flex-1 rounded bg-indigo-700 py-2 font-semibold text-white hover:bg-indigo-800">Cetak</button>
            <a href="{{ route('home') }}" class="flex-1 rounded bg-slate-200 py-2 text-center font-semibold hover:bg-slate-300">Kembali</a>
        </div>
    </div>
</x-layout>
