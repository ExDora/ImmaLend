<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "ImmaLend - Homepage";

        return view('admin.users.index', [
            'title' => $title
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "ImmaLend - Create User";

        return view('admin.users.create', [
            'title' => $title
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $title = "ImmaLend - Store User";

        return view('admin.users.store', [
            'title' => $title
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $title = "ImmaLend - Show User";

        return view('public.users.show', [
            'title' => $title
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "ImmaLend - Edit User";

        return view('admin.users.edit', [
            'title' => $title
        ]);
    }

    /**
     * Display the user profile page.
     */
    public function profile(Request $request)
    {
        $user = $request->user()->load('profile.schoolClass');

        // Admin punya halaman profil sederhana, user (student/teacher) punya data lengkap.
        if ($user->isAdmin()) {
            return view('admin.profile', [
                'title' => 'ImmaLend - Admin Profile',
                'user' => $user,
            ]);
        }

        return view('public.users.profile', [
            'title' => 'ImmaLend - User Profile',
            'user' => $user,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return "Melakukan perubahan data pengguna dengan ID: {$id}";
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return "Menghapus data pengguna dengan ID: {$id}";
    }
}
