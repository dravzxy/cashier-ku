<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_member' => 'required|string',
            'no_telepon' => 'required|unique:members',
            'alamat' => 'required|string',
            'email' => 'nullable|email',
        ]);

        Member::create($validated);

        return redirect()->route('admin.members.index')->with('success', 'Member berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nama_member' => 'required|string',
            'no_telepon' => 'required|unique:members,no_telepon,' . $member->id,
            'alamat' => 'required|string',
            'email' => 'nullable|email',
        ]);

        $member->update($validated);

        return redirect()->route('admin.members.index')->with('success', 'Member berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('admin.members.index')->with('success', 'Member berhasil dihapus.');
    }

    public function searchByPhone(Request $request)
    {
        $phone = $request->get('phone');
        $member = Member::where('no_telepon', $phone)->first();

        return response()->json($member);
    }

    public function createFromKasir(Request $request)
    {
        $validated = $request->validate([
            'nama_member' => 'required|string',
            'no_telepon' => 'required|unique:members',
            'alamat' => 'required|string',
        ]);

        $member = Member::create($validated);

        return response()->json($member);
    }
}