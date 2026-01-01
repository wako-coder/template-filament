<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonMaterialResource\Pages;
use App\Filament\Resources\LessonMaterialResource\RelationManagers;
use App\Models\LessonMaterial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LessonMaterialResource extends Resource
{
    protected static ?string $model = LessonMaterial::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationLabel = 'Media Library';
    
    protected static ?string $pluralModelLabel = 'Media Files';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Media Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter media name'),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(500)
                            ->rows(3)
                            ->placeholder('Enter media description'),
                        Forms\Components\TextInput::make('file_name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('File name with extension'),
                        Forms\Components\FileUpload::make('file_path')
                            ->directory('lesson-materials')
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/*', 'video/*', 'audio/*'])
                            ->maxSize(10240) // Max 10MB
                            ->required(),
                        Forms\Components\TextInput::make('file_size')
                            ->required()
                            ->numeric()
                            ->placeholder('File size in bytes'),
                        Forms\Components\Select::make('mime_type')
                            ->options([
                                'application/pdf' => 'PDF',
                                'application/msword' => 'DOC',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'DOCX',
                                'application/zip' => 'ZIP',
                                'image/jpeg' => 'JPEG',
                                'image/png' => 'PNG',
                                'video/mp4' => 'MP4',
                                'audio/mpeg' => 'MP3',
                                'text/plain' => 'TXT',
                                'application/vnd.ms-powerpoint' => 'PPT',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'PPTX',
                            ])
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('permission')
                            ->options([
                                'view' => 'View Only',
                                'edit' => 'Edit',
                                'download' => 'Download',
                            ])
                            ->default('view')
                            ->required()
                            ->helperText('Set the permission level for this media'),
                        Forms\Components\TextInput::make('assignees_count')
                            ->numeric()
                            ->default(0)
                            ->placeholder('Number of students assigned'),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive', 
                                'draft' => 'Draft',
                            ])
                            ->default('active')
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->description(fn (LessonMaterial $record): string => $record->description ?? ''),
                Tables\Columns\TextColumn::make('course.name')
                    ->label('Course')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('file_name')
                    ->label('File Name')
                    ->icon(fn (string $state): string => match(true) {
                        str_ends_with($state, '.pdf') => 'heroicon-o-document-text',
                        str_ends_with($state, '.doc') || str_ends_with($state, '.docx') => 'heroicon-o-document-text',
                        str_ends_with($state, '.jpg') || str_ends_with($state, '.jpeg') || str_ends_with($state, '.png') => 'heroicon-o-photo',
                        str_ends_with($state, '.mp4') || str_ends_with($state, '.avi') || str_ends_with($state, '.mov') => 'heroicon-o-video-camera',
                        str_ends_with($state, '.mp3') || str_ends_with($state, '.wav') => 'heroicon-o-musical-note',
                        str_ends_with($state, '.zip') || str_ends_with($state, '.rar') => 'heroicon-o-archive-box',
                        default => 'heroicon-o-document',
                    })
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(fn (LessonMaterial $record): string => $record->file_name),
                Tables\Columns\TextColumn::make('permission')
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'view' => 'gray',
                        'edit' => 'warning',
                        'download' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('assignees_count')
                    ->label('Assigned To')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('file_size')
                    ->label('Size')
                    ->formatStateUsing(fn (int $state): string => 
                        match(true) {
                            $state < 1024 => $state . ' B',
                            $state < 1024 * 1024 => round($state / 1024, 2) . ' KB',
                            $state < 1024 * 1024 * 1024 => round($state / 1024 / 1024, 2) . ' MB',
                            default => round($state / 1024 / 1024 / 1024, 2) . ' GB',
                        }
                    )
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'success' => 'active',
                        'danger' => 'inactive',
                        'warning' => 'draft',
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'draft' => 'Draft',
                    ])
                    ->placeholder('All statuses'),
                Tables\Filters\SelectFilter::make('permission')
                    ->options([
                        'view' => 'View Only',
                        'edit' => 'Edit',
                        'download' => 'Download',
                    ])
                    ->placeholder('All Permissions'),
                Tables\Filters\SelectFilter::make('mime_type')
                    ->options([
                        'application/pdf' => 'PDF',
                        'application/msword' => 'DOC',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'DOCX',
                        'application/zip' => 'ZIP',
                        'image/jpeg' => 'JPEG',
                        'image/png' => 'PNG',
                        'video/mp4' => 'MP4',
                        'audio/mpeg' => 'MP3',
                        'text/plain' => 'TXT',
                        'application/vnd.ms-powerpoint' => 'PPT',
                        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'PPTX',
                    ])
                    ->placeholder('All File Types'),
                Tables\Filters\SelectFilter::make('course')
                    ->relationship('course', 'name')
                    ->placeholder('All Courses'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->searchable()
            ->persistSearchInSession()
            ->defaultSort('updated_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLessonMaterials::route('/'),
            'create' => Pages\CreateLessonMaterial::route('/create'),
            'edit' => Pages\EditLessonMaterial::route('/{record}/edit'),
        ];
    }
}
