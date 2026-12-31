<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $q = ContactMessage::query();
        if ($request->filled('q')) {
            $t = '%'.str_replace(['%','_'],['\%','\_'],$request->string('q')).'%';
            $q->where(fn ($w) => $w->where('name','like',$t)->orWhere('email','like',$t)->orWhere('subject','like',$t)->orWhere('message','like',$t));
        }
        if ($request->filled('status')) $q->where('status', $request->string('status'));
        $messages = $q->latest()->paginate(20)->withQueryString();
        return view('admin.messages', compact('messages'));
    }

    public function show(int $id)
    {
        $message = ContactMessage::findOrFail($id);
        if ($message->status === 'UNREAD') $message->update(['status'=>'READ']);
        return view('admin.message-show', compact('message'));
    }

    public function status(Request $request, int $id)
    {
        $d = $request->validate(['status'=>['required','in:'.implode(',',ContactMessage::STATUSES)]]);
        ContactMessage::findOrFail($id)->update(['status'=>$d['status']]);
        return back()->with('status','Message status updated.');
    }

    public function destroy(int $id)
    {
        ContactMessage::findOrFail($id)->delete();
        return redirect()->route('admin.messages')->with('status','Message deleted.');
    }
}
