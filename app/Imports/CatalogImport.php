<?php

namespace App\Imports;

use App\Models\Machine;
use App\Models\Option;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Import;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CatalogImport implements Import, WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            0 => new MachinesSheetImport(),
            1 => new OptionsSheetImport(),
            2 => new AttachmentsSheetImport(),
        ];
    }
}

class MachinesSheetImport implements Import, ToCollection, WithHeadingRow
{
    public function collection(Collection $rows): void
    {
        $now = now();
        $data = [];

        foreach ($rows as $row) {
            if (empty($row['art_nr'])) {
                continue;
            }

            $data[] = [
                'article_number' => trim((string) $row['art_nr']),
                'model_name'     => trim((string) $row['typ']),
                'base_price'     => (float) ($row['preis_pl'] ?? 0),
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }

        if (! empty($data)) {
            Machine::upsert($data, ['article_number'], ['model_name', 'base_price', 'updated_at']);
        }
    }
}

class OptionsSheetImport implements Import, ToCollection, WithHeadingRow
{
    public function collection(Collection $rows): void
    {
        $now = now();
        $machinesByArticle = Machine::pluck('id', 'article_number')->all();

        $optionsMap = [];
        $pivotPairs = [];

        foreach ($rows as $row) {
            $artNr         = trim((string) ($row['art_nr'] ?? ''));
            $articleNumber = trim((string) ($row['merkmal'] ?? ''));

            if ($artNr === '' || $articleNumber === '' || ! isset($machinesByArticle[$artNr])) {
                continue;
            }

            $rawPrice   = trim((string) ($row['preis_pl'] ?? '0'));
            $isStandard = strtolower($rawPrice) === 'standard'
                || strtolower(trim((string) ($row['zuordnung_std_opt'] ?? ''))) === 'standard';

            $optionsMap[$articleNumber] = [
                'article_number' => $articleNumber,
                'is_attachment'  => false,
                'category'       => $row['kategorie'] ?? null,
                'name'           => $row['designation_en'] ?? $row['bezeichnung_de'] ?? $articleNumber,
                'price'          => $isStandard ? 0 : (float) $rawPrice,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];

            $pivotPairs[] = [
                'machine_id'     => $machinesByArticle[$artNr],
                'article_number' => $articleNumber,
                'is_standard'    => $isStandard,
            ];
        }

        foreach (array_chunk(array_values($optionsMap), 500) as $chunk) {
            Option::upsert($chunk, ['article_number'], ['is_attachment', 'category', 'name', 'price', 'updated_at']);
        }

        $optionsByArticle = Option::pluck('id', 'article_number')->all();
        $pivotRows = [];

        foreach ($pivotPairs as $pair) {
            if (! isset($optionsByArticle[$pair['article_number']])) {
                continue;
            }

            $pivotRows[] = [
                'machine_id'  => $pair['machine_id'],
                'option_id'   => $optionsByArticle[$pair['article_number']],
                'is_standard' => $pair['is_standard'],
            ];
        }

        foreach (array_chunk($pivotRows, 500) as $chunk) {
            DB::table('machine_option')->upsert($chunk, ['machine_id', 'option_id'], ['is_standard']);
        }
    }
}

class AttachmentsSheetImport implements Import, ToCollection, WithHeadingRow
{
    public function collection(Collection $rows): void
    {
        $now            = now();
        $machineIds     = Machine::pluck('id')->all();
        $attachmentsMap = [];

        foreach ($rows as $row) {
            $articleNumber = trim((string) ($row['materialnummer'] ?? ''));

            if ($articleNumber === '') {
                continue;
            }

            $attachmentsMap[$articleNumber] = [
                'article_number' => $articleNumber,
                'is_attachment'  => true,
                'category'       => 'Attachment',
                'name'           => $row['material_bez_en'] ?? $row['material_bez'] ?? $articleNumber,
                'price'          => (float) ($row['preis_pl'] ?? 0),
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }

        foreach (array_chunk(array_values($attachmentsMap), 500) as $chunk) {
            Option::upsert($chunk, ['article_number'], ['is_attachment', 'category', 'name', 'price', 'updated_at']);
        }

        $attachmentIds = Option::whereIn('article_number', array_keys($attachmentsMap))->pluck('id')->all();
        $pivotRows = [];

        foreach ($machineIds as $machineId) {
            foreach ($attachmentIds as $optionId) {
                $pivotRows[] = [
                    'machine_id'  => $machineId,
                    'option_id'   => $optionId,
                    'is_standard' => false,
                ];
            }
        }

        foreach (array_chunk($pivotRows, 500) as $chunk) {
            DB::table('machine_option')->upsert($chunk, ['machine_id', 'option_id'], ['is_standard']);
        }
    }
}
