<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    /**
     * Menampilkan daftar semua member.
     */
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $sortBy = $request->input('sortBy', 'created_at'); // Default sort
        $sortDirection = $request->input('sortDirection', 'desc'); // Default direction

        $query = Member::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('member_code', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $allowedSorts = ['name', 'subscription_end_date', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $members = $query->paginate(10);

        return view('members.index', compact('members', 'search', 'sortBy', 'sortDirection'));
    }

    /**
     * Menampilkan form untuk membuat member baru.
     */
    public function create()
    {
        // Hanya menampilkan halaman view form
        return view('members.create');
    }

    /**
     * Menyimpan member baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|numeric|unique:members,phone',
            'address' => 'nullable|string',
        ]);

        // 2. Generate Kode Member Unik
        // Format: MBR-YYMMDD-XXXX (4 digit acak)
        $today = Carbon::now()->format('ymd');
        $randomNumber = mt_rand(1000, 9999);
        $memberCode = 'MBR-' . $today . '-' . $randomNumber;

        // 3. Simpan data ke database
        Member::create([
            'member_code' => $memberCode,
            'name' => $validatedData['name'],
            'phone' => $validatedData['phone'],
            'address' => $validatedData['address'],
            'join_date' => Carbon::now(),
            'status' => 'active', // Default status saat pertama kali mendaftar
        ]);

        // 4. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('members.index')
            ->with('success', 'Member baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail spesifik dari seorang member.
     */
    public function show(Member $member)
    {
        // Untuk saat ini kita tidak menggunakan halaman detail
        return redirect()->route('members.index');
    }

    /**
     * Menampilkan form untuk mengedit data member.
     */
    public function edit(Member $member)
    {
        // Mengirim data member yang spesifik ke view 'members.edit'
        return view('members.edit', compact('member'));
    }

    /**
     * Memperbarui data member di database.
     */
    public function update(Request $request, Member $member)
    {
        // 1. Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            // Pastikan nomor telepon unik, kecuali untuk member ini sendiri
            'phone' => ['nullable', 'numeric', Rule::unique('members')->ignore($member->id)],
            'address' => 'nullable|string',
        ]);

        // 2. Update data di database
        $member->update($validatedData);

        // 3. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('members.index')
            ->with('success', 'Data member berhasil diperbarui.');
    }

    /**
     * Menghapus data member dari database.
     */
    public function destroy(Member $member)
    {
        // Hapus data dari database
        $member->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('members.index')
            ->with('success', 'Data member berhasil dihapus.');
    }
}
