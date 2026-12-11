<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Modules\Invoice\Application\UseCases\MoveInvoiceToAwaitingPayment;
use App\Modules\Invoice\Application\UseCases\PayInvoice;

final class InvoicePaymentController extends Controller
{
    public function __construct(
        private readonly MoveInvoiceToAwaitingPayment $moveInvoiceToAwaitingPayment,
        private readonly PayInvoice $payInvoice,
    )
    {}

    public function MoveInvoiceToAwaitingPayment(Invoice $invoice): InvoiceResource
    {
        $this->moveInvoiceToAwaitingPayment->execute($invoice);
        return InvoiceResource::make($invoice);
    }

    public function pay(Invoice $invoice): InvoiceResource
    {
        $this->payInvoice->execute($invoice);
        return InvoiceResource::make($invoice);
    }

}
