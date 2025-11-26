document.addEventListener('DOMContentLoaded', function() {
    initializeToasts();
    initializeModals();
    initializeFormValidation();
});

function initializeToasts() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
}

function initializeModals() {
    window.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const modals = document.querySelectorAll('.modal[style*="display: block"]');
            modals.forEach(modal => {
                modal.style.display = 'none';
            });
        }
    });
}

function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('[required]');
            let isValid = true;
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#e53e3e';
                } else {
                    input.style.borderColor = '';
                }
            });
            if (!isValid) {
                e.preventDefault();
                alert('Harap isi semua field yang diperlukan');
            }
        });
    });
}

function formatCurrency(value) {
    const num = parseFloat(value) || 0;
    return 'Rp ' + num.toLocaleString('id-ID', { minimumFractionDigits: 0 });
}

function formatDate(date) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(date).toLocaleDateString('id-ID', options);
}

function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
    return confirm(message);
}

function showNotification(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    document.querySelector('.content').insertBefore(alertDiv, document.querySelector('.content').firstChild);
    
    setTimeout(() => {
        alertDiv.style.transition = 'opacity 0.3s';
        alertDiv.style.opacity = '0';
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

const searchBarang = debounce(function() {
    const query = document.getElementById('searchBarang').value;
    if (query.length < 2) {
        document.getElementById('searchResults').innerHTML = '';
        return;
    }
    fetch(`/admin/barang/search?q=${query}`)
        .then(r => r.json())
        .then(data => {
            let html = '';
            data.forEach(barang => {
                html += `
                    <div class="search-result-item" onclick="selectBarang(${barang.id}, '${barang.nama_barang}', ${barang.harga}, ${barang.stok})">
                        ${barang.kode_barang} - ${barang.nama_barang}
                    </div>
                `;
            });
            document.getElementById('searchResults').innerHTML = html || '<div class="search-result-item">Tidak ada hasil</div>';
        });
}, 300);

if (document.getElementById('searchBarang')) {
    document.getElementById('searchBarang').addEventListener('keyup', searchBarang);
}