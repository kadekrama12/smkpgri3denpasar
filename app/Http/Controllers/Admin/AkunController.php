<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AkunRequest;
use App\Models\User;
use App\Support\ListFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    /**
     * Daftar akun admin & osis.
     */
    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'name',
                'username',
                'email',
            ],

            'sort' => [
                'az' => ['name', 'asc'],
                'za' => ['name', 'desc'],
                'terbaru' => ['created_at', 'desc'],
                'terlama' => ['created_at', 'asc'],
            ],

            'date' => 'created_at',

            'status' => 'is_active',

            'categoryColumn' => 'role',

            'category' => [
                User::ROLE_SUPERADMIN => User::ROLE_SUPERADMIN,
                User::ROLE_ADMIN => User::ROLE_ADMIN,
                User::ROLE_OSIS => User::ROLE_OSIS,
            ],
        ]);

        $items = $filter->apply(
                User::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.akun.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
                'daftarPeran' => User::daftarPeran(),
            ]
        );
    }

    public function create()
    {
        return view(
            'admin.akun.create',
            [
                'item' => new User(),
                'daftarPeran' => User::daftarPeran(),
            ]
        );
    }

    public function store(AkunRequest $request)
    {
        $validated = $request->validated();

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $validated['is_active'] =
            $request->boolean('is_active');

        User::create($validated);

        return redirect()
            ->route('admin.akun.index')
            ->with(
                'success',
                'Akun berhasil ditambahkan.'
            );
    }

    public function edit(User $akun)
    {
        return view(
            'admin.akun.edit',
            [
                'item' => $akun,
                'daftarPeran' => User::daftarPeran(),
            ]
        );
    }

    public function update(
        AkunRequest $request,
        User $akun
    ) {
        $validated = $request->validated();

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] =
                Hash::make($validated['password']);
        }

        $validated['is_active'] =
            $request->boolean('is_active');

        /*
         | Jangan sampai akun sendiri dinonaktifkan
         | atau kehilangan peran superadmin.
         */
        if ($akun->id === auth()->id()) {
            $validated['is_active'] = true;

            $validated['role'] =
                User::ROLE_SUPERADMIN;
        }

        $akun->update($validated);

        return redirect()
            ->route('admin.akun.index')
            ->with(
                'success',
                'Akun berhasil diperbarui.'
            );
    }

    public function destroy(User $akun)
    {
        if ($akun->id === auth()->id()) {
            return back()->with(
                'error',
                'Akun sendiri tidak bisa dihapus.'
            );
        }

        $akun->delete();

        return back()->with(
            'success',
            'Akun berhasil dihapus.'
        );
    }
}
