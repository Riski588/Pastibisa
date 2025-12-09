<?php

namespace App\Exports;

use App\Models\Campaign;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CampaignExport implements FromCollection, WithHeadings, WithMapping
{
    // membuat property untuk no urutan data
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // memanggil data yg akan dimunculkan di exel
        // return Movie::limit(2)->get();
        return Campaign::all();
    }

    // menentukan header data (th)
    public function headings(): array
    {
        return ['No', 'Judul Campaign', 'Target', 'Major', 'Poster', 'Deskripsi'];
    }

    // menentukan isi data (td)
    public function map($campaign): array
    {
        return [
            // menambahkan sebanyak 1 setiap data dari $key = 0 diatas
            ++$this->key,
            $campaign->title,
            $campaign->target,
            $campaign->major,
            // asset() : link buat liat gambar
            asset('storage/') . "/" . $campaign->poster,
            $campaign->description
        ];
    }
}
