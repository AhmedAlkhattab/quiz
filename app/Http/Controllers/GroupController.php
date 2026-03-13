<?php

namespace App\Http\Controllers;

use App\Models\SavsoftGroup;
use App\Models\SavsoftCategory;
use App\Models\Trainee;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        $groups = SavsoftGroup::withCount('subjects')->orderBy('gid')->get();

        // عدد الطلاب لكل شعبة
        $traineeCounts = [];
        foreach ($groups as $g) {
            $traineeCounts[$g->gid] = Trainee::where('gid', $g->gid)
                ->orWhere('gid', 'like', $g->gid.',%')
                ->orWhere('gid', 'like', '%,'.$g->gid)
                ->orWhere('gid', 'like', '%,'.$g->gid.',%')
                ->count();
        }

        return view('groups.index', compact('groups', 'traineeCounts'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'group_name'   => 'required|string|max:500',
            'description'  => 'nullable|string',
            'price'        => 'nullable|numeric|min:0',
            'valid_for_days' => 'nullable|integer|min:0',
        ]);

        SavsoftGroup::create([
            'group_name'    => trim($data['group_name']),
            'description'   => $data['description'] ?? '',
            'price'         => (float) ($data['price'] ?? 0),
            'valid_for_days'=> (int) ($data['valid_for_days'] ?? 0),
        ]);

        return redirect()->route('groups.index')->with('success', 'تم إضافة الشعبة');
    }

    public function edit($gid)
    {
        $group = SavsoftGroup::findOrFail($gid);
        return view('groups.edit', compact('group'));
    }

    public function update(Request $request, $gid)
    {
        $group = SavsoftGroup::findOrFail($gid);

        $data = $request->validate([
            'group_name'    => 'required|string|max:500',
            'description'   => 'nullable|string',
            'price'         => 'nullable|numeric|min:0',
            'valid_for_days'=> 'nullable|integer|min:0',
        ]);

        $group->update([
            'group_name'    => trim($data['group_name']),
            'description'   => $data['description'] ?? '',
            'price'         => (float) ($data['price'] ?? 0),
            'valid_for_days'=> (int) ($data['valid_for_days'] ?? 0),
        ]);

        return redirect()->route('groups.index')->with('success', 'تم تحديث الشعبة');
    }

    public function destroy($gid)
    {
        $group = SavsoftGroup::findOrFail($gid);

        if (Trainee::where('gid', $gid)
                ->orWhere('gid', 'like', $gid.',%')
                ->orWhere('gid', 'like', '%,'.$gid)
                ->orWhere('gid', 'like', '%,'.$gid.',%')
                ->exists()) {
            return redirect()->route('groups.index')
                ->with('error', 'لا يمكن حذف الشعبة — يوجد طلاب منتسبون إليها.');
        }

        $group->subjects()->detach();
        $group->delete();

        return redirect()->route('groups.index')->with('success', 'تم حذف الشعبة');
    }
}
