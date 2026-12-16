<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class main extends Seeder
{
    public function run(): void
    {
        $this->call(InitAcc::class);
    }
}
