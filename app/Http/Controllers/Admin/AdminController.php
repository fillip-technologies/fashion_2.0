<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function admin()
    {
        return view('admin.login.signin');
    }

    public function userList(){
        $users = User::where('role','!=','admin')->get();
        $recentUsers = User::where('role','!=','admin')->latest()->take(5)->get();
        return view('admin.listings.userlist',compact('users', 'recentUsers'));
    }

public function deleteUser($id)
{
    $user = User::findOrFail($id);

    if ($user->delete()) {
        return back()->with('success', 'User Deleted Successfully');
    }
    return back()->with('error', 'Something went wrong');
}

    public function admin_login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);


        if (Auth::guard('admin')->attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }
        return back()->with('error', 'Invalid credentials.');
    }

    public function logout()
    {
        Auth::guard('admin')->logout();

        return redirect('/admin/log');
    }

    public function dashboard()
    {
        $currentYear = now()->year;

        $monthlyData = \App\Models\Order::where('status', '!=', 'cancelled')
            ->whereYear('created_at', $currentYear)
            ->selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $monthlyRevenue = [];
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        for ($m = 1; $m <= 12; $m++) {
            $monthlyRevenue[] = round($monthlyData[$m] ?? 0, 2);
        }

        $monthlyRevenueJson = json_encode($monthlyRevenue);
        $monthNamesJson = json_encode($monthNames);

        $totalRevenue = \App\Models\Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $activeOrdersCount = \App\Models\Order::where('status', '!=', 'cancelled')->count();
        $totalOrdersCount = \App\Models\Order::count();
        $totalProductsCount = \App\Models\Product::count();
        $recentOrders = \App\Models\Order::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'monthlyRevenue',
            'monthNames',
            'monthlyRevenueJson',
            'monthNamesJson',
            'totalRevenue',
            'activeOrdersCount',
            'totalOrdersCount',
            'totalProductsCount',
            'recentOrders'
        ));
    }
}
