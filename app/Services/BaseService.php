<?php

namespace App\Services;

class BaseService
{
    public function __construct(protected object $repository)
    {
    }
}
