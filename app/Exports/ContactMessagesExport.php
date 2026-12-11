<?php

namespace App\Exports;

use App\Models\ContactMessage;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ContactMessagesExport implements FromQuery, WithHeadings
{
    protected array $ids;

    public function __construct(array $ids = [])
    {
        $this->ids = $ids;
    }

    public function query()
    {
        $query = ContactMessage::query();
        if (!empty($this->ids)) {
            $query->whereIn('id', $this->ids);
        }
        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'Subject',
            'Message',
            'Status',
            'Created At',
        ];
    }
}
