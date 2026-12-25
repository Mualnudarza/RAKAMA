<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class ContactController extends Controller
{
    public function show(Request $request): View
    {
        $page = Page::query()
            ->published()
            ->where('slug', 'hubungi-kami')
            ->first();

        if ($page !== null) {
            $request->attributes->set('viewable', $page);
        }

        return view('pages.contact', [
            'page' => $page,
        ]);
    }
}
