<?php

namespace App\Filament\Central\Resources\Posts\Pages;

use App\Filament\Central\Resources\Posts\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;
}
