<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class TicketAlreadyClosedException extends Exception
{
    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage() ?: 'Tiket sudah ditutup dan tidak dapat diubah statusnya.'
        ], 409);
    }
}