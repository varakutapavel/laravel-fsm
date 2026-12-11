<?php
declare(strict_types=1);

namespace Feature\Modules\Invoice\Application\UseCases;

use App\Enums\InvoiceStatesEnum;
use App\Models\Invoice;
use App\Models\User;
use App\Modules\Invoice\Application\UseCases\ReturnInvoiceToPending;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ReturnInvoiceToPendingTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_moves_draft_invoice_to_pending(): void
    {
        $user = User::factory()->create();
        $invoice = new Invoice();
        $invoice->user_id = $user->id;
        $invoice->invoice_number = fake()->bothify('### - ???');
        $invoice->status = InvoiceStatesEnum::DRAFT;
        $invoice->save();

        $useCase = app(ReturnInvoiceToPending::class);
        $result = $useCase->execute($invoice);

        self::assertSame(InvoiceStatesEnum::PENDING, $result->status);
        self::assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => InvoiceStatesEnum::PENDING->value,
        ]);
    }

}
