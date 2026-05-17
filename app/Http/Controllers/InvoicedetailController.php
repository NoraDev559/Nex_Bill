<?php

namespace App\Http\Controllers;

use App\Models\invoices;
use App\Models\InvoiceDetail;
// use App\Models\invoices_Details;
use App\Models\invoice_attachments;
use Illuminate\Http\Request;
use App\Models\sections;
use Illuminate\Support\Facades\Storage;

class InvoicedetailController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(InvoiceDetail $invoicedetail)
    {
        $invoices = invoices::where('id', $id)->first();
    return view('invoices.status_update', compact('invoices'));
    }

    public function edit($id)
    {
        $invoices = invoices::where('id', $id)->first();
        $details  = InvoiceDetail::where('id_Invoice', $id)->get();
        $attachments = invoice_attachments::where('invoice_id', $id)->get();

        return view('invoices.details_invoice', compact('invoices', 'details', 'attachments'));
    
    }

    public function update(Request $request, InvoiceDetail $invoicedetail)
    {
        //
    }

    public function destroy(Request $request)
    {
        $invoices = invoice_attachments::findOrFail($request->id_file);
        $invoices->delete();
        
        Storage::disk('public_uploads')->delete($request->invoice_number.'/'.$request->file_name);
        
        session()->flash('delete', 'تم حذف المرفق بنجاح');
        return back();
    }

    public function get_file($invoice_number, $file_name)
    {
        $path = Storage::disk('public_uploads')->path($invoice_number.'/'.$file_name);
        return response()->download($path);
    }

    public function open_file($invoice_number, $file_name)
    {
        $path = Storage::disk('public_uploads')->path($invoice_number.'/'.$file_name);
        return response()->file($path);
    }
}