<?php

namespace App\Exports;

use App\Models\Registration;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RegistrationsExport implements FromQuery, WithHeadings, WithMapping
{
    protected array $ids;

    public function __construct(array $ids = [])
    {
        $this->ids = $ids;
    }

    public function query()
    {
        $query = Registration::query()->with('event');
        if (!empty($this->ids)) {
            $query->whereIn('id', $this->ids);
        }
        return $query;
    }

    public function headings(): array
    {
        return [
            'Registration Code',
            'Event',
            'Name',
            'Email',
            'Phone',
            'Institution/Brand Name',
            'Category',
            'Position',
            'City',
            'Registration Type',
            'Booth Interest Qty',
            'Status',
            'Registered At',
        ];
    }

    public function map($registration): array
    {
        return [
            $registration->registration_code,
            $registration->event ? $registration->event->name : '',
            $registration->name,
            $registration->email,
            $registration->phone,
            $registration->institution ?? $registration->company_name,
            $registration->category,
            $registration->position,
            $registration->city,
            $registration->registration_type,
            $registration->booth_interest_qty,
            $registration->status,
            $registration->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
