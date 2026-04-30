<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trooby Admin Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
</head>
<body>
    <div class="container">
        <!-- Dashboard header -->
        <div class="dashboard-header">
            <div class="header-info">
                <div class="logo-image">
                    <img src="{{ asset('build/assets/telkomsel-logo.png') }}" alt="Telkomsel Logo">
                </div>
                <div class="logo-text">
                    <h2>Trooby Admin Dashboard</h2>
                </div>
            </div>
            <div class="header-actions">
                <a href="/home" class="back-btn">Kembali ke Chatbot</a>
                <div class="profile-container">
                    <button class="profile-btn" id="profileBtn">
                        <span class="material-symbols-rounded">account_circle</span>
                    </button>
                    <div class="profile-overlay" id="profileOverlay">
                        <div class="profile-info">
                            <p class="user-name">{{ auth()->user()->name }}</p>
                            <p class="user-email">{{ auth()->user()->email }}</p>
                            <p class="user-role">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn-overlay">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Dashboard body -->
        <div class="dashboard-body">
            <div class="sidebar">
                <ul class="nav-tabs">
                    <li class="nav-item active" data-tab="users">Users</li>
                    <li class="nav-item" data-tab="approvals">Approvals</li>
                    <li class="nav-item" data-tab="data_produk">Data Produk</li>
                    <li class="nav-item" data-tab="data_penjualan">Data Penjualan</li>
                    <li class="nav-item" data-tab="info_umum">Info Umum</li>
                </ul>
            </div>
            <div class="main-content">
                <!-- Users Tab -->
                <div id="users" class="tab-content active">
                    <h3>Manajemen Users</h3>
                    @if(session('success'))
                        <p style="color: green; margin-bottom: 10px;">{{ session('success') }}</p>
                    @endif
                    @if($errors->any())
                        <div style="color: red; margin-bottom: 10px;">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ url('/users') }}" method="POST" class="add-form">
                        @csrf
                        <input type="text" name="name" placeholder="Nama" value="{{ old('name') }}" required>
                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                        <input type="password" name="password" placeholder="Password" required>
                        <select name="role" required>
                            <option value="pengguna" {{ old('role') == 'pengguna' ? 'selected' : '' }}>Pengguna</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        <button type="submit" class="add-btn">Tambah User</button>
                    </form>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role }}</td>
                                                                <td>
                                    @php
                                        $statusText = $user->status;
                                        if ($statusText === 'approved') $statusText = 'aktif';
                                        if ($statusText === 'rejected') $statusText = 'aktif'; // Also map rejected to aktif for simplicity as requested
                                    @endphp
                                    <span class="status-badge {{ strtolower($statusText) }}">{{ ucfirst($statusText) }}</span>
                                </td>
                                <td>
                                    <button class="edit-btn" onclick="editUser({{ $user->id }})" title="Edit"><span class="material-symbols-rounded">edit</span></button>
                                    <form action="{{ url('/users/' . $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="delete-btn" onclick="deleteUser({{ $user->id }})" title="Hapus"><span class="material-symbols-rounded">delete</span></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Approvals Tab -->
                <div id="approvals" class="tab-content">
                    <h3>Permintaan Reset Password</h3>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($passwordResetRequests as $rUser)
                                <tr>
                                    <td>{{ $rUser->name }}</td>
                                    <td>{{ $rUser->email }}</td>
                                    <td>
                                        <form action="{{ url('/users/' . $rUser->id . '/reset-password-approve') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="edit-btn">Setujui Reset</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Data Produk Tab -->
                <div id="data_produk" class="tab-content">
                    <h3>Manajemen Data Produk</h3>
                    <form action="{{ url('/data-produk') }}" method="POST" class="add-form">
                        @csrf
                        <input type="text" name="nama_produk" placeholder="Nama Produk" required>
                        <input type="text" name="deskripsi" placeholder="Deskripsi" required>
                        <input type="number" name="harga" placeholder="Harga" step="0.01" required>
                        <input type="number" name="stok" placeholder="Stok" required>
                        <button type="submit" class="add-btn">Tambah Produk</button>
                    </form>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dataProduk as $produk)
                            <tr>
                                <td>{{ $produk->no }}</td>
                                <td>{{ $produk->nama_produk }}</td>
                                <td>{{ $produk->deskripsi }}</td>
                                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td>{{ $produk->stok }}</td>
                                <td>
                                    <button class="edit-btn" onclick="editProduk('{{ $produk->no }}')" title="Edit"><span class="material-symbols-rounded">edit</span></button>
                                    <form action="{{ url('/data-produk/' . $produk->no) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="delete-btn" onclick="deleteProduk('{{ $produk->no }}')" title="Hapus"><span class="material-symbols-rounded">delete</span></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Data Penjualan Tab -->
                <div id="data_penjualan" class="tab-content">
                    <h3>Manajemen Data Penjualan</h3>
                    <form action="{{ url('/data-penjualan') }}" method="POST" class="add-form">
                        @csrf
                        <input type="datetime-local" name="trx_datetime" required>
                        <input type="text" name="nama_produk" placeholder="Nama Produk" required>
                        <input type="text" name="deskripsi" placeholder="Deskripsi" required>
                        <input type="number" name="harga" placeholder="Harga" required>
                        <button type="submit" class="add-btn">Tambah Penjualan</button>
                    </form>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID Trx</th>
                                <th>Waktu</th>
                                <th>Nama Produk</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dataPenjualan as $penjualan)
                            <tr>
                                <td>{{ $penjualan->id_trx }}</td>
                                <td>{{ $penjualan->trx_datetime }}</td>
                                <td>{{ $penjualan->nama_produk }}</td>
                                <td>{{ $penjualan->deskripsi }}</td>
                                <td>Rp {{ number_format($penjualan->harga, 0, ',', '.') }}</td>
                                <td>
                                    <button class="edit-btn" onclick="editPenjualan('{{ $penjualan->id_trx }}')" title="Edit"><span class="material-symbols-rounded">edit</span></button>
                                    <form action="{{ url('/data-penjualan/' . $penjualan->id_trx) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="delete-btn" onclick="deletePenjualan('{{ $penjualan->id_trx }}')" title="Hapus"><span class="material-symbols-rounded">delete</span></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Info Umum Tab -->
                <div id="info_umum" class="tab-content">
                    <h3>Manajemen FAQ</h3>
                    <form action="{{ url('/info-umum') }}" method="POST" class="add-form">
                        @csrf
                        <input type="text" name="pertanyaan" placeholder="Pertanyaan" required>
                        <textarea name="deskripsi" placeholder="Deskripsi" required></textarea>
                        <button type="submit" class="add-btn">Tambah Info</button>
                    </form>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pertanyaan</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($infoUmum as $info)
                            <tr>
                                <td>{{ $info->id_quest }}</td>
                                <td>{{ $info->pertanyaan }}</td>
                                <td>{{ Str::limit($info->deskripsi, 50) }}</td>
                                <td>
                                    <button class="edit-btn" onclick="editInfo('{{ $info->id_quest }}')" title="Edit"><span class="material-symbols-rounded">edit</span></button>
                                    <form action="{{ url('/info-umum/' . $info->id_quest) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="delete-btn" onclick="deleteInfo('{{ $info->id_quest }}')" title="Hapus"><span class="material-symbols-rounded">delete</span></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script>
        // Tab persistence logic
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab');
            
            if (activeTab) {
                const tabItem = document.querySelector(`.nav-item[data-tab="${activeTab}"]`);
                if (tabItem) {
                    // Trigger click on the saved tab
                    tabItem.click();
                }
            }
        });

        // Profile overlay logic
        document.getElementById('profileBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('profileOverlay').classList.toggle('show');
        });

        document.addEventListener('click', function(e) {
            const overlay = document.getElementById('profileOverlay');
            const btn = document.getElementById('profileBtn');
            if (btn && overlay && !btn.contains(e.target) && !overlay.contains(e.target)) {
                overlay.classList.remove('show');
            }
        });
    </script>
</body>
</html>
