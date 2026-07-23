<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Grid;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Інформація про клієнта')
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Ім\'я')
                            ->required(),
                        TextInput::make('customer_phone')
                            ->label('Телефон')
                            ->tel()
                            ->required(),
                    ])->columns(2),

                Section::make('Деталі доставки')
                    ->schema([
                        Textarea::make('delivery_address')
                            ->label('Адреса')
                            ->required()
                            ->columnSpanFull(),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('delivery_date')
                                    ->label('Дата')
                                    ->required(),
                                TextInput::make('delivery_time')
                                    ->label('Час')
                                    ->required(),
                                Select::make('status')
                                    ->label('Статус')
                                    ->options([
                                        'pending' => 'Новий',
                                        'confirmed' => 'Підтверджено',
                                        'delivered' => 'Доставлено',
                                        'cancelled' => 'Скасовано',
                                    ])
                                    ->required()
                                    ->default('pending'),
                            ]),
                    ]),

                Section::make('Склад замовлення')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->schema([
                                TextInput::make('flower_name')
                                    ->label('Квітка')
                                    ->disabled(),
                                TextInput::make('quantity')
                                    ->label('К-сть')
                                    ->numeric()
                                    ->disabled(),
                                TextInput::make('price')
                                    ->label('Ціна')
                                    ->numeric()
                                    ->prefix('₴')
                                    ->disabled(),
                                TextInput::make('total')
                                    ->label('Разом')
                                    ->numeric()
                                    ->prefix('₴')
                                    ->disabled(),
                            ])
                            ->columns(4)
                            ->disabled()
                            ->dehydrated(false) // Щоб не намагався зберегти вимкнені поля
                            ->addable(false)
                            ->removable(false)
                            ->columnSpanFull(),
                        
                        Placeholder::make('total_price_display')
                            ->label('Загальна сума до сплати')
                            ->content(fn ($record) => $record ? number_format($record->total_price, 2) . ' ₴' : '0 ₴')
                            ->extraAttributes(['class' => 'text-2xl font-black text-coral-500']),
                    ]),

                Section::make('Додатково')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Коментар')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
