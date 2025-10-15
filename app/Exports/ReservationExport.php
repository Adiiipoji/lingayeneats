<?php

namespace App\Exports;

use App\Models\Reservation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReservationExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Retrieve all reservations with related events.
     */
    public function collection()
    {
        return Reservation::with('service')->get(); // Ensure event relation is loaded
    }

    /**
     * Define the headings for the export file.
     */
    public function headings(): array
    {
        return [
            'Service Title',
            'Service Price',
            'Name',
            'Email',
            'Phone',
            'Date',
            'Time',
            'Status'
        ];
    }

    /**
     * Map the reservation data to match the headings.
     */
    public function map($reservation): array
    {
        return [
            $reservation->service ? $reservation->service->service_title : 'No Service Found',
            $reservation->service ? $reservation->service->price : 'No Price Found',
            $reservation->name,
            $reservation->email,
            $reservation->phone,
            $reservation->date,
            $reservation->time,
            $reservation->status
        ];
    }
}
