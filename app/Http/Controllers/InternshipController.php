<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InternshipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Jika user, hanya tampilkan data miliknya
        if (auth()->user()->role === 'user') {
            // Cari data berdasarkan email user
            $internships = Internship::where('email', auth()->user()->email)->latest()->paginate(10);
        } else {
            // Jika admin, tampilkan semua
            $internships = Internship::with('user')->latest()->paginate(10);
        }
        
        return view('internship.index', compact('internships'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menambah peserta.');
        }
        
        // Ambil semua user untuk dropdown
        $users = User::where('role', 'user')->get();
        
        return view('internship.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menambah peserta.');
        }

        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:internships',
            'phone' => 'required|string|max:20|regex:/^[0-9+\-\s()]{10,20}$/',
            'institution' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,completed,terminated',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'auto_create_user' => 'nullable|boolean',
        ]);

        // Jika memilih untuk auto create user dan user_id tidak dipilih
        if ($request->has('auto_create_user') && $request->auto_create_user == '1' && !$request->filled('user_id')) {
            // Cek apakah email sudah terdaftar sebagai user
            $existingUser = User::where('email', $request->email)->first();
            
            if ($existingUser) {
                // Jika user sudah ada, gunakan user yang ada
                $validated['user_id'] = $existingUser->id;
                
                // Update nama user jika berbeda
                if ($existingUser->name !== $request->name) {
                    $existingUser->update(['name' => $request->name]);
                }
            } else {
                // Buat user baru otomatis
                $password = Str::random(12); // Generate random password 12 karakter
                
                $newUser = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($password),
                    'role' => 'user',
                ]);
                
                // Simpan password untuk ditampilkan ke admin
                $request->session()->flash('auto_created_user', [
                    'name' => $newUser->name,
                    'email' => $newUser->email,
                    'password' => $password,
                ]);
                
                $validated['user_id'] = $newUser->id;
            }
        }
        
        // Jika memilih user yang sudah ada, sinkronkan data
        if ($request->filled('user_id') && !isset($validated['user_id'])) {
            $user = User::find($request->user_id);
            if ($user) {
                // Update data user jika berbeda
                $updateData = [];
                if ($user->name !== $request->name) {
                    $updateData['name'] = $request->name;
                }
                if ($user->email !== $request->email) {
                    $updateData['email'] = $request->email;
                }
                
                if (!empty($updateData)) {
                    $user->update($updateData);
                }
                
                $validated['user_id'] = $user->id;
            }
        }

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('internships', 'public');
            $validated['photo'] = $path;
        }

        Internship::create($validated);

        return redirect()->route('internships.index')
            ->with('success', 'Peserta magang berhasil ditambahkan.')
            ->with('show_user_info', isset($newUser) ? true : false);
    }

    /**
     * Display the specified resource.
     */
    public function show(Internship $internship)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Cek hak akses
        if (auth()->user()->role === 'user' && $internship->email !== auth()->user()->email) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
        
        return view('internship.show', compact('internship'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Internship $internship)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Admin bisa edit semua, user hanya bisa edit datanya sendiri
        if (auth()->user()->role === 'user') {
            if ($internship->email !== auth()->user()->email) {
                abort(403, 'Anda hanya dapat mengedit data Anda sendiri.');
            }
        }
        
        $users = User::where('role', 'user')->get();
        
        return view('internship.edit', compact('internship', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Internship $internship)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Admin bisa update semua, user hanya bisa update datanya sendiri
        if (auth()->user()->role === 'user') {
            if ($internship->email !== auth()->user()->email) {
                abort(403, 'Anda hanya dapat mengedit data Anda sendiri.');
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:internships,email,' . $internship->id,
            'phone' => 'required|string|max:20|regex:/^[0-9+\-\s()]{10,20}$/',
            'institution' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,completed,terminated',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Jika admin, sinkronkan ke user
        if (auth()->user()->isAdmin() && $request->has('user_id')) {
            $user = User::find($request->user_id);
            if ($user) {
                $user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                ]);
                
                $internship->update(['user_id' => $user->id]);
            }
        } 
        // Jika user update datanya sendiri, sinkronkan juga
        elseif (auth()->user()->role === 'user') {
            $user = auth()->user();
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
            
            // Update user_id jika belum ada
            if (!$internship->user_id) {
                $internship->update(['user_id' => $user->id]);
            }
        }

        if ($request->hasFile('photo')) {
            if ($internship->photo) {
                Storage::disk('public')->delete($internship->photo);
            }
            
            $path = $request->file('photo')->store('internships', 'public');
            $validated['photo'] = $path;
        }

        $internship->update($validated);

        return redirect()->route('internships.index')
            ->with('success', 'Data peserta magang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Internship $internship)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menghapus peserta.');
        }
        
        if ($internship->photo) {
            Storage::disk('public')->delete($internship->photo);
        }

        $internship->delete();

        return redirect()->route('internships.index')
            ->with('success', 'Peserta magang berhasil dihapus.');
    }
    
    /**
     * Create user from internship data (untuk admin)
     */
    public function createUserFromInternship(Internship $internship)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat membuat user.');
        }
        
        // Cek apakah user sudah ada
        $existingUser = User::where('email', $internship->email)->first();
        
        if ($existingUser) {
            // Link existing user to internship
            $internship->update(['user_id' => $existingUser->id]);
            
            return redirect()->route('internships.show', $internship)
                ->with('info', 'User sudah ada dan berhasil di-link ke data magang.');
        }
        
        // Buat user baru
        $password = Str::random(12);
        
        $user = User::create([
            'name' => $internship->name,
            'email' => $internship->email,
            'password' => Hash::make($password),
            'role' => 'user',
        ]);
        
        // Link user to internship
        $internship->update(['user_id' => $user->id]);
        
        // Tampilkan password
        return redirect()->route('internships.show', $internship)
            ->with('success', 'User berhasil dibuat untuk peserta ini.')
            ->with('new_user_password', $password)
            ->with('new_user_email', $internship->email);
    }
}