<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiController extends Controller
{
    public function check(Request $request, AiService $ai): JsonResponse
    {
        $d = $request->validate(['text'=>['required','string','min:50','max:30000'],'mode'=>['required','in:quality,summary,titles']]);
        if (! $ai->enabled()) return response()->json(['error'=>'AI assistant is not configured (AI_ENABLED). Configure it in the server .env.'], 503);
        $result = match ($d['mode']) {
            'quality' => $ai->qualityCheck($d['text']),
            'summary' => ['summary'=>$ai->summarize($d['text'])],
            'titles' => ['titles'=>$ai->seoTitles($d['text'])],
        };
        if ($result === null) return response()->json(['error'=>'AI service unavailable; site operation was not affected.'], 502);
        return response()->json($result);
    }
}
