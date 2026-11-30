<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use App\Support\Format;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        Invoice::markLate();

        $user = $request->user();

        return match ($user->role) {
            'admin' => $this->admin(),
            'pengelola' => $this->pengelola(),
            default => $this->penghuni($user),
        };
    }

    private function admin()
    {
        $m = now()->month;
        $y = now()->year;

        $thisMonth = Invoice::where('month', $m)->where('year', $y);

        $monthly = Payment::where('status', 'diterima')->whereYear('paid_at', $y)->get()
            ->groupBy(fn ($p) => $p->paid_at->month)->map(fn ($g) => (int) $g->sum('amount'));

        $labels = [];
        $values = [];
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = substr(Format::month($i), 0, 3);
            $values[] = $monthly[$i] ?? 0;
        }

        return view('dashboard.admin', [
            'totalProperties' => Property::count(),
            'totalRooms' => Room::count(),
            'occupied' => Room::where('status', 'terisi')->count(),
            'vacant' => Room::where('status', 'kosong')->count(),
            'activeTenants' => Lease::aktif()->distinct('user_id')->count('user_id'),
            'billedThisMonth' => (clone $thisMonth)->sum('amount'),
            'receivedThisMonth' => (clone $thisMonth)->where('status', 'lunas')->sum('amount'),
            'unpaidTotal' => Invoice::whereIn('status', ['belum_dibayar', 'terlambat', 'menunggu_verifikasi'])->sum('amount'),
            'recentPayments' => Payment::with('user', 'invoice')->latest()->take(6)->get(),
            'dueSoon' => Invoice::with('lease.user', 'lease.room')
                ->whereIn('status', ['belum_dibayar', 'terlambat'])
                ->whereDate('due_date', '<=', now()->addDays(7))
                ->orderBy('due_date')->take(6)->get(),
            'chartLabels' => $labels,
            'chartValues' => $values,
        ]);
    }

    private function pengelola()
    {
        return view('dashboard.pengelola', [
            'totalRooms' => Room::count(),
            'occupied' => Room::where('status', 'terisi')->count(),
            'vacant' => Room::where('status', 'kosong')->count(),
            'totalTenants' => User::where('role', 'penghuni')->count(),
            'unpaidInvoices' => Invoice::whereIn('status', ['belum_dibayar', 'terlambat'])->count(),
            'pendingPayments' => Payment::where('status', 'menunggu')->count(),
            'latestTenants' => User::where('role', 'penghuni')->with('activeLease.room.property')->latest()->take(6)->get(),
            'pending' => Payment::with('user', 'invoice')->where('status', 'menunggu')->latest()->take(5)->get(),
        ]);
    }

    private function penghuni(User $user)
    {
        $lease = $user->activeLease()->with('room.property')->first();

        $invoices = Invoice::whereHas('lease', fn ($q) => $q->where('user_id', $user->id));

        return view('dashboard.penghuni', [
            'lease' => $lease,
            'currentInvoice' => (clone $invoices)->where('month', now()->month)->where('year', now()->year)->first(),
            'nextUnpaid' => (clone $invoices)->whereIn('status', Invoice::UNPAID)->orderBy('due_date')->first(),
            'history' => Payment::with('invoice')->where('user_id', $user->id)->latest()->take(5)->get(),
        ]);
    }
}
