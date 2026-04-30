<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DataPenjualan;
use App\Models\DataProduk;
use App\Models\InfoUmum;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::all();
        $passwordResetRequests = User::where('password_reset_approved', false)->get();
        $dataPenjualan = DataPenjualan::all();
        $dataProduk = DataProduk::all();
        $infoUmum = InfoUmum::all();

        return view('dashboard', compact('users', 'passwordResetRequests', 'dataPenjualan', 'dataProduk', 'infoUmum'));
    }

    public function approveUser(Request $request, $id)
    {
        $request->validate(['role' => 'required|in:admin,pengguna']);
        $user = User::findOrFail($id);

        if ($request->role === 'admin' && !str_ends_with($user->email, '@telkomsel.ac.id')) {
            return back()->with('error', 'User dengan domain ini tidak bisa dijadikan admin.');
        }

        $user->update([
            'status' => 'approved',
            'role' => $request->role
        ]);
        return back()->with('success', 'User ' . $user->name . ' telah disetujui sebagai ' . $request->role);
    }

    public function rejectUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'rejected']);
        return back()->with('success', 'User ' . $user->name . ' telah ditolak.');
    }

    public function approvePasswordReset($id)
    {
        $user = User::findOrFail($id);
        if ($user->temp_password) {
            $user->update([
                'password' => $user->temp_password,
                'temp_password' => null,
                'password_reset_approved' => true,
                'status' => 'aktif'
            ]);
            return back()->with('success', 'Permintaan reset password ' . $user->name . ' telah disetujui.');
        }
        return back()->with('error', 'Tidak ada password sementara untuk user ini.');
    }

    // Users CRUD
    public function createUser()
    {
        // Show form
        return view('dashboard-user-create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,pengguna',
        ]);

        if ($request->role === 'admin' && !str_ends_with($request->email, '@telkomsel.ac.id')) {
            return back()->withErrors(['email' => 'Admin harus menggunakan domain @telkomsel.ac.id'])->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'status' => 'aktif',
            'password_reset_approved' => true,
        ]);

        return redirect('/admin?tab=users')->with('success', 'User created successfully.');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,pengguna',
        ]);

        if ($request->role === 'admin' && !str_ends_with($request->email, '@telkomsel.ac.id')) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['error' => 'Admin harus menggunakan domain @telkomsel.ac.id'], 422);
            }
            return back()->withErrors(['email' => 'Admin harus menggunakan domain @telkomsel.ac.id'])->withInput();
        }

        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email', 'role']));

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect('/admin?tab=users')->with('success', 'User updated successfully.');
    }

    public function destroyUser($id)
    {
        User::findOrFail($id)->delete();
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect('/admin?tab=users')->with('success', 'User deleted successfully.');
    }

    // Similar for DataPenjualan
    public function storeDataPenjualan(Request $request)
    {
        $request->validate([
            'trx_datetime' => 'required|date',
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
        ]);

        DataPenjualan::create($request->all());

        return redirect('/admin?tab=data_penjualan')->with('success', 'Data Penjualan created successfully.');
    }

    public function editDataPenjualan($id)
    {
        $data = DataPenjualan::findOrFail($id);
        return response()->json($data);
    }

    public function updateDataPenjualan(Request $request, $id)
    {
        $request->validate([
            'trx_datetime' => 'required|date',
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
        ]);

        $data = DataPenjualan::findOrFail($id);
        $data->update($request->all());

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect('/admin?tab=data_penjualan')->with('success', 'Data Penjualan updated successfully.');
    }

    public function destroyDataPenjualan($id)
    {
        DataPenjualan::findOrFail($id)->delete();
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect('/admin?tab=data_penjualan')->with('success', 'Data Penjualan deleted successfully.');
    }

    // Similar for DataProduk
    public function storeDataProduk(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        DataProduk::create([
            'nama_produk' => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
        ]);


        return redirect('/admin?tab=data_produk')->with('success', 'DataProduk created successfully.');
    }

    public function editDataProduk($no)
    {
        $data = DataProduk::findOrFail($no);
        return response()->json($data);
    }

    public function updateDataProduk(Request $request, $no)
    {
        $request->validate([
            'nama_produk' => 'required',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        $data = DataProduk::findOrFail($no);
        $data->update($request->all());

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect('/admin?tab=data_produk')->with('success', 'DataProduk updated successfully.');
    }

    public function destroyDataProduk($no)
    {
        DataProduk::findOrFail($no)->delete();
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect('/admin?tab=data_produk')->with('success', 'DataProduk deleted successfully.');
    }

    // Similar for InfoUmum
    public function storeInfoUmum(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required',
            'deskripsi' => 'required',
        ]);

        InfoUmum::create($request->all());

        return redirect('/admin?tab=info_umum')->with('success', 'FAQ created successfully.');
    }

    public function editInfoUmum($id_quest)
    {
        $data = InfoUmum::findOrFail($id_quest);
        return response()->json($data);
    }

    public function updateInfoUmum(Request $request, $id_quest)
    {
        $request->validate([
            'pertanyaan' => 'required',
            'deskripsi' => 'required',
        ]);

        $data = InfoUmum::findOrFail($id_quest);
        $data->update($request->all());

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect('/admin?tab=info_umum')->with('success', 'FAQ updated successfully.');
    }

    public function destroyInfoUmum($id_quest)
    {
        InfoUmum::findOrFail($id_quest)->delete();
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect('/admin?tab=info_umum')->with('success', 'FAQ deleted successfully.');
    }
}