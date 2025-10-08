<?php

namespace App\Exports;

use App\Models\Attend;
use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class FestivalExport implements FromCollection, WithHeadings, WithMapping
{
    protected $date;
    protected $type;

    function __construct($date, $type) {
        $this->date = $date;
        $this->type = $type;
    }

    public function collection()
    {
        return Attend::leftJoin('members', 'members.id', '=', 'attends.member_id')
            ->where('members.type', $this->type)
            ->whereDate('attends.created_at', $this->date)
            ->select(
                'members.name',
                'members.email',
                'members.mobile',
                'members.city',
                'members.qrcode',
                'members.source',
                'attends.created_at'
            )
            ->get();
    }

    public function map($visitor): array
    {
        return [
            $visitor->name,
            $visitor->email,
            $visitor->mobile,
            $visitor->city,
            $visitor->qrcode,
            $visitor->source,
            Carbon::parse($visitor->created_at)->format('Y-m-d'), // التاريخ
            Carbon::parse($visitor->created_at)->format('h:i A'), // الوقت بصيغة 12 ساعة
        ];
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Mobile',
            'City',
            'Qrcode',
            'Source',
            'Date',
            'Time',
        ];
    }
}
