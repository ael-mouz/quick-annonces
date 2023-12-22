<?php

namespace App\Http\Requests;

class StoreAnnouncementRequest extends AnnouncementRequest
{
    protected bool $creating = true;
}
