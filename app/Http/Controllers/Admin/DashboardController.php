<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Contact;
use App\Models\Review;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class DashboardController extends Controller
{
    public function index() {
        
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalSubcategories = Subcategory::count();
        $totalBrands = Brand::count();
        $totalAllUsers = User::count();
        $totalUser = User::where('role_as', '0')->count();
        $totalAdmin = User::where('role_as', '1')->count();
        $totalReviews = Review::count();
        $totalContacts = Contact::count();

        // Sales data
        $todayDate = Carbon::now()->format('d-m-Y');
        $thisMonth = Carbon::now()->format('m');
        $thisYear = Carbon::now()->format('Y');

        // Total sales (total price) for different periods
        $totalSales = Order::sum('total_price');
        $todaySales = Order::whereDate('created_at', $todayDate)->sum('total_price');
        $thisMonthSales = Order::whereMonth('created_at', $thisMonth)->sum('total_price');
        $thisYearSales = Order::whereYear('created_at', $thisYear)->sum('total_price');

        // Sales data for charting by year and month
        $salesByYear = Order::selectRaw('YEAR(created_at) as year, SUM(total_price) as total_sales')
                            ->groupBy('year')
                            ->orderBy('year')
                            ->get();

        $salesByMonth = Order::selectRaw('MONTH(created_at) as month, SUM(total_price) as total_sales')
                             ->whereYear('created_at', $thisYear)
                             ->groupBy('month')
                             ->orderBy('month')
                             ->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalCategories', 'totalSubcategories', 'totalBrands', 'totalAllUsers',
            'totalReviews', 'totalContacts', 'totalUser', 'totalAdmin', 'totalSales', 'todaySales',
            'thisMonthSales', 'thisYearSales', 'salesByYear', 'salesByMonth'
        ));
    }


    public function profileShow(){
        return view('admin.profile');
    }

    public function edit()
    {
        return view('admin.edit-profile');
    }

    public function updateUserDetails(Request $request)
    {
        $request->validate([
            'username' => ['required','string'],
            'phone' => ['required','digits:10'],
            'pin_code' => ['required','digits:6'],
            'address' => ['required','string','max:499'],
        ]);

        $user = User::findOrFail(Auth::user()->id);
        $user->update([
            'name' => $request->username,

        ]);
        $user->userDetail()->updateOrCreate(
            [
                'user_id'=> $user->id,
            ],
            [
                'phone' => $request->phone,
                'pincode' => $request->pin_code,
                'address' => $request->address,
            ]
        );

        // dd($request->pin_code);

        return redirect('admin/profile')->with('message','User Profile Updated');
    }

    public function passwordCreate(){
        return view('admin.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required','string','min:8'],

            'password' => ['required', 'string', 'min:8', 'confirmed']
        ]);

        $currentPasswordStatus = Hash::check($request->current_password, auth()->user()->password);
        if($currentPasswordStatus){

            User::findOrFail(Auth::user()->id)->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect('profile')->with('message','Password Updated Successfully');

        }else{

            return redirect()->back()->with('error','Current Password does not match with Old Password');
        }
    }
}
