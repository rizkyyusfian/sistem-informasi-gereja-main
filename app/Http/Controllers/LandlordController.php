<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Tenant;
use Carbon\Carbon;
use Artisan;
use Auth;

class LandlordController extends Controller
{

    public function index()
    {
        return view('landlord.index');
    }

    public function dashboards()
    {
        abort_unless(Auth::user()->role === 'superadmin', 403);
        return view('landlord.dashboards');
    }

    public function tenant()
    {
        abort_unless(Auth::user()->role === 'superadmin', 403);
        $data = Tenant::with('user')->get();
        return view('landlord.tenant', compact("data"));
    }

    public function deletetenant(Request $request)
    {
        abort(403, 'Operasi ini dinonaktifkan pada demo.');
    }

    public function user()
    {
        abort_unless(Auth::user()->role === 'superadmin', 403);
        $data = User::where('role', 'tenant')->get();
        return view('landlord.user', compact("data"));
    }

    public function deleteuser(Request $request)
    {
        abort(403, 'Operasi ini dinonaktifkan pada demo.');
    }

    public function daftargereja()
    {
        $id = Auth::user()->id;
        $cekTenant = Tenant::where('user_id', $id)->first();
        $role = Auth::user()->role;
        return view('landlord.pendaftarangereja', compact('cekTenant', 'role'));
    }

    public function simpandaftargereja(Request $request)
    {
        abort(403, 'Operasi ini dinonaktifkan pada demo.');
    }

}