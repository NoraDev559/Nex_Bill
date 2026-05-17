<?php

namespace App\Http\Controllers;

use App\Models\invoice_attachments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\invoice_attachments;

class InvoiceAttachmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    
  public function store(Request $request)
{
    // 1. التحقق من صحة البيانات باستخدام $request مباشرة
    $request->validate([
        'file_name' => 'required|mimes:pdf,jpeg,png,jpg',
    ], [
        'file_name.required' => 'يرجى اختيار ملف أولاً',
        'file_name.mimes' => 'صيغة المرفق يجب ان تكون pdf, jpeg , png , jpg',
    ]);

    // 2. معالجة الملف
    if ($request->hasFile('file_name')) {
        
        $image = $request->file('file_name');
        $file_name = $image->getClientOriginalName();
        $invoice_number = $request->invoice_number;

        // 3. حفظ البيانات في قاعدة البيانات
        $attachments = new invoice_attachments();
        $attachments->file_name = $file_name;
        $attachments->invoice_number = $invoice_number;
        $attachments->invoice_id = $request->invoice_id;
        $attachments->Created_by = \Illuminate\Support\Facades\Auth::user()->name;
        $attachments->save();

        // 4. نقل الملف إلى المجلد المخصص
        $image->move(public_path('Attachments/' . $invoice_number), $file_name);
        
        session()->flash('Add', 'تم اضافة المرفق بنجاح');
    }

    return back();
}

    /**
     * Display the specified resource.
     */
    public function show(invoice_attachments $invoice_attachments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(invoice_attachments $invoice_attachments)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, invoice_attachments $invoice_attachments)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(invoice_attachments $invoice_attachments)
    {
        //
    }
}
