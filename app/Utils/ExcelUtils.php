<?php

namespace App\Utils;

use App\Imports\ImportStrategy;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelUtils
{
    private array $data = [];
    public function excelTableToArray(string $filepath): self
    {
        $spreadsheet = IOFactory::load($filepath);
        $iterator = $spreadsheet->getActiveSheet()->getRowIterator();
        $header = [];
        $rows = [];

        foreach ($iterator as $i => $row) {
            if ($i === 1) {
                foreach ($row->getColumnIterator() as $char => $column) {
                    $header[$char] = strtolower(trim($column->getValue()));
                }
            }
            else {
                foreach ($row->getCellIterator() as $char => $cell) {
                    $title = $header[$char];
                    $value = trim($cell->getValue());

                    if ($title === 'img' || $title === 'image' || $title === 'images') {
                        try {
                            if ($url = $cell->getHyperlink()?->getUrl()) {
                                $value = $url;
                            }
                        }
                        catch (\Exception $e) {

                        }
                    }

                    $rows[$i - 2][$title] = $value;
                }
            }
        }

        $this->data = $rows;

        return $this;
    }

    public function import(ImportStrategy $strategy): void
    {
        foreach ($this->data as $row) {
            try {
                $strategy->handleRow($row);
                //Log::info('================================================');
            }
            catch (\Throwable $e) {
                Log::info("Ошибка при импорте: " . $e->getMessage());
                continue;
            }
        }

        Log::info("Импорт завершен");
    }
}
