<?php

use Illuminate\Support\Facades\Artisan;

function startJobs()
{
  Artisan::call('queue:retry all');
  Artisan::call('queue:work --stop-when-empty');
  return ['success' => true];
}

function getDriveLink(string $id)
{
  return "https://drive.google.com/thumbnail?id={$id}&sz=w1000";
}
