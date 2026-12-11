<?php
declare(strict_types=1);

namespace App\Modules\Invoice\Application\UseCases;

use App\Enums\InvoiceStatesEnum;
use App\Models\Invoice;

final class ReturnInvoiceToPending
{
    public function execute(Invoice $invoice): Invoice
    {
        $invoice->takeState()->pending();
        return $invoice->refresh();
    }
}
