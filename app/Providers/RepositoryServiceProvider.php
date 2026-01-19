<?php

namespace App\Providers;

use App\Interfaces\BaseInterface;
use App\Repositries\BaseRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        // $this->app->bind(BaseInterface::class, BaseRepository::class);
    }
}
