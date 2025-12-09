<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(Request $request)
    {
        //Request $request : mengambil value request/input
        // dd() : debugging/ cek data sebelum diproses
        // dd($request->all());

        //validasi
        $request->validate([
            //format : 'name_input' => 'validasi'
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:1',
            //email : dns memastikan email valid
            'email' => 'required',
            'password' => 'required'
        ], [
            //custom pesan 
            //format : 'name_input.validasi' => 'pesan error'
            'first_name.required' => 'Nama depan wajib diisi',
            'first_name.min' => 'Nama depan diisi minimal 1 karakter',
            'last_name.required' => 'Nama belakang wajib diisi',
            'last_name.min' => 'nama belakang diisi minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email diisi dengan data valid',
            'password.required' => 'Password wajib diisi'
        ]);

        //eloquent (fungsi model) tambah data baru : create([])
        $createData = User::create([
            //'column' => $request->name_input
            'name' => $request->firts_name . " " . $request->last_name,
            'email' => $request->email,
            //enkripsi data : merubah menjadi karakter acak, tidak ada yang bisa tau isi datanya : Hash::make()
            'password' => Hash::make($request->password),
            //role diisi langsung sebagai user agar tidak bisa menjadi admin/staff bagi pendaftar akun
            'role' => 'user'
        ]);

        if ($createData) {
            // redirect() perpindahan halaman, route() name route yg akan dipanggil
            // with() mengirim data session, biasanya untuk notif
            return redirect()->route('login')->with('success', 'Berhasil membuat akun. Silahkan login!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        //menyimpan data yang akan diverifikasi
        $data = $request->only(['email', 'password']);
        // Auth::attempt() -> verifikasi kecocokan email-pw atau username-pw
        if (Auth::attempt($data)) {
            // Setelah berhasil login, dicek lagi role nya untuk menentukan perpindahan halaman
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login!');
            } elseif (Auth::user()->role == 'volunteer') {
                return redirect()->route('volunteer.dashboard')->with('success', 'Berhasil login!');
            } else {
                return redirect()->route('home')->with('success', 'Berhasil login!');
            }
        } else {    
            return redirect()->back()->with('error', 'Gagal! pastikan email dan password sesuai');
        }
    }

    public function logout()
    {
        // Auth::logout()
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda sudah logout! silahkan login kembali untuk akses lengkap');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::whereIn('role', ['admin', 'volunteer'])->get();
        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required|min:8',
            'bidang' => 'required|in:pendidikan,lingkungan,sosial,teknologi',
            'motivasi' => 'required',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password harus diisi minimal 8 larakter',
            'bidang.required' => 'Bidang harus dipilih',
            'motivasi.required' => 'Motivasi harus diisi'
        ]);
        
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'bidang' => $request->bidang,
            'motivasi' => $request->motivasi,
            'role' => 'volunteer'
        ]);
        if ($createData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil tambah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email salah',
        ]);
        // where() -> mencari data. format : where('nama_column', value)
        // sebelum update() wajib ada where() untuk mencari data yang akan diupdatenya
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request),
        ]);
        if ($updateData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where('id', $id)->forceDelete();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil hapus data!');
    }

    public function exportExcel()
    {
        $fileName = 'data-anggota.xlsx';
        return Excel::download(new UserExport, $fileName);
    }
}
