@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <!-- Daftar Donasi -->
    <h3 class="mb-4 text-center">Makanan Tersedia</h3>
    <div class="row">
        @foreach ($donations as $donation)
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100 d-flex flex-column">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">{{ $donation->food_name }}</h6>
                    </div>
                    <div class="card-body flex-fill d-flex flex-column justify-content-between">
                        <div>
                            <p><strong>Donatur:</strong> {{ $donation->donor_name }}</p>
                            <p><strong>Jumlah:</strong> {{ $donation->quantity }}</p>
                            <p><strong>Jenis:</strong> {{ $donation->category->name ?? 'N/A' }}</p>
                            <p><strong>Lokasi:</strong> {{ $donation->location }}</p>
                        </div>
                        <div>
                            <p class="mb-0"><strong>Waktu Kedaluwarsa:</strong></p>
                            <p class="mb-0">
                                <span class="expiration-time text-danger font-weight-bold" data-expiration="{{ \Carbon\Carbon::parse($donation->expiration)->timestamp }}"></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection

@section('scripts')
<!-- Chart Data -->
<script>
    const chartLabels = {!! json_encode($dataDonasi->pluck('status')) !!};
    const chartValues = {!! json_encode($dataDonasi->pluck('total')) !!};
</script>

<!-- Chart.js Rendering -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById("myBarChart").getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: "Jumlah Donasi",
                    backgroundColor: "#4e73df",
                    borderColor: "#4e73df",
                    data: chartValues,
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: { display: false },
                        title: { display: true, text: 'Status Donasi' }
                    },
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Jumlah' }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>

<!-- Countdown Script -->
<script>
    function updateCountdown() {
        const elements = document.querySelectorAll('.expiration-time');

        elements.forEach(el => {
            const exp = parseInt(el.getAttribute('data-expiration')) * 1000;
            const now = new Date().getTime();
            const distance = exp - now;

            if (distance <= 0) {
                el.innerHTML = 'Sudah kedaluwarsa';
                return;
            }

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            el.innerHTML = `${hours} jam ${minutes} menit ${seconds} detik`;
        });
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
</script>
@endsection
