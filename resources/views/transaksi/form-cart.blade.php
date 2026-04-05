<div class="card card-orange card-outline">
    <div class="card-body">
        <h3 class="m-0 text-right">Rp <span id="totalJumlah">0</span> ,-</h3>
    </div>
</div>

<form action="{{ route('transaksi.store') }}" method="POST" class="card card-orange card-outline">
    @csrf
    <div class="card-body">
        <p class="text-right">Tanggal : {{ $tanggal }}</p>

        <div class="row">
            <div class="col">
                <label>Nama Pelanggan</label>
                <input type="text" id="namaPelanggan"
                       class="form-control @error('pelanggan_id') is-invalid @enderror"
                       disabled>
                @error('pelanggan_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror

                <input type="hidden" name="pelanggan_id" id="pelangganId">
            </div>
            <div class="col">
                <label>Nama Kasir</label>
                <input type="text" class="form-control" value="{{ $nama_kasir }}" disabled>
            </div>
        </div>

        <table class="table table-striped table-hover table-bordered mt-3">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Diskon</th>
                    <th>Sub Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="resultCart">
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data.</td>
                </tr>

                <tr>
                    @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error')}}
                    </div>
                    @endif

            </tbody>
        </table>

        <div class="row mt-3">
            <div class="col-2 offset-6">
                <p>Total</p>
                <p>Pajak 10 %</p>
                <p>Diskon</p>
                <p id="diskonkeseluruhan"></p>
                <p>Total Bayar</p>
            </div>
            <div class="col-4 text-right">
                <p id="subtotal">0</p>
                <p id="taxAmount">0</p>
                <div class="form-inline justify-content-end">
            <input type="number" id="inputDiskon" value="0" min="0" max="100" class="form-control form-control-sm mr-1" style="width: 70px;">
            <span>%</span>
            <span class="ml-3 text-muted" id="diskonAmount">(Rp 0)</span>
        </div>
                <p id="total">0</p>
            </div>
        </div>

        <div class="col-6 offset-6">
            <hr class="mt-0">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Cash</span>
                </div>
                <input type="text" name="cash"
                       class="form-control @error('cash') is-invalid @enderror"
                       placeholder="Jumlah Cash" value="{{ old('cash') }}">
            </div>

            <input type="hidden" name="diskon" id="diskonInput">
            <input type="hidden" name="total_bayar" id="totalBayar">
            @error('cash')
            <div class="invalid-feedback d-block">
                {{ $message }}
            </div> 
            @enderror
        </div>

        <div class="col-12 form-inline mt-3">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mr-2">Ke Transaksi</a>
            <a href="{{ route('Cart.Clear') }}" class="btn btn-danger">Kosongkan</a>

            <button type="button" class="btn btn-success ml-auto" id="btnBayar">
                <i class="fas fa-money-bill-wave mr-2"></i> Bayar Transaksi
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
    $(function() {
        fetchCart();

        // input total diskon
    $('#inputDiskon').on('input', function () {
        updateTotalWithDiskon();
    });

    // ⬇️ Tambahkan fungsi updateTotalWithDiskon
    function updateTotalWithDiskon() {
        const diskonPersen = parseFloat($('#inputDiskon').val()) || 0;
        const subtotal = parseNumber($('#subtotal').text());
        const pajak = parseNumber($('#taxAmount').text());

        const totalSebelumDiskon = subtotal + pajak;
        const jumlahDiskon = totalSebelumDiskon * (diskonPersen / 100);
        const totalBayar = totalSebelumDiskon - jumlahDiskon;

        $('#diskonAmount').text(`(Rp ${rupiah(jumlahDiskon)})`);
        $('#total').text(rupiah(totalBayar));
        $('#totalJumlah').text(rupiah(totalBayar)); 
        $('#totalBayar').val(Math.round(totalBayar));
        $('#diskonInput').val(diskonPersen);
    }

    // ⬇️ Tambahkan parseNumber juga di dalam $(function)
    function parseNumber(str) {
        return parseInt(str.replace(/[^0-9]/g, '')) || 0;
    }

        // Handle tombol bayar
        $('#btnBayar').click(function() {
            const pelangganId = $('#pelangganId').val();
            
            if (!pelangganId) {
                // Jika tidak ada pelanggan, tampilkan konfirmasi dengan SweetAlert2
                Swal.fire({
                    title: 'Konfirmasi Transaksi',
                    html: `<p>Anda akan membuat transaksi tanpa nama pelanggan.</p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('form').submit();
                    }
                });
            } else {
                // Jika ada pelanggan, submit form langsung
                $('form').submit();
            }
        });
    });

    function fetchCart() {
        $.getJSON("/cart", function(response) {
            $('#resultCart').empty();

            const {
                items,
                subtotal,
                tax_amount,
                total,
                extra_info
            } = response;

            $('#subtotal').html(rupiah(subtotal));
            $('#taxAmount').html(rupiah(tax_amount));
            $('#total, #totalJumlah').html(rupiah(total));
            $('#totalBayar').val(total);

            if (Array.isArray(items)) {
                $('#resultCart').html(`<tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>`);
            }

            if (!Array.isArray(extra_info)) {
                const { id, nama } = extra_info.pelanggan;
                $('#namaPelanggan').val(nama);
                $('#pelangganId').val(id);
            }

            for (const property in items) {
                addRow(items[property]);
            }

            updateTotalWithDiskon();
        });
    }

    function addRow(item) {
        const {
            hash,
            title,
            quantity,
            price,
            total_price,
            options
        } = item;

        let btn = `<button type="button" class="btn btn-xs btn-danger" onclick="eDel('${hash}')">
                    <i class="fas fa-times"></i>
                </button>`;

        const { diskon,harga_produk } = options;
        const nilai_diskon = diskon ? `(-${diskon}%)`:"";

        // qty jadi input number
        const qtyInput = 
    `<div class="input-group input-group-sm" style="width:120px">
    <div class="input-group-prepend">
        <button class="btn btn-danger" type="button" onclick="changeQty('${hash}', -1)">
            <i class="fas fa-minus"></i>
        </button>
    </div>
    
    <input type="number" class="form-control text-center"
           value="${quantity}" min="1"
           data-hash="${hash}"
           onchange="updateQty('${hash}', this.value)"
           onkeydown="if(event.key === 'Enter'){ event.preventDefault(); updateQty('${hash}', this.value); }">
    
    <div class="input-group-append">
        <button class="btn btn-success" type="button" onclick="changeQty('${hash}', 1)">
            <i class="fas fa-plus"></i>
        </button>
    </div>
</div>`;




        const row = `<tr>
                        <td>${title}</td>
                        <td>${qtyInput}</td>
                        <td>${rupiah(price)}</td>
                        <td>${nilai_diskon}</td>
                        <td>${rupiah(total_price)}</td>
                        <td>${btn}</td>
                    </tr>`;

        $('#resultCart').append(row);
    }

    function rupiah(number) {
        return new Intl.NumberFormat("id-ID").format(number);
    }

    function ePut(hash, qty) {
        $.ajax({
            type: "PUT",
            url: "/cart/" + hash,
            data: { qty: qty },
            dataType: "json",
            success: function(response) {
                fetchCart();
            }
        });
    }

    function eDel(hash) {
        $.ajax({
            type: "DELETE",
            url: "/cart/" + hash,
            dataType: "json",
            success: function(response) {
                fetchCart();
            }
        });
    }

    // fungsi update qty dari input manual
    function updateQty(hash, qty) {
        qty = parseInt(qty);
        if (qty <= 0) {
            eDel(hash);
        } else {
            $.ajax({
                type: "PUT",
                url: "/cart/" + hash,
                data: { qty : qty },
                dataType: "json",
                success: function(response) {
                    fetchCart();
                }
            });
        }
    }

    // fungsi tambah/kurangi qty
function changeQty(hash, delta) {
    const input = $(`input[data-hash='${hash}']`);
    let qty = parseInt(input.val()) || 0;
    qty += delta;

    if (qty <= 0) {
        eDel(hash); 
    } else {
        ePut(hash, qty); 
    }
}
</script>
@endpush