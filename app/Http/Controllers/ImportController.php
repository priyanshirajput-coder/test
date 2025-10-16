<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use League\Csv\Reader;

class ImportController extends Controller
{
    public function preview(Request $request)
{
    $request->validate([
        'csv_file' => 'required|file|mimes:csv,txt',
    ]);

    $file = $request->file('csv_file');
    $path = $file->store('temp', 'public');

    try {
        $csv = Reader::createFromPath(storage_path("app/public/{$path}"), 'r');
        $csv->setHeaderOffset(0);
        $headers = $csv->getHeader();
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Invalid CSV file or format.',
            'message' => $e->getMessage(),
        ], 400);
    }

    return response()->json([
        'headers' => $headers,
        'temp_path' => $path,
        'temp_url' => asset('storage/' . $path),
    ]);
}


    public function process(Request $request)
    {
        dd($request->all());
        $mapping = $request->input('mapping'); // e.g., ['name' => 'Name', 'age' => 'Age']
        $path = storage_path('app/' . $request->input('csv_temp_path'));

        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0);
        $records = $csv->getRecords();

        foreach ($records as $record) {
            $data = [];
            foreach ($mapping as $dbColumn => $csvColumn) {
                $data[$dbColumn] = $record[$csvColumn] ?? null;
            }

            \DB::table('your_table_name')->insert($data);
        }

        return 'Import completed successfully.';
    }
}
