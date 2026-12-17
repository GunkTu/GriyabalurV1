<?php

namespace App\Http\Controllers;

use App\Cms\ContentRepository;
use App\Models\Setting;
use App\Services\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function heritage(Request $request, ContentRepository $content, SiteContent $site): View
    {
        app()->instance('cms.editing', false);

        $data = $site->heritage($content->published(), false, (bool) Setting::read('site.indexable', false));
        $data['canEdit'] = (bool) $request->user()?->canEditContent();

        return view('heritage', $data);
    }
}
