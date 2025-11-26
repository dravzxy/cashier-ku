@extends('layouts.app')

@section('title', 'Buat Transaksi - Kasir-ku')

@section('content')
<div class="transaction-container">
    <div class="transaction-left">
        <div class="section-header">
            <h1>Buat Transaksi Baru</h1>
        </div>

        <div class="search-section">
            <input type="text" id="searchBarang" placeholder="Cari barang berdasarkan nama atau kode..." class="form-control search-input">
            <div id="searchResults" class="search-results"></div>
        </div>

        <div class="barang-list">
            <h3>Daftar Barang</h3>
            <table class="table table-small">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="barangTableBody">
                    @foreach($barangs as $barang)
                        <tr>
                            <td>{{ $barang->kode_barang }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                            <td>{{ $barang->stok }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" onclick="addToCart({{ $barang->id }}, '{{ $barang->nama_barang }}', {{ $barang->harga }}, {{ $barang->stok }})">
                                    Tambah
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="transaction-right">
        <div class="cart-section">
            <h2>Keranjang Belanja</h2>
            <table class="table table-cart">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="cartTableBody">
                </tbody>
            </table>
        </div>

        <div class="member-section">
            <h3>Data Member (Opsional)</h3>
            <input type="text" id="memberPhone" placeholder="Nomor Telepon Member..." class="form-control">
            <button type="button" class="btn btn-secondary" onclick="searchMember()">Cari Member</button>
            <div id="memberInfo" style="display:none; margin-top: 10px; padding: 10px; background: #f0f0f0; border-radius: 4px;">
                <p><strong id="memberName"></strong></p>
                <p id="memberDetail"></p>
                <button type="button" class="btn btn-sm btn-danger" onclick="clearMember()">Bersihkan</button>
            </div>
            <button type="button" class="btn btn-link" onclick="showNewMemberForm()">Daftar Member Baru</button>
        </div>

        <form id="transactionForm" onsubmit="submitTransaction(event)">
            @csrf

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select id="metodePembayaran" name="metode_pembayaran" class="form-control" >
                    <option value="">-- Pilih Metode --</option>
                    <option value="tunai">Tunai</option>
                    <option value="debit">Debit</option>
                    <option value="qris">QRIS</option>
                    <option value="transfer_bank">Transfer Bank</option>
                </select>
            </div>

            <div id="paymentSection" style="display:none;">
                <div class="form-group">
                    <label>Jumlah Uang Dibayarkan (Rp)</label>
                    <input type="number" id="jumlahUang" name="jumlah_uang" step="0.01" class="form-control">
                </div>
                <div class="form-group">
                    <label>Kembalian (Rp)</label>
                    <input type="text" id="kembalian" class="form-control" readonly>
                </div>
            </div>

            <div class="summary-section">
                <div class="summary-row">
                    <span>Total Harga:</span>
                    <span id="totalHarga">Rp 0</span>
                </div>
                <div class="summary-row">
                    <span>Diskon:</span>
                    <span id="diskonAmount">Rp 0</span>
                </div>
                <div class="summary-row total">
                    <span>Total Bayar:</span>
                    <span id="totalBayar">Rp 0</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg" id="btnSubmit" disabled>Selesaikan Transaksi</button>
        </form>
    </div>
</div>

<div id="newMemberModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="modal-close" onclick="closeNewMemberForm()">&times;</span>
        <h2>Daftar Member Baru</h2>
        <form id="newMemberForm" onsubmit="submitNewMember(event)">
            @csrf
            <div class="form-group">
                <label>Nama Member</label>
                <input type="text" name="nama_member"  class="form-control">
            </div>
            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="no_telepon"  class="form-control">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat"  class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Daftar</button>
            <button type="button" class="btn btn-secondary" onclick="closeNewMemberForm()">Batal</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
let cartItems = [];
let selectedMemberId = null;

function addToCart(barangId, nama, harga, stok) {
    const existing = cartItems.find(item => item.barang_id === barangId);
    if (existing) {
        if (existing.jumlah < stok) {
            existing.jumlah++;
        } else {
            alert('Stok tidak cukup');
            return;
        }
    } else {
        cartItems.push({ barang_id: barangId, nama: nama, harga: harga, jumlah: 1, stok: stok });
    }
    updateCart();
}

function removeFromCart(index) {
    cartItems.splice(index, 1);
    updateCart();
}

function updateCart() {
    let html = '';
    let total = 0;
    cartItems.forEach((item, index) => {
        const subtotal = item.harga * item.jumlah;
        total += subtotal;
        html += `
            <tr>
                <td>${item.nama}</td>
                <td><input type="number" min="1" max="${item.stok}" value="${item.jumlah}" onchange="updateQty(${index}, this.value)"></td>
                <td>Rp ${number_format(item.harga)}</td>
                <td>Rp ${number_format(subtotal)}</td>
                <td><button type="button" class="btn btn-sm btn-danger" onclick="removeFromCart(${index})">Hapus</button></td>
            </tr>
        `;
    });
    document.getElementById('cartTableBody').innerHTML = html;
    document.getElementById('totalHarga').textContent = 'Rp ' + number_format(total);
    calculateDiscount(total);
    updatePayment();
}

function updateQty(index, qty) {
    cartItems[index].jumlah = parseInt(qty);
    updateCart();
}

function calculateDiscount(total) {
    let diskon = 0;
    if (selectedMemberId && total > 0) {
        if (total >= 500000) diskon = (total * 10) / 100;
        else if (total >= 100000) diskon = (total * 5) / 100;
    }
    document.getElementById('diskonAmount').textContent = 'Rp ' + number_format(diskon);
    document.getElementById('totalBayar').textContent = 'Rp ' + number_format(total - diskon);
}

function searchMember() {
    const phone = document.getElementById('memberPhone').value;
    if (!phone) {
        alert('Masukkan nomor telepon');
        return;
    }
    fetch(`{{ route('kasir.member.search') }}?phone=${phone}`)
        .then(r => r.json())
        .then(data => {
            if (data) {
                selectedMemberId = data.id;
                document.getElementById('memberName').textContent = data.nama_member;
                document.getElementById('memberDetail').textContent = data.no_telepon + ' - ' + data.alamat;
                document.getElementById('memberInfo').style.display = 'block';
                calculateDiscount(parseFloat(document.getElementById('totalHarga').textContent.replace('Rp ', '').replace(/\./g, '')));
            } else {
                alert('Member tidak ditemukan');
            }
        });
}

function clearMember() {
    selectedMemberId = null;
    document.getElementById('memberPhone').value = '';
    document.getElementById('memberInfo').style.display = 'none';
    calculateDiscount(parseFloat(document.getElementById('totalHarga').textContent.replace('Rp ', '').replace(/\./g, '')));
}

function number_format(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function updatePayment() {
    const metode = document.getElementById('metodePembayaran').value;
    if (metode === 'tunai') {
        document.getElementById('paymentSection').style.display = 'block';
    } else {
        document.getElementById('paymentSection').style.display = 'none';
    }
}

document.getElementById('metodePembayaran').addEventListener('change', updatePayment);

document.getElementById('jumlahUang').addEventListener('input', function() {
    const totalBayar = parseFloat(document.getElementById('totalBayar').textContent.replace('Rp ', '').replace(/\./g, ''));
    const jumlahUang = parseFloat(this.value) || 0;
    const kembalian = jumlahUang - totalBayar;
    document.getElementById('kembalian').value = kembalian >= 0 ? 'Rp ' + number_format(kembalian) : 'Kurang';
});

function showNewMemberForm() {
    document.getElementById('newMemberModal').style.display = 'block';
}

function closeNewMemberForm() {
    document.getElementById('newMemberModal').style.display = 'none';
}

function submitNewMember(e) {
    e.preventDefault();
    const formData = new FormData(document.getElementById('newMemberForm'));
    fetch(`{{ route('kasir.member.store') }}`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        selectedMemberId = data.id;
        document.getElementById('memberPhone').value = data.no_telepon;
        document.getElementById('memberName').textContent = data.nama_member;
        document.getElementById('memberDetail').textContent = data.no_telepon + ' - ' + data.alamat;
        document.getElementById('memberInfo').style.display = 'block';
        closeNewMemberForm();
        calculateDiscount(parseFloat(document.getElementById('totalHarga').textContent.replace('Rp ', '').replace(/\./g, '')));
    });
}

function submitTransaction(e) {
    e.preventDefault();
    if (cartItems.length === 0) {
        alert('Keranjang kosong');
        return;
    }

    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('metode_pembayaran', document.getElementById('metodePembayaran').value);
    if (selectedMemberId) formData.append('member_id', selectedMemberId);
    if (document.getElementById('metodePembayaran').value === 'tunai') {
        formData.append('jumlah_uang', document.getElementById('jumlahUang').value);
    }

    cartItems.forEach((item, index) => {
        formData.append(`items[${index}][barang_id]`, item.barang_id);
        formData.append(`items[${index}][jumlah]`, item.jumlah);
    });

    fetch(`{{ route('kasir.transaction.store') }}`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.href = `{{ route('kasir.transaction.show', '') }}/${data.transaction_id}`;
        } else {
            alert(data.error || 'Terjadi kesalahan');
        }
    })
    .catch(e => console.error(e));
}

document.getElementById('btnSubmit').disabled = false;
</script>
@endpush
@endsection