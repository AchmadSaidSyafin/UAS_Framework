<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Khusus Admin: mengelola akun Pengelola. */
class StaffController extends Controller
{
    public function index(Request $request)
    {
        $staff = User::where('role', 'pengelola')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")))
            ->latest()->paginate(10)->withQueryString();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.form', ['staff' => new User]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + ['password' => ['required', 'string', 'min:8']]);

        User::create($data + ['role' => 'pengelola']);

        return redirect()->route('staff.index')->with('success', 'Akun pengelola berhasil dibuat.');
    }

    public function edit(User $staff)
    {
        return view('staff.form', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        $data = $request->validate($this->rules($staff) + ['password' => ['nullable', 'string', 'min:8']]);
        $data['is_active'] = $request->boolean('is_active');

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $staff->update($data);

        return redirect()->route('staff.index')->with('success', 'Akun pengelola berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        if ($staff->payments()->exists()) {
            return back()->with('error', 'Akun tidak dapat dihapus. Nonaktifkan akun melalui menu Edit.');
        }

        $staff->delete();

        return back()->with('success', 'Akun pengelola berhasil dihapus.');
    }

    private function rules(?User $staff = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($staff?->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'in:laki-laki,perempuan'],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }
}
