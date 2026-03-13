<?php

namespace App\Http\Controllers;

use App\Models\SavsoftCategory;
use App\Models\SavsoftGroup;
use App\Models\SavsoftQuiz;
use App\Models\Trainee;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // -------------------------------------------------------
    // قائمة المواد
    // -------------------------------------------------------
    public function index(Request $request)
    {
        $gidFilter = (int) $request->query('gid', 0);
        $q         = trim((string) $request->query('q', ''));

        $subjects = SavsoftCategory::with('groups')
            ->when($q !== '', fn($qq) => $qq->where('category_name', 'like', "%{$q}%"))
            ->orderBy('cid')
            ->get();

        if ($gidFilter > 0) {
            $subjects = $subjects->filter(
                fn($s) => $s->groups->pluck('gid')->contains($gidFilter)
            )->values();
        }

        $groups     = SavsoftGroup::orderBy('gid')->get();
        $quizCounts = SavsoftQuiz::selectRaw('cid, count(*) as cnt')
            ->groupBy('cid')->pluck('cnt', 'cid');

        return view('subjects.index', compact('subjects', 'groups', 'gidFilter', 'q', 'quizCounts'));
    }

    // -------------------------------------------------------
    // إضافة مادة
    // -------------------------------------------------------
    public function create(Request $request)
    {
        $groups     = SavsoftGroup::orderBy('gid')->get();
        $defaultGid = (int) $request->query('gid', 0);
        return view('subjects.create', compact('groups', 'defaultGid'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_name' => 'required|string|max:500',
            'group_ids'     => 'required|array|min:1',
            'group_ids.*'   => 'integer|exists:savsoft_group,gid',
        ]);

        $subject = SavsoftCategory::create(['category_name' => trim($data['category_name'])]);
        $subject->groups()->sync($data['group_ids']);

        return redirect()->route('subjects.index')->with('success', 'تم إضافة المادة');
    }

    // -------------------------------------------------------
    // تعديل مادة
    // -------------------------------------------------------
    public function edit($cid)
    {
        $subject      = SavsoftCategory::with('groups')->findOrFail($cid);
        $groups       = SavsoftGroup::orderBy('gid')->get();
        $selectedGids = $subject->groups->pluck('gid')->toArray();
        return view('subjects.edit', compact('subject', 'groups', 'selectedGids'));
    }

    public function update(Request $request, $cid)
    {
        $subject = SavsoftCategory::findOrFail($cid);

        $data = $request->validate([
            'category_name' => 'required|string|max:500',
            'group_ids'     => 'required|array|min:1',
            'group_ids.*'   => 'integer|exists:savsoft_group,gid',
        ]);

        $subject->update(['category_name' => trim($data['category_name'])]);
        $subject->groups()->sync($data['group_ids']);

        // تحديث gids في الاختبارات المرتبطة
        $newGids = implode(',', array_map('intval', $data['group_ids']));
        SavsoftQuiz::where('cid', $cid)->update(['gids' => $newGids]);

        return redirect()->route('subjects.index')->with('success', 'تم تحديث المادة');
    }

    // -------------------------------------------------------
    // حذف مادة
    // -------------------------------------------------------
    public function destroy($cid)
    {
        $subject = SavsoftCategory::findOrFail($cid);

        if (SavsoftQuiz::where('cid', $cid)->exists()) {
            return redirect()->route('subjects.index')
                ->with('error', 'لا يمكن الحذف — المادة تحتوي اختبارات. احذفها أولاً.');
        }

        $subject->groups()->detach();
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'تم حذف المادة');
    }
}
