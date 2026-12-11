<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Modules\Invoice\Application\UseCases\ReturnInvoiceToPending;
use App\Modules\Invoice\Application\UseCases\SubmitInvoiceForApproval;

final class InvoiceSubmissionController extends Controller
{
    public function __construct(
        private readonly SubmitInvoiceForApproval $submitInvoiceForApproval,
        private readonly ReturnInvoiceToPending $returnInvoiceToPending,
    ){}
    public function SubmitInvoiceForApproval(Invoice $invoice): InvoiceResource
    {
        $invoice = $this->submitInvoiceForApproval->execute($invoice);
        return InvoiceResource::make($invoice);

    }

    public function ReturnInvoiceToPending(Invoice $invoice): InvoiceResource
    {
        $invoice = $this->returnInvoiceToPending->execute($invoice);
        return InvoiceResource::make($invoice);
    }
}
