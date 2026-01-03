<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\SendInvitationMail;
use App\Models\Card;
use App\Models\Contact;
use App\Models\Event;
use App\Models\Guest;
use App\Services\StaticDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InvitationController extends Controller
{
    public function invitation(Request $request)
    {
        $contactIds = $request->input('ids', []);
        $guestIds = $request->input('guest_ids', []);
        $eventIds = $request->input('event_ids', []);
        $contactIds = collect($contactIds)
            ->flatten()
            ->flatMap(fn($v) => explode(',', $v))
            ->filter()
            ->values()
            ->toArray();
        try {
            $guests = Guest::whereIn('id', $guestIds)->get();
            $contacts = Contact::whereIn('id', $contactIds)->get() ?? [];

            if ($guests->isNotEmpty()) {
                foreach ($guests as  $guest) {
                    dispatch(new SendInvitationMail($guest));
                }
            }
            if ($contacts->isNotEmpty()) {
                $selectedIds = [];
                if (isset($eventIds) && $eventIds[0] != '0') {
                    $selectedIds[] = $eventIds;
                }
                if (isset($eventIds) && count($eventIds) == 1  && $eventIds[0] === '0') {
                    $selectedIds[] = Event::all()->pluck('id')->toArray();
                }
                foreach ($contacts as  $guest) {
                    dispatch(new SendInvitationMail($guest, $selectedIds));
                }
            }
            $action = 'sentMail';
            if ($request->ajax() || $request->wantsJson()) {
                return api_success('', 'Invitations sent successfully', $action);
            }
            return redirect()->back()->with('success', 'Invitations sent successfully');
        } catch (\Throwable $th) {
            Log::error('Email failed' . $th->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return api_error('Something went wrong');
            }
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
    protected $staticDataService;

    public function invited(StaticDataService $staticDataService, Request $request)
    {
        $this->staticDataService = $staticDataService;

        $contacts = Guest::where('status', 1)->get();
        $guests   = Contact::where('status', 1)->get();
        $merged = $contacts->merge($guests);

        $page = request()->get('page', 1);
        $perPage = 10;
        $dataList = new \Illuminate\Pagination\LengthAwarePaginator(
            $merged->forPage($page, $perPage),
            $merged->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        $url = $request->segment(1);
        $data = $this->staticDataService->getData();

        return view('invitations.index', compact('data', 'dataList',  'url'));
    }

    public function lagun(Request $request,)
    {
        $card = $this->card($request->cardId);
        return view('invitations.lagun', compact('card'));
    }
    public function mandap(Request $request,)
    {
        $card = $this->card($request->cardId);
        return view('invitations.mandap', compact('card'));
    }
    public function haldi(Request $request,)
    {
        $card = $this->card($request->cardId);
        return view('invitations.haldi', compact('card'));
    }
    public function barat(Request $request,)
    {
        $card = $this->card($request->cardId);
        return view('invitations.barat', compact('card'));
    }
    public function reception(Request $request,)
    {
        $card = $this->card($request->cardId);
        return view('invitations.reception', compact('card'));
    }

    public function card($cardId)
    {
        return Card::findOrFail($cardId);
    }

    
}
