<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

use App\Models\StudentCard;
use App\Models\PersonalityType;

class StudentCardController extends Controller
{
    public function index()
    {
        $cards = StudentCard::with('personality')->get()->makeHidden(['id','created_at', 'updated_at']);;
        $types = PersonalityType::all();
        // dd($types);
        return Inertia::render('StudentCard', [
            'cards' => $cards,
            'types' => $types,
        ]);
    }

    public function delete($card_id)
    {
        $card = StudentCard::findOrFail($card_id);

        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限刪除這張卡片');
        }

        $card->delete();

        return back()->with('success', '卡片已刪除');
    }

    
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
        ]);

        $card = StudentCard::findOrFail($request->input('id'));
        $card->update([
            'name' => $request->input('name'),
            'slogan' => $request->input('slogan'),
        ]);

        return redirect()->back()->with('success', '學生卡已更新');
    }
}
