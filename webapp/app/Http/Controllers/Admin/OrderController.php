<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function list(Request $request)
    {
        if ($request->ajax() && $request->draw) {
            $data = Order::with('user')->orderBy('id', 'desc')->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('user', function ($row) {
                    return $row->first_name . ' ' . $row->last_name;
                })
                ->addColumn('email', function ($row) {
                    return $row->email;
                })
                ->addColumn('amount', function ($row) {
                    return '$' . number_format($row->total_amount, 2);
                })
                ->addColumn('payment', function ($row) {
                    return ucfirst(str_replace('_', ' ', $row->payment_method));
                })
                ->addColumn('date', function ($row) {
                    return $row->created_at->format('d M Y');
                })
                ->addColumn('action', function ($row) {
                    return '<a href="' . url('admin/orders/view/' . $row->id) . '" class="btn btn-sm btn-primary">View</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.orders.list');
    }

    public function showOrderDetail($id)
    {
        $order = Order::with(['items.product', 'user'])->findOrFail($id);
        return view('admin.orders.view', compact('order'));
    }

    public function generateInvoice($id)
    {
        $order = Order::with(['items.product', 'user'])->findOrFail($id);

        //return view('pdf.invoice', compact('order'));
        $pdf = Pdf::loadView('pdf.invoice', compact('order'));

        //return $pdf->download('invoice-'.$order->id.'.pdf');
        // Alternatively, use stream() to preview in browser:
         return $pdf->stream('invoice-'.$order->id.'.pdf');
    }

}
