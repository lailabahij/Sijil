<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Sijil;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class SijilNewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Affichage avec recherche, filtrage, pagination
    public function index(Request $request)
{
    $query = $request->input('query');
    $queryBuilder = Sijil::where('user_id', Auth::id())
        ->when($query, function ($q) use ($query) {
            $q->where('sendrName', 'LIKE', "%$query%")
              ->orWhere('receiverName', 'LIKE', "%$query%")
              ->orWhere('messagenumber', 'LIKE', "%$query%");
        })
        ->when($request->has('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        })
        ->when($request->has('date'), function ($q) use ($request) {
            $q->whereDate('datemessage', $request->date);
        })
        ->latest();

    $sijils = $queryBuilder->paginate(10);
    $completedCount = Sijil::where('status', 'completed')->count();
    $pendingCount = Sijil::where('status', 'pending')->count();
    $todayCount = Sijil::whereDate('created_at', Carbon::today())->count();
    $totalCount = Sijil::where('user_id', Auth::id())->count();  // Add total count for all messages
    $lastSerial = Sijil::latest('id')->value('id') ?? 0;
    $nextSerial = $lastSerial + 1;

    return view('sijils.index', compact('sijils', 'completedCount', 'pendingCount', 'todayCount', 'totalCount', 'lastSerial', 'nextSerial'));
}


    // Formulaire d’ajout
    public function create()
    {
        return view('sijils.create'); // Assurez-vous que la vue existe
    }

    // Enregistrement d’une nouvelle correspondance
    public function store(Request $request)
    {
        // Seules les 3 dates sont requises
        $validatedData = $request->validate([
            'datemessage'  => 'required|date',
            'daterecieve'  => 'required|date',
            'datesent'     => 'required|date',
        ], [
            'datemessage.required' => 'حقل تاريخ المراسلة مطلوب',
            'daterecieve.required' => 'حقل تاريخ التوصل مطلوب',
            'datesent.required'    => 'حقل تاريخ الإرسال مطلوب',
        ]);

        Sijil::create([
            'custom_id' => $request->custom_id,
            'messagenumber'  => $request->messagenumber,
            'sendrName'      => $request->sendrName,
            'subjectin'      => $request->subjectin,
            'status'         => $request->status,
            'datemessage'    => $validatedData['datemessage'],
            'daterecieve'    => $validatedData['daterecieve'],
            'datesent'       => $validatedData['datesent'],
            'receiverName'   => $request->receiverName,
            'subjectout'     => $request->subjectout,
            'subjectresult'  => $request->subjectresult,
            'notes'          => $request->notes,
            'user_id'        => Auth::id(),
        ]);

        return redirect()->route('sijils.index')->with('success', 'تم حفظ المراسلة بنجاح.');
    }

    // Affichage d’une correspondance spécifique
    public function show($id)
{
    $sijil = Sijil::findOrFail($id);
    return view('sijils.show', compact('sijil'));
}

    // Formulaire de modification
    public function edit($id)
    {
        $sijil = Sijil::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        return view('sijils.edit', compact('sijil'));
    }

    // Mise à jour d’une correspondance
    public function update(Request $request, $id)
    {


        $sijil = Sijil::findOrFail($id);

        if ($sijil->user_id !== Auth::id()) {
            return redirect()->route('sijils.index')->withErrors(['auth' => 'Vous n\'êtes pas autorisé à modifier cette correspondance.']);
        }

        $validatedData = $request->validate([
            'messagenumber'  => 'required|string',
            'sendrName'      => 'required|string',
            'subjectin'      => 'nullable|string',
            'status'         => 'required|string',
            'datemessage'    => 'required|date',
            'daterecieve'    => 'required|date',
            'datesent'       => 'nullable|date',
            'receiverName'   => 'nullable|string',
            'subjectout'     => 'nullable|string',
            'subjectresult'  => 'nullable|string',
            'notes'          => 'nullable|string',
            'custom_id'      => 'nullable|string',
        ]);

        $sijil->update($validatedData);
        return redirect()->route('sijils.index')->with('success', 'تم تحديث المراسلة بنجاح.');
    }


    // Suppression d’une correspondance
    public function destroy($id)
    {
        $sijil = Sijil::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $sijil->delete();

        return redirect()->route('sijils.index')->with('success', 'تم حذف المراسلة بنجاح');
    }
    public function print($id)
{
    // Recherche de la lettre par son ID
    $sijil = Sijil::find($id);

    if (!$sijil) {
        return redirect()->route('sijils.index')->with('error', 'المراسلة غير موجودة');
    }

    // Retourne la vue d'impression avec les données de la lettre
    return view('sijils.print', compact('sijil'));
}


}
