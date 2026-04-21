<?php

namespace App\Http\Controllers;
use App\Jobs\ScrapeYupooMainJob;

use Illuminate\Http\Request;

class YupooController extends Controller
{
    //
    public function start()
{
    ScrapeYupooMainJob::dispatch();

    return "Queue Started!";
}
}
