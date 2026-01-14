<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\Registration;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketService
{
    /**
     * Generate unique ticket number
     */
    public function generateTicketNumber(): string
    {
        do {
            $ticketNumber = 'TKT-' . strtoupper(Str::random(10));
        } while (Ticket::where('ticket_number', $ticketNumber)->exists());

        return $ticketNumber;
    }

    /**
     * Generate QR code and save to storage
     */
    public function generateQRCode(string $data, string $filename): string
    {
        // Use SVG format which doesn't require imagick
        $qrCode = QrCode::format('svg')
            ->size(300)
            ->generate($data);

        $path = 'qrcodes/' . $filename . '.svg';
        Storage::disk('public')->put($path, $qrCode);

        return $path;
    }

    /**
     * Create ticket for registration
     */
    public function createTicket(Registration $registration): Ticket
    {
        $ticketNumber = $this->generateTicketNumber();
        
        // QR code data contains ticket number for validation
        $qrCodePath = $this->generateQRCode($ticketNumber, $ticketNumber);

        return Ticket::create([
            'registration_id' => $registration->id,
            'ticket_number' => $ticketNumber,
            'qr_code_path' => $qrCodePath,
            'status' => 'active',
        ]);
    }
}
