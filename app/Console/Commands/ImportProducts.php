<?php

namespace App\Console\Commands;

use App\Dto\Products\ServiceCenterProductDto;
use App\Imports\CarsImportStrategy;
use App\Services\ServiceCenterManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Command\Command as CommandAlias;

class ImportProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Imports products with its brands, categories, characteristics';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            $cars = ServiceCenterManager::getCarsList();

            if (empty($cars['data'])) {
                Log::info('Service center products list is empty');
                return CommandAlias::FAILURE;
            }

            foreach ($cars['data'] as $product) {
                $dto = new ServiceCenterProductDto($product);
                $dto->import(new CarsImportStrategy());
            }
        }
        catch (\Throwable $exception) {
            $message = "Import products error: " . $exception->getMessage();
            Log::error($message);
            $this->comment($message);

            return CommandAlias::FAILURE;
        }

        $this->comment('Products imported successfully.');
        return CommandAlias::SUCCESS;
    }
}
