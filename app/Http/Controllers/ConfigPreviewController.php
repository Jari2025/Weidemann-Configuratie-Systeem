<?php

namespace App\Http\Controllers;

use App\Imports\CatalogImport;
use App\Models\Machine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ConfigPreviewController extends Controller
{
    public function index(Request $request)
    {
        $machines = Machine::orderBy('model_name')->get();
        $selectedMachine = null;
        $groupedOptions = collect();
        $attachments = collect();

        if ($request->filled('article')) {
            $selectedMachine = Machine::with('options')
                ->where('article_number', trim($request->query('article')))
                ->first();

            if ($selectedMachine) {
                [$attachmentItems, $factoryOptions] = $selectedMachine->options
                    ->partition(fn ($option) => $option->is_attachment);

                $groupedOptions = $factoryOptions->groupBy('category');
                $attachments = $attachmentItems;
            }
        }

        return view('configurator.preview', compact(
            'machines',
            'selectedMachine',
            'groupedOptions',
            'attachments'
        ));
    }

    public function import(Request $request)
    {
        $request->validate([
            'spreadsheet' => ['required', 'file', 'mimes:xlsx,xls'],
        ]);

        DB::transaction(function () use ($request) {
            Excel::import(new CatalogImport(), $request->file('spreadsheet'));
        });

        return back()->with('success', 'Spreadsheet imported successfully!');
    }
}
