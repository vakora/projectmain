<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string
    {
        return 'ویرایش سفارش #' . $this->record->order_number;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()
                ->label('مشاهده')
                ->icon('heroicon-o-eye')
                ->color('info'),

            Actions\Action::make('update_status')
                ->label('تغییر وضعیت سفارش')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->form([
                    Forms\Components\Select::make('order_status')
                        ->label('وضعیت سفارش')
                        ->options([
                            'pending' => 'در انتظار',
                            'processing' => 'در حال پردازش',
                            'shipped' => 'ارسال شده',
                            'delivered' => 'تحویل داده شده',
                            'cancelled' => 'لغو شده',
                            'returned' => 'مرجوع شده',
                        ])
                        ->default(fn () => $this->record->order_status)
                        ->required()
                        ->native(false),

                    Forms\Components\Textarea::make('status_note')
                        ->label('یادداشت تغییر وضعیت')
                        ->placeholder('توضیحات اختیاری درباره تغییر وضعیت...')
                        ->rows(3)
                        ->maxLength(1000),

                    Forms\Components\Toggle::make('notify_customer')
                        ->label('اطلاع‌رسانی به مشتری')
                        ->default(true)
                        ->helperText('ارسال ایمیل/پیامک به مشتری'),
                ])
                ->action(function (array $data) {
                    DB::transaction(function () use ($data) {
                        // Update order status
                        $this->record->update([
                            'order_status' => $data['order_status'],
                        ]);

                        // Create status history
                        $this->record->statusHistories()->create([
                            'status' => $data['order_status'],
                            'note' => $data['status_note'] ?? null,
                            'changed_by' => auth()->id(),
                        ]);

                        // Update timestamps based on status
                        if ($data['order_status'] === 'shipped' && !$this->record->shipped_at) {
                            $this->record->update(['shipped_at' => now()]);
                        }

                        if ($data['order_status'] === 'delivered' && !$this->record->delivered_at) {
                            $this->record->update(['delivered_at' => now()]);
                        }

                        if ($data['order_status'] === 'cancelled' && !$this->record->cancelled_at) {
                            $this->record->update(['cancelled_at' => now()]);
                        }

                        // TODO: Notify customer if enabled
                        // if ($data['notify_customer']) {
                        //     Notification::make()
                        //         ->title('وضعیت سفارش به‌روزرسانی شد')
                        //         ->success()
                        //         ->send();
                        // }
                    });

                    Notification::make()
                        ->title('وضعیت سفارش به‌روزرسانی شد')
                        ->success()
                        ->send();

                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Actions\Action::make('update_payment_status')
                ->label('تغییر وضعیت پرداخت')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->form([
                    Forms\Components\Select::make('payment_status')
                        ->label('وضعیت پرداخت')
                        ->options([
                            'pending' => 'در انتظار',
                            'paid' => 'پرداخت شده',
                            'failed' => 'ناموفق',
                            'refunded' => 'برگشت خورده',
                            'partial' => 'پرداخت جزئی',
                        ])
                        ->default(fn () => $this->record->payment_status)
                        ->required()
                        ->native(false),

                    Forms\Components\Textarea::make('payment_note')
                        ->label('یادداشت تغییر وضعیت پرداخت')
                        ->placeholder('توضیحات اختیاری...')
                        ->rows(3)
                        ->maxLength(1000),
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'payment_status' => $data['payment_status'],
                    ]);

                    // Create status history for payment change
                    $this->record->statusHistories()->create([
                        'status' => 'payment_' . $data['payment_status'],
                        'note' => $data['payment_note'] ?? null,
                        'changed_by' => auth()->id(),
                    ]);

                    Notification::make()
                        ->title('وضعیت پرداخت به‌روزرسانی شد')
                        ->success()
                        ->send();

                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Actions\Action::make('add_tracking')
                ->label('افزودن اطلاعات رهگیری')
                ->icon('heroicon-o-map-pin')
                ->color('info')
                ->visible(fn () => !$this->record->tracking_number)
                ->form([
                    Forms\Components\TextInput::make('tracking_number')
                        ->label('شماره پیگیری')
                        ->required()
                        ->maxLength(255)
                        ->validationMessages([
                            'required' => 'شماره پیگیری الزامی است.',
                            'max' => 'شماره پیگیری نباید بیشتر از :max کاراکتر باشد.',
                        ]),

                    Forms\Components\TextInput::make('postal_barcode')
                        ->label('بارکد پستی')
                        ->maxLength(255)
                        ->validationMessages([
                            'max' => 'بارکد پستی نباید بیشتر از :max کاراکتر باشد.',
                        ]),

                    Forms\Components\DateTimePicker::make('shipped_at')
                        ->label('تاریخ ارسال')
                        ->jalali()
                        ->default(now())
                        ->required(),

                    Forms\Components\Textarea::make('shipping_notes')
                        ->label('یادداشت ارسال')
                        ->rows(3)
                        ->maxLength(1000),
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'tracking_number' => $data['tracking_number'],
                        'postal_barcode' => $data['postal_barcode'] ?? null,
                        'shipped_at' => $data['shipped_at'],
                        'order_status' => 'shipped', // Auto-update status to shipped
                    ]);

                    // Create status history
                    $this->record->statusHistories()->create([
                        'status' => 'shipped',
                        'note' => $data['shipping_notes'] ?? 'سفارش ارسال شد',
                        'changed_by' => auth()->id(),
                    ]);

                    Notification::make()
                        ->title('اطلاعات رهگیری افزوده شد')
                        ->body('وضعیت سفارش به "ارسال شده" تغییر یافت')
                        ->success()
                        ->send();

                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Actions\Action::make('mark_delivered')
                ->label('تحویل داده شده')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn () => $this->record->order_status === 'shipped')
                ->requiresConfirmation()
                ->modalHeading('تایید تحویل سفارش')
                ->modalDescription('آیا از تحویل این سفارش اطمینان دارید؟')
                ->modalSubmitActionLabel('بله، تحویل داده شد')
                ->action(function () {
                    $this->record->update([
                        'order_status' => 'delivered',
                        'delivered_at' => now(),
                    ]);

                    // Create status history
                    $this->record->statusHistories()->create([
                        'status' => 'delivered',
                        'note' => 'سفارش با موفقیت تحویل مشتری شد',
                        'changed_by' => auth()->id(),
                    ]);

                    Notification::make()
                        ->title('سفارش تحویل داده شد')
                        ->success()
                        ->send();

                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Actions\Action::make('cancel_order')
                ->label('لغو سفارش')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn () => !in_array($this->record->order_status, ['delivered', 'cancelled', 'returned']))
                ->requiresConfirmation()
                ->form([
                    Forms\Components\Textarea::make('cancellation_reason')
                        ->label('دلیل لغو')
                        ->required()
                        ->rows(3)
                        ->placeholder('دلیل لغو سفارش را وارد کنید...')
                        ->maxLength(500)
                        ->validationMessages([
                            'required' => 'دلیل لغو الزامی است.',
                            'max' => 'دلیل لغو نباید بیشتر از :max کاراکتر باشد.',
                        ]),

                    Forms\Components\Toggle::make('refund_payment')
                        ->label('بازگشت وجه به مشتری')
                        ->default(true)
                        ->visible(fn () => $this->record->payment_status === 'paid')
                        ->helperText('آیا مبلغ پرداخت شده به مشتری بازگردانده شود؟'),

                    Forms\Components\Toggle::make('notify_customer')
                        ->label('اطلاع‌رسانی به مشتری')
                        ->default(true),
                ])
                ->action(function (array $data) {
                    DB::transaction(function () use ($data) {
                        $this->record->update([
                            'order_status' => 'cancelled',
                            'cancelled_at' => now(),
                            'cancellation_reason' => $data['cancellation_reason'],
                        ]);

                        // Update payment status if refund requested
                        if (isset($data['refund_payment']) && $data['refund_payment'] && $this->record->payment_status === 'paid') {
                            $this->record->update([
                                'payment_status' => 'refunded',
                            ]);
                        }

                        // Create status history
                        $this->record->statusHistories()->create([
                            'status' => 'cancelled',
                            'note' => $data['cancellation_reason'],
                            'changed_by' => auth()->id(),
                        ]);

                        // TODO: Implement refund logic and customer notification
                    });

                    Notification::make()
                        ->title('سفارش لغو شد')
                        ->danger()
                        ->send();

                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Actions\Action::make('print_invoice')
                ->label('چاپ فاکتور')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn () => route('orders.invoice', $this->record))
                ->openUrlInNewTab(),

            Actions\Action::make('send_invoice')
                ->label('ارسال فاکتور')
                ->icon('heroicon-o-envelope')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('ارسال فاکتور')
                ->modalDescription('فاکتور این سفارش به ایمیل مشتری ارسال می‌شود.')
                ->action(function () {
                    // TODO: Implement invoice sending logic
                    Notification::make()
                        ->title('فاکتور ارسال شد')
                        ->success()
                        ->send();
                }),

            Actions\DeleteAction::make()
                ->label('حذف')
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->modalHeading('حذف سفارش')
                ->modalDescription('آیا از حذف این سفارش اطمینان دارید؟ این عمل قابل بازگشت نیست.')
                ->successNotificationTitle('سفارش با موفقیت حذف شد'),

            Actions\ForceDeleteAction::make()
                ->label('حذف دائم')
                ->visible(fn () => $this->record->trashed()),

            Actions\RestoreAction::make()
                ->label('بازیابی')
                ->visible(fn () => $this->record->trashed()),
        ];
    }


    /**
     * Calculate total amount automatically
     */
    protected function calculateTotal(callable $set, callable $get): void
    {
        $subtotal = floatval($get('subtotal') ?? 0);
        $discount = floatval($get('discount_amount') ?? 0);
        $tax = floatval($get('tax_amount') ?? 0);
        $shipping = floatval($get('shipping_cost') ?? 0);

        $total = $subtotal - $discount + $tax + $shipping;

        $set('total_amount', max(0, $total)); // Ensure non-negative
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'سفارش با موفقیت به‌روزرسانی شد';
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Capture IP and User Agent if not set
        if (empty($data['ip_address'])) {
            $data['ip_address'] = request()->ip();
        }

        if (empty($data['user_agent'])) {
            $data['user_agent'] = request()->userAgent();
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // Create status history entry if status changed
        if ($this->record->wasChanged('order_status')) {
            $this->record->statusHistories()->create([
                'status' => $this->record->order_status,
                'note' => 'وضعیت سفارش از پنل ادمین تغییر یافت',
                'changed_by' => auth()->id(),
            ]);
        }

        // Log activity
        activity()
            ->performedOn($this->record)
            ->causedBy(auth()->user())
            ->event('updated')
            ->log('سفارش #' . $this->record->order_number . ' ویرایش شد');
    }
}
