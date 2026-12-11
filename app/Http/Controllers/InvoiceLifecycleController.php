<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Modules\Invoice\Application\UseCases\CancelInvoice;
use App\Modules\Invoice\Application\UseCases\ReturnInvoiceToDraft;

final class InvoiceLifecycleController extends Controller
{
    public function __construct(
        private readonly CancelInvoice $cancelInvoice,
        private readonly ReturnInvoiceToDraft $returnInvoiceToDraft,
    )
    {}

    public function cancelInvoice(Invoice $invoice): InvoiceResource
    {
        $invoice = $this->cancelInvoice->execute($invoice);
        return InvoiceResource::make($invoice);
    }

    public function returnInvoiceToDraft(Invoice $invoice): InvoiceResource
    {
        $invoice = $this->returnInvoiceToDraft->execute($invoice);
        return InvoiceResource::make($invoice);
    }

}
