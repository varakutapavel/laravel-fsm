<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Modules\Invoice\Application\UseCases\ApproveInvoice;
use App\Modules\Invoice\Application\UseCases\RejectInvoice;

final class InvoiceApprovalController extends Controller
{
    public function __construct(
        private readonly ApproveInvoice $approveInvoice,
        private readonly RejectInvoice $rejectInvoice,
    ) {}

    public function approve(Invoice $invoice): InvoiceResource
    {
        $invoice = $this->approveInvoice->execute($invoice);
        return InvoiceResource::make($invoice);
    }

    public function reject(Invoice $invoice): InvoiceResource
    {
        $invoice = $this->rejectInvoice->execute($invoice);
        return InvoiceResource::make($invoice);
    }

}
