<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        if (Auth::user()->hasRole('سوبر أدمن') || Auth::user()->hasRole('owner')) {
            return $next($request);
        }

        $action = $request->route()->getActionMethod();
        $controller = class_basename($request->route()->getController());

        $permissionsMap = [
            'UserController' => [
                'index'   => 'قائمة المستخدمين',
                'show'    => 'قائمة المستخدمين',
                'create'  => 'اضافة مستخدم',
                'store'   => 'اضافة مستخدم',
                'edit'    => 'تعديل مستخدم',
                'update'  => 'تعديل مستخدم',
                'destroy' => 'حذف مستخدم',
            ],
            'InvoicesController' => [
                'index'           => 'قائمة الفواتير',
                'create'          => 'اضافة فاتورة',
                'store'           => 'اضافة فاتورة',
                'edit'            => 'تعديل الفاتورة',
                'update'          => 'تعديل الفاتورة',
                'show'            => 'تغير حالة الدفع',
                'Status_Update'   => 'تغير حالة الدفع',
                'Invoice_Paid'    => 'الفواتير المدفوعة',
                'Invoice_unPaid'  => 'الفواتير الغير مدفوعة',
                'Invoice_Partial' => 'الفواتير المدفوعة جزئيا',
                'Print_invoice'   => 'طباعةالفاتورة',
                'destroy'         => $request->id_page == 2 ? 'ارشفة الفاتورة' : 'حذف الفاتورة',
            ],
            'SectionsController' => [
                'index'   => 'الاقسام',
                'create'  => 'اضافة قسم',
                'store'   => 'اضافة قسم',
                'edit'    => 'تعديل قسم',
                'update'  => 'تعديل قسم',
                'destroy' => 'حذف قسم',
            ],
            'ProductController' => [
                'index'   => 'المنتجات',
                'create'  => 'اضافة منتج',
                'store'   => 'اضافة منتج',
                'edit'    => 'تعديل منتج',
                'update'  => 'تعديل منتج',
                'destroy' => 'حذف منتج',
            ],
            'RoleController' => [
                'index'   => 'صلاحيات المستخدمين',
                'show'    => 'عرض صلاحية',
                'create'  => 'اضافة صلاحية',
                'store'   => 'اضافة صلاحية',
                'edit'    => 'تعديل صلاحية',
                'update'  => 'تعديل صلاحية',
                'destroy' => 'حذف صلاحية',
            ],
            'InvoiceAttachmentsController' => [
                'create'  => 'اضافة مرفق',
                'store'   => 'اضافة مرفق',
                'destroy' => 'حذف المرفق',
            ],
            'InvoiceAchiveController' => [
                'index'   => 'ارشيف الفواتير',
                'update'  => 'تعديل الفاتورة',
                'destroy' => 'حذف الفاتورة',
            ],
            'InvoicedetailController' => [
                'edit'    => 'قائمة الفواتير',
                'show'    => 'قائمة الفواتير',
                'destroy' => 'حذف المرفق',
            ],
            'Invoices_Report' => [
                'index'           => 'تقرير الفواتير',
                'Search_invoices' => 'تقرير الفواتير',
            ],
        ];

        $permission = $permissionsMap[$controller][$action] ?? null;

        if ($permission && !Auth::user()->can($permission)) {
            abort(403, 'عذراً، لا تمتلك الصلاحية الكافية للقيام بهذا الإجراء.');
        }

        return $next($request);
    }
}