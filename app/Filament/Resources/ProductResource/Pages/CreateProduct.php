<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\ProductFeature;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected array $featuresData = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (!empty($data['product_features'])) {
            $features = [];

            foreach ($data['product_features'] as $block) {
                if ($block['type'] === 'feature' && !empty($block['data']['feature_id'])) {
                    $featureId = $block['data']['feature_id'];
                    $feature = ProductFeature::find($featureId);

                    if (!$feature) {
                        continue;
                    }

                    $selectedValues = [];

                    if ($feature->type === 'multiselect' && !empty($block['data']['values'])) {
                        $selectedValues = $block['data']['values'];
                    } elseif ($feature->type === 'select' && !empty($block['data']['value'])) {
                        $selectedValues = [$block['data']['value']];
                    }

                    $features[$featureId] = ['selected_values' => $selectedValues];
                }
            }

            $this->featuresData = $features;
            unset($data['product_features']);
        }

        return $data;
    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        return DB::transaction(function () use ($data) {
            $record = static::getModel()::create($data);

            if (!empty($this->featuresData)) {
                $record->features()->attach($this->featuresData);

                \Log::info('Features Attached:', [
                    'product_id' => $record->id,
                    'features' => $this->featuresData,
                ]);
            }

            return $record;
        });
    }
}
