<?php


namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\ProductFeature;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    // ✅ Store features in class property (survives through lifecycle)
    protected array $featuresData = [];

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('حذف'),
            Actions\ForceDeleteAction::make()
                ->label('حذف دائمی'),
            Actions\RestoreAction::make()
                ->label('بازیابی'),
        ];
    }

    /**
     * Load existing features from pivot and convert to Builder format
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $features = $this->record->features()
            ->withPivot('selected_values')
            ->get();

        $builderData = [];

        foreach ($features as $feature) {
            $selectedValues = $feature->pivot->selected_values ?? [];

            $blockData = [
                'feature_id' => $feature->id,
            ];

            // ✅ Ensure selectedValues is always an array
            if (!is_array($selectedValues)) {
                $selectedValues = json_decode($selectedValues, true) ?? [];
            }

            if ($feature->type === 'multiselect') {
                $blockData['values'] = $selectedValues;
            } elseif ($feature->type === 'select' && !empty($selectedValues)) {
                $blockData['value'] = $selectedValues[0];
            }

            $builderData[] = [
                'type' => 'feature',
                'data' => $blockData,
            ];
        }

        $data['product_features'] = $builderData;

        return $data;
    }

    /**
     * Convert Builder blocks to pivot format and store in class property
     */
    protected function mutateFormDataBeforeSave(array $data): array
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
                        $selectedValues = is_array($block['data']['values'])
                            ? $block['data']['values']
                            : [$block['data']['values']];
                    } elseif ($feature->type === 'select' && !empty($block['data']['value'])) {
                        $selectedValues = [$block['data']['value']];
                    }

                    $features[$featureId] = ['selected_values' => $selectedValues];
                }
            }

            // ✅ Store in class property (NOT in $data)
            $this->featuresData = $features;

            // Remove from data to prevent database save
            unset($data['product_features']);
        } else {
            // ✅ Empty array means detach all
            $this->featuresData = [];
        }

        return $data;
    }

    /**
     * Sync features after product is saved
     */
    protected function afterSave(): void
    {
        DB::transaction(function () {
            if (!empty($this->featuresData)) {
                // ✅ Sync new features (detaches removed, updates existing)
                $this->record->features()->sync($this->featuresData);

                \Log::info('✅ Features Synced:', [
                    'product_id' => $this->record->id,
                    'features' => $this->featuresData,
                ]);
            } else {
                // ✅ Detach all features
                $this->record->features()->detach();

                \Log::info('🗑️ All Features Detached:', [
                    'product_id' => $this->record->id,
                ]);
            }
        });

        // ✅ Reset for next operation
        $this->featuresData = [];
    }
}
