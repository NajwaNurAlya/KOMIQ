<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::all();
        return view('admin.coupon.index', compact('coupons'));
    }

    public function store(Request $request){

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupon,code',
            'description' => 'nullable|string|max:255',
            'discount' => 'required|numeric|min:0|max:100',
            'expires_at' => 'nullable|date',
        ]);

        Coupon::create($validated);

        return redirect()->route('admin.coupon.index')->with('success', 'Coupon berhasil ditambahkan.');

    }

    public function update(Request $request, Coupon $coupon){

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupon,code,' . $coupon->id,
            'description' => 'nullable|string|max:255',
            'discount' => 'nullable|numeric|min:0|max:100',
            'expires_at' => 'nullable|date',
        ]);

        $coupon->update($validated);

        return redirect()->route('admin.coupon.index')->with('success', 'Coupon berhasil diperbarui.');

    }

    public function destroy(Request $request, Coupon $coupon)
    {
        $coupon->delete();

        return redirect()->route('admin.coupon.index')->with('success', 'Coupon berhasil dihapus.');
    }

 
}
