<?php

declare(strict_types=1);

namespace Modules\Invoices\UI\Http;

use Modules\Invoices\Application\UseCase\GetInvoice;
use Modules\Invoices\Application\UseCase\CreateInvoice;
use Modules\Invoices\Application\UseCase\SendInvoice;
use Illuminate\Http\JsonResponse;

final class InvoiceController
{
    public function show(string $id, GetInvoice $getInvoice): JsonResponse
    {
        return response()->json($getInvoice->execute($id));
    }

    public function create(Requests\CreateInvoiceRequest $request, CreateInvoice $createInvoice): JsonResponse
    {
        $id = $createInvoice->execute(
            $request->validated('customer_name'),
            $request->validated('customer_email'),
            $request->validated('lines')
        );

        return response()->json(['id' => $id], 201);
    }

    public function send(string $id, Requests\SendInvoiceRequest $request, SendInvoice $sendInvoice): JsonResponse
    {
        $sendInvoice->execute(
            $id,
            $request->validated('subject'),
            $request->validated('message')
        );

        return response()->json(['message' => 'Invoice sent successfully']);
    }
}
