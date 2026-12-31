<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterController extends Controller
{
    public function index(Request $request)
    {
        $q = Newsletter::query();
        if ($request->filled('q')) $q->where('email','like','%'.$request->string('q').'%');
        if ($request->filled('status')) $q->where('status', $request->string('status'));
        $subscribers = $q->latest()->paginate(25)->withQueryString();
        return view('admin.newsletters', compact('subscribers'));
    }

    public function status(Request $request, int $id)
    {
        $d = $request->validate(['status'=>['required','in:subscribed,unsubscribed']]);
        $n = Newsletter::findOrFail($id);
        $n->update(['status'=>$d['status'],'unsubscribed_at'=>$d['status']==='unsubscribed' ? now() : null]);
        return back()->with('status','Subscription updated.');
    }

    public function destroy(int $id)
    {
        Newsletter::findOrFail($id)->delete();
        return back()->with('status','Subscriber deleted.');
    }

    public function export(): StreamedResponse
    {
        $rows = Newsletter::orderBy('id')->get();
        return response()->streamDownload(function () use ($rows) {
            $h = fopen('php://output','w');
            fputcsv($h, ['id','email','status','source','subscribed_at','unsubscribed_at']);
            foreach ($rows as $r) fputcsv($h, [$r->id,$r->email,$r->status,$r->source,$r->subscribed_at,$r->unsubscribed_at]);
            fclose($h);
        }, 'kikonews-newsletter-'.date('Ymd').'.csv', ['Content-Type'=>'text/csv']);
    }
}
