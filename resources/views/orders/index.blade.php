<x-app-layout>

<div class="max-w-6xl mx-auto py-8">

    <h2 class="text-3xl font-bold mb-6">
        Riwayat Pembelian
    </h2>

    @foreach($orders as $order)

        <div class="card bg-base-100 shadow mb-5">

            <div class="card-body">

                <h3 class="font-bold text-xl">
                    {{ $order->event->judul }}
                </h3>

                <p>
                    Tanggal :
                    {{ $order->order_date->format('d M Y H:i') }}
                </p>

                <p>
                    Total :
                    Rp {{ number_format($order->total_harga,0,',','.') }}
                </p>

                <hr class="my-3">

                @foreach($order->detailOrders as $detail)

                    <div class="flex justify-between">

                        <span>
                            Tiket {{ ucfirst($detail->tiket->tipe) }}
                        </span>

                        <span>
                            {{ $detail->jumlah }} x
                            Rp {{ number_format($detail->tiket->harga,0,',','.') }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>

    @endforeach

</div>

</x-app-layout>