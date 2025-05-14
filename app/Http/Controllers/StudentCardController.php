<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\StudentCard;
use App\Models\PersonalityType;

class StudentCardController extends Controller
{
    public function index()
    {
        $cards = StudentCard::with('personality')->get()->makeHidden(['id','created_at', 'updated_at']);;
        $types = PersonalityType::all();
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
            'personality_type_id' => 'required|integer|exists:personality_types,id', 
        ]);

        $card = StudentCard::findOrFail($request->id);
        $data = [
            'name' => $request->name,
            'personality_type_id' => $request->personality_type_id,
            'slogan' => $request->slogan,
        ];

        if ($request->hasFile('picture')) {
            
            if ($card->picture && !str_contains($card->picture, 'default.png')) {
                Storage::disk('public')->delete($card->picture);
            }
            
            $data['picture'] = Storage::disk('public')->put('cards', $request->file('picture'));
        }

        $card->update($data);

        return back()->with('success', '學生小卡已更新');
    }

    public function create(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return back()->with('error', '你沒有權限新增此資料');
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'hope' => 'nullable|string|max:1000',
            'personality_type_id' => 'required|integer|between:1,12',
            'picture' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            $picturePath = $request->file('picture')->store('cards', 'public');
        } else {
            $picturePath = 'cards/default.png';
        }

        StudentCard::create([
            'name' => $validated['name'],
            'slogan' => $validated['slogan'] ?? null,
            'hope' => $validated['hope'] ?? null,
            'personality_type_id' => $validated['personality_type_id'] ?? 1,
            'picture' => $picturePath,
        ]);

        return redirect()->back()->with('success', '學生小卡新增成功');
    }
}
