<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\CustomerOrder;
use App\Models\BuyNowOrder;
use Illuminate\Http\Request;
use App\Mail\CustomerFormOrderMail;
use Illuminate\Support\Facades\Mail;

class CustomerOrderController extends Controller
{
    /**
     * Display a listing of customer orders
     */
    public function index(Request $request)
    {
         $query = CustomerOrder::with(['customer','items']);

        //  Order Number
        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        //  Date From
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        //  Date To
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

    

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('admin.web.customer-orders.index', compact('orders'));
    }

    public function show(CustomerOrder $customerOrder)
    {
        $customerOrder->load(['customer','address','items']);
        return view('admin.web.customer-orders.show', compact('customerOrder'));
    }
     
    public function buyNowOrder(Request $request)
    {
        $orders = BuyNowOrder::with('product')->latest()->paginate(10);

       return view('admin.web.customer-form-orders.index', compact('orders'));
    }
}
