document.addEventListener('DOMContentLoaded', () => {
    const navItems = document.querySelectorAll('.nav-item');
    const tabContents = document.querySelectorAll('.tab-content');

    navItems.forEach(item => {
        item.addEventListener('click', () => {
            // Remove active class from all nav items
            navItems.forEach(nav => nav.classList.remove('active'));
            // Add active class to clicked item
            item.classList.add('active');

            // Hide all tab contents
            tabContents.forEach(content => content.classList.remove('active'));
            // Show the corresponding tab content
            const tabId = item.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });
});

// Edit User Function
async function editUser(id) {
    try {
        const response = await fetch(`/users/${id}/edit`);
        if (!response.ok) {
            throw new Error('Gagal memuat data user');
        }
        const user = await response.json();

        const result = await Swal.fire({
            title: 'Edit User',
            html: `
                <div style="text-align: left; margin-bottom: 5px;">Nama:</div>
                <input type="text" id="name" class="swal2-input" placeholder="Nama" value="${user.name}">
                <div style="text-align: left; margin-bottom: 5px; margin-top: 15px;">Email:</div>
                <input type="email" id="email" class="swal2-input" placeholder="Email" value="${user.email}">
                <div style="text-align: left; margin-bottom: 5px; margin-top: 15px;">Role:</div>
                <select id="role" class="swal2-select" style="width: 80%; display: block; margin: 0 auto 15px;">
                    <option value="pengguna" ${user.role === 'pengguna' ? 'selected' : ''}>Pengguna</option>
                    <option value="admin" ${user.role === 'admin' ? 'selected' : ''}>Admin</option>
                </select>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const role = document.getElementById('role').value;

                if (!name || !email || !role) {
                    Swal.showValidationMessage('Harap isi semua field');
                    return false;
                }

                return { name, email, role };
            }
        });

        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('name', result.value.name);
            formData.append('email', result.value.email);
            formData.append('role', result.value.role);
            formData.append('_method', 'PUT');
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            const updateResponse = await fetch(`/users/${id}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            if (updateResponse.ok) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Perubahan tersimpan!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload();
                });
            } else {
                const errorData = await updateResponse.json();
                throw new Error(errorData.error || errorData.message || 'Gagal menyimpan perubahan');
            }
        }
    } catch (error) {
        Swal.fire({
            title: 'Error!',
            text: error.message,
            icon: 'error',
            confirmButtonText: 'OK'
        });
    }
}

// Edit Produk Function
async function editProduk(id) {
    try {
        if (!id) throw new Error('ID produk tidak valid');

        const response = await fetch(`/data-produk/${id}/edit`);
        if (!response.ok) {
            const errorText = await response.text();
            console.error('Error response:', errorText);
            throw new Error(`Gagal memuat data produk (Status: ${response.status})`);
        }
        const produk = await response.json();

        const result = await Swal.fire({
            title: 'Edit Produk',
            html: `
                <input type="text" id="nama_produk" class="swal2-input" placeholder="Nama Produk" value="${produk.nama_produk || ''}">
                <input type="text" id="deskripsi" class="swal2-input" placeholder="Deskripsi" value="${produk.deskripsi || ''}">
                <input type="number" id="harga" class="swal2-input" placeholder="Harga" step="0.01" value="${produk.harga || ''}">
                <input type="number" id="stok" class="swal2-input" placeholder="Stok" value="${produk.stok || ''}">
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const nama_produk = document.getElementById('nama_produk').value;
                const deskripsi = document.getElementById('deskripsi').value;
                const harga = document.getElementById('harga').value;
                const stok = document.getElementById('stok').value;

                if (!nama_produk || !deskripsi || !harga || !stok) {
                    Swal.showValidationMessage('Harap isi semua field');
                    return false;
                }

                return { nama_produk, deskripsi, harga, stok };
            }
        });

        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('nama_produk', result.value.nama_produk);
            formData.append('deskripsi', result.value.deskripsi);
            formData.append('harga', result.value.harga);
            formData.append('stok', result.value.stok);
            formData.append('_method', 'PUT');
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            const updateResponse = await fetch(`/data-produk/${id}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            if (updateResponse.ok) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Perubahan tersimpan!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '/admin?tab=data_produk';
                });
            } else {
                throw new Error('Gagal menyimpan perubahan');
            }
        }
    } catch (error) {
        Swal.fire({
            title: 'Error!',
            text: error.message,
            icon: 'error',
            confirmButtonText: 'OK'
        });
    }
}

// Edit Penjualan Function
async function editPenjualan(id) {
    try {
        const response = await fetch(`/data-penjualan/${id}/edit`);
        if (!response.ok) {
            throw new Error('Gagal memuat data penjualan');
        }
        const penjualan = await response.json();

        const result = await Swal.fire({
            title: 'Edit Penjualan',
            html: `
                <div style="text-align: left; margin-left: 10%; font-size: 0.9em;">Waktu Transaksi:</div>
                <input type="datetime-local" id="trx_datetime" class="swal2-input" value="${penjualan.trx_datetime ? penjualan.trx_datetime.replace(' ', 'T') : ''}">
                <input type="text" id="nama_produk" class="swal2-input" placeholder="Nama Produk" value="${penjualan.nama_produk || ''}">
                <input type="text" id="deskripsi" class="swal2-input" placeholder="Deskripsi" value="${penjualan.deskripsi || ''}">
                <input type="number" id="harga" class="swal2-input" placeholder="Harga" value="${penjualan.harga || ''}">
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const trx_datetime = document.getElementById('trx_datetime').value;
                const nama_produk = document.getElementById('nama_produk').value;
                const deskripsi = document.getElementById('deskripsi').value;
                const harga = document.getElementById('harga').value;

                if (!trx_datetime || !nama_produk || !deskripsi || !harga) {
                    Swal.showValidationMessage('Harap isi semua field');
                    return false;
                }

                return { trx_datetime, nama_produk, deskripsi, harga };
            }
        });

        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('trx_datetime', result.value.trx_datetime);
            formData.append('nama_produk', result.value.nama_produk);
            formData.append('deskripsi', result.value.deskripsi);
            formData.append('harga', result.value.harga);
            formData.append('_method', 'PUT');
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            const updateResponse = await fetch(`/data-penjualan/${id}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            if (updateResponse.ok) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Perubahan tersimpan!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '/admin?tab=data_penjualan';
                });
            } else {
                throw new Error('Gagal menyimpan perubahan');
            }
        }
    } catch (error) {
        Swal.fire({
            title: 'Error!',
            text: error.message,
            icon: 'error',
            confirmButtonText: 'OK'
        });
    }
}

// Edit Info Function
async function editInfo(id) {
    try {
        if (!id) throw new Error('ID FAQ tidak valid');

        const response = await fetch(`/info-umum/${id}/edit`);
        if (!response.ok) {
            const errorText = await response.text();
            console.error('Error response:', errorText);
            throw new Error(`Gagal memuat data FAQ (Status: ${response.status})`);
        }
        const info = await response.json();

        const result = await Swal.fire({
            title: 'Edit FAQ',
            html: `
                <input type="text" id="pertanyaan" class="swal2-input" placeholder="Pertanyaan" value="${info.pertanyaan || ''}">
                <textarea id="deskripsi" class="swal2-textarea" placeholder="Deskripsi">${info.deskripsi || ''}</textarea>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const pertanyaan = document.getElementById('pertanyaan').value;
                const deskripsi = document.getElementById('deskripsi').value;

                if (!pertanyaan || !deskripsi) {
                    Swal.showValidationMessage('Harap isi semua field');
                    return false;
                }

                return { pertanyaan, deskripsi };
            }
        });

        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('pertanyaan', result.value.pertanyaan);
            formData.append('deskripsi', result.value.deskripsi);
            formData.append('_method', 'PUT');
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            const updateResponse = await fetch(`/info-umum/${id}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            if (updateResponse.ok) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Perubahan tersimpan!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '/admin?tab=info_umum';
                });
            } else {
                throw new Error('Gagal menyimpan perubahan');
            }
        }
    } catch (error) {
        Swal.fire({
            title: 'Error!',
            text: error.message,
            icon: 'error',
            confirmButtonText: 'OK'
        });
    }
}

// Enhanced Delete Functions with SweetAlert
function deleteUser(id) {
    Swal.fire({
        title: 'Apakah anda yakin?',
        text: "User ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const response = await fetch(`/users/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (response.ok) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'User berhasil dihapus!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '/admin?tab=users';
                    });
                } else {
                    throw new Error('Gagal menghapus user');
                }
            } catch (error) {
                Swal.fire({
                    title: 'Error!',
                    text: error.message,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }
    });
}

function deleteProduk(id) {
    Swal.fire({
        title: 'Apakah anda yakin?',
        text: "Produk ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const response = await fetch(`/data-produk/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (response.ok) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Produk berhasil dihapus!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '/admin?tab=data_produk';
                    });
                } else {
                    throw new Error('Gagal menghapus produk');
                }
            } catch (error) {
                Swal.fire({
                    title: 'Error!',
                    text: error.message,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }
    });
}

function deletePenjualan(id) {
    Swal.fire({
        title: 'Apakah anda yakin?',
        text: "Data penjualan ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const response = await fetch(`/data-penjualan/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (response.ok) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data penjualan berhasil dihapus!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '/admin?tab=data_penjualan';
                    });
                } else {
                    throw new Error('Gagal menghapus data penjualan');
                }
            } catch (error) {
                Swal.fire({
                    title: 'Error!',
                    text: error.message,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }
    });
}

function deleteInfo(id) {
    Swal.fire({
        title: 'Apakah anda yakin?',
        text: "FAQ ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const response = await fetch(`/info-umum/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (response.ok) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'FAQ berhasil dihapus!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '/admin?tab=info_umum';
                    });
                } else {
                    throw new Error('Gagal menghapus FAQ');
                }
            } catch (error) {
                Swal.fire({
                    title: 'Error!',
                    text: error.message,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }
    });
}

// Update all delete buttons to use SweetAlert
// (Removed manual injection in favor of inline onclick for better reliability)