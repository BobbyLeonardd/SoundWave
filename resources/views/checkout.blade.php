@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">

        {{-- Kolom Kiri: Form Detail Pengiriman --}}
        <div class="col-md-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">Detail Pengiriman</h4>
                @if(isset($isDirectCheckout) && $isDirectCheckout)
                    <a href="{{ route('cancel.buy.now') }}" class="btn btn-sm btn-outline-danger rounded-pill">
                        <i class="fa fa-times me-1"></i> Batal Beli Langsung
                    </a>
                @endif
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                        @csrf

                        {{-- Nama Penerima (readonly) --}}
                        <div class="mb-3">
                            <label class="form-label text-muted">Nama Penerima</label>
                            <input type="text" class="form-control bg-light" value="{{ Auth::user()->name }}" readonly>
                        </div>

                        {{-- Kota Tujuan (Search Autocomplete) --}}
                        <div class="mb-3 position-relative">
                            <label class="form-label fw-bold">Kota / Kecamatan Tujuan</label>
                            <input type="text" id="city-search" class="form-control"
                                placeholder="Ketik nama kota, kecamatan, atau kelurahan..." autocomplete="off">
                            <div id="city-dropdown" class="list-group position-absolute w-100 shadow-sm d-none"
                                style="z-index:1050; max-height:220px; overflow-y:auto;"></div>
                            <input type="hidden" name="destination_city_id" id="destination_city_id">
                            <small id="city-selected-label" class="text-success fw-semibold mt-1 d-none"></small>
                        </div>

                        {{-- Alamat Lengkap --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Detail Alamat (Jalan, RT/RW, Patokan)</label>
                            <textarea name="address" class="form-control" rows="3"
                                placeholder="Contoh: Jl. Sudirman No. 12, RT 01/02, sebelah minimarket..." required></textarea>
                        </div>

                        {{-- Pilih Kurir --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Kurir</label>
                            <div class="row g-2">
                                <div class="col-6 col-sm-3">
                                    <input type="radio" class="btn-check" name="courier_choice" id="c-jne" value="jne">
                                    <label class="btn btn-outline-secondary w-100" for="c-jne">JNE</label>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <input type="radio" class="btn-check" name="courier_choice" id="c-jnt" value="jnt">
                                    <label class="btn btn-outline-secondary w-100" for="c-jnt">J&T</label>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <input type="radio" class="btn-check" name="courier_choice" id="c-tiki" value="tiki">
                                    <label class="btn btn-outline-secondary w-100" for="c-tiki">TIKI</label>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <input type="radio" class="btn-check" name="courier_choice" id="c-pos" value="pos">
                                    <label class="btn btn-outline-secondary w-100" for="c-pos">POS</label>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Cek Ongkir --}}
                        <div class="mb-3">
                            <button type="button" id="btn-cek-ongkir" class="btn btn-outline-primary w-100">
                                <span id="cek-ongkir-text"><i class="fa fa-search me-1"></i> Cek Ongkir</span>
                                <span id="cek-ongkir-loading" class="d-none">
                                    <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                                    Mengambil tarif...
                                </span>
                            </button>
                            <div id="cek-ongkir-error" class="alert alert-danger mt-2 d-none py-2"></div>
                        </div>

                        {{-- Hasil Layanan Pengiriman --}}
                        <div id="shipping-results" class="mb-3 d-none">
                            <label class="form-label fw-bold">Pilih Layanan Pengiriman</label>
                            <div id="shipping-services-list"></div>
                        </div>

                        {{-- Hidden inputs untuk submit form --}}
                        <input type="hidden" name="shipping_service"  id="shipping_service">
                        <input type="hidden" name="shipping_cost"     id="shipping_cost_input" value="0">
                        <input type="hidden" name="estimated_delivery" id="estimated_delivery_input">

                        {{-- Pilih Pembayaran --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Pembayaran</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">-- Pilih Bank / E-Wallet --</option>
                                <option value="BCA Virtual Account">BCA Virtual Account</option>
                                <option value="Mandiri Virtual Account">Mandiri Virtual Account</option>
                                <option value="GoPay">GoPay</option>
                                <option value="OVO">OVO</option>
                                <option value="Transfer Bank BNI">Transfer Bank BNI</option>
                            </select>
                        </div>

                        <button type="submit" id="btn-bayar" class="btn btn-success w-100 py-3 fw-bold mt-3"
                            style="font-size:18px;" disabled>
                            <i class="fa fa-money-bill-wave me-2"></i> BAYAR SEKARANG
                        </button>
                        <p class="text-muted text-center small mt-2" id="bayar-hint">
                            Pilih layanan pengiriman terlebih dahulu untuk melanjutkan.
                        </p>
                    </form>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Ringkasan Pesanan --}}
        <div class="col-md-5">
            <h4 class="mb-3 fw-bold">Ringkasan Pesanan</h4>
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body p-4">

                    @php $subtotal = 0; @endphp
                    @foreach($cart as $item)
                        @php $subtotal += $item['price'] * $item['quantity']; @endphp
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <div>
                                <h6 class="fw-bold mb-0">{{ $item['name'] }}</h6>
                                <small class="text-muted">
                                    {{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </small>
                            </div>
                            <span class="fw-bold">
                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal Barang</span>
                        <span class="fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Ongkos Kirim</span>
                        <span class="fw-bold" id="shipping-display">Rp 0</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="fs-5 fw-bold">Total Bayar</span>
                        <span class="fs-4 fw-bold text-primary" id="grand-total">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div id="service-badge" class="d-none mt-2">
                        <span class="badge bg-primary" id="service-label-badge"></span>
                        <small class="text-muted ms-1" id="etd-label"></small>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {

    const subtotal = {{ $subtotal }};
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    let searchTimer = null;

    const formatRupiah = (n) =>
        new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);

    // search kota
    $('#city-search').on('input', function () {
        const q = $(this).val().trim();

        $('#destination_city_id').val('');
        $('#city-selected-label').addClass('d-none');
        resetShippingResult();

        clearTimeout(searchTimer);

        if (q.length < 3) {
            $('#city-dropdown').addClass('d-none').html('');
            return;
        }

        searchTimer = setTimeout(function () {
            $.ajax({
                url: '{{ route("rajaongkir.search") }}',
                method: 'GET',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: { q: q },
                success: function (res) {
                    const items = res?.data ?? [];
                    const $dd   = $('#city-dropdown');

                    if (!items.length) {
                        $dd.html('<span class="list-group-item text-muted small">Lokasi tidak ditemukan.</span>').removeClass('d-none');
                        return;
                    }

                    let html = '';
                    items.forEach(function (item) {
                        html += `<button type="button"
                                    class="list-group-item list-group-item-action city-option py-2"
                                    data-id="${item.id}"
                                    data-label="${item.label}">
                                    <small class="d-block fw-semibold">${item.subdistrict_name}, ${item.district_name}</small>
                                    <small class="text-muted">${item.city_name} &mdash; ${item.province_name} ${item.zip_code}</small>
                                </button>`;
                    });
                    $dd.html(html).removeClass('d-none');
                }
            });
        }, 350);
    });

    // Pilih dari dropdown
    $(document).on('click', '.city-option', function () {
        const id    = $(this).data('id');
        const label = $(this).data('label');
        $('#destination_city_id').val(id);
        $('#city-search').val(label);
        $('#city-selected-label').text('✓ ' + label).removeClass('d-none');
        $('#city-dropdown').addClass('d-none').html('');
        resetShippingResult();
    });

    // Tutup dropdown klik di luar
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#city-search, #city-dropdown').length) {
            $('#city-dropdown').addClass('d-none');
        }
    });

    $('input[name="courier_choice"]').on('change', function () {
        resetShippingResult();
    });

    // cek ongkir
    $('#btn-cek-ongkir').on('click', function () {
        const destination = $('#destination_city_id').val();
        const courier = $('input[name="courier_choice"]:checked').val();

        if (!destination) {
            showError('Pilih kota / kecamatan tujuan terlebih dahulu.');
            return;
        }
        if (!courier) {
            showError('Pilih kurir terlebih dahulu.');
            return;
        }

        hideError();
        setLoadingState(true);
        resetShippingResult();

        $.ajax({
            url: '{{ route("rajaongkir.cost") }}',
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            data: { destination: destination, courier: courier },
            success: function (res) {
                setLoadingState(false);
                const services = res?.data ?? [];

                if (!services.length) {
                    showError('Tidak ada layanan tersedia untuk rute ini. Coba kurir lain.');
                    return;
                }

                renderServices(services);
                $('#shipping-results').removeClass('d-none');
            },
            error: function (xhr) {
                setLoadingState(false);
                const msg = xhr.responseJSON?.error ?? 'Gagal mengambil tarif ongkir. Coba lagi.';
                showError(msg);
            }
        });
    });

    $(document).on('change', '.shipping-service-radio', function () {
        const cost = parseInt($(this).data('cost'));
        const etdRaw = String($(this).data('etd') || '5 day');
        const service = $(this).val();

        $('#shipping_service').val(service);
        $('#shipping_cost_input').val(cost);

        const etdDays = parseInt(etdRaw) || 5;
        const eta = new Date();
        eta.setDate(eta.getDate() + etdDays);
        $('#estimated_delivery_input').val(eta.toISOString().split('T')[0]);

        $('#shipping-display').text(formatRupiah(cost));
        $('#grand-total').text(formatRupiah(subtotal + cost));
        $('#service-label-badge').text(service);
        $('#etd-label').text('Estimasi tiba ' + etdDays + ' hari kerja');
        $('#service-badge').removeClass('d-none');

        $('#btn-bayar').prop('disabled', false);
        $('#bayar-hint').addClass('d-none');
    });

    function renderServices(services) {
        let html = '';
        services.forEach(function (svc, i) {
            const cost = svc.cost;
            const etd = svc.etd || '-';
            const label = svc.code.toUpperCase() + '-' + svc.service;
            const etdText = etd !== '-' ? etd : 'Tidak tersedia';

            html += `
            <div class="form-check border rounded p-3 mb-2 bg-white">
                <input  class="form-check-input shipping-service-radio"
                        type="radio"
                        name="shipping_service_display"
                        id="svc_${i}"
                        value="${label}"
                        data-cost="${cost}"
                        data-etd="${etd}"
                        data-desc="${svc.description}">
                <label class="form-check-label w-100 d-flex justify-content-between align-items-start" for="svc_${i}">
                    <span>
                        <strong>${label}</strong>
                        <span class="text-muted small d-block">${svc.description} &bull; ${etdText}</span>
                    </span>
                    <strong class="text-primary ms-2 text-nowrap">${formatRupiah(cost)}</strong>
                </label>
            </div>`;
        });
        $('#shipping-services-list').html(html);
    }

    function resetShippingResult() {
        $('#shipping-results').addClass('d-none');
        $('#shipping-services-list').html('');
        $('#shipping_service').val('');
        $('#shipping_cost_input').val('0');
        $('#estimated_delivery_input').val('');
        $('#shipping-display').text('Rp 0');
        $('#grand-total').text(formatRupiah(subtotal));
        $('#service-badge').addClass('d-none');
        $('#btn-bayar').prop('disabled', true);
        $('#bayar-hint').removeClass('d-none');
    }

    function setLoadingState(loading) {
        $('#btn-cek-ongkir').prop('disabled', loading);
        $('#cek-ongkir-text').toggleClass('d-none', loading);
        $('#cek-ongkir-loading').toggleClass('d-none', !loading);
    }

    function showError(msg) {
        $('#cek-ongkir-error').text(msg).removeClass('d-none');
    }

    function hideError() {
        $('#cek-ongkir-error').addClass('d-none').text('');
    }

});
</script>
@endsection