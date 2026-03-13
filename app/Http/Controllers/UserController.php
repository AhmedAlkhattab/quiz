<?php

namespace App\Http\Controllers;

use App\Models\SavsoftGroup;
use App\Models\SavsoftUser;
use App\Models\Trainer;
use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    private const TYPE_TRAINEE = 'trainee';
    private const TYPE_TRAINER = 'trainer';

    // -------------------------------------------------------
    // Index
    // -------------------------------------------------------
    public function index(Request $request)
    {
        $q    = trim((string) $request->query('q', ''));
        $type = $this->normalizeType($request->query('type', ''));
        $gidFilter = (int) $request->query('gid', 0);

        $trainees = null;
        $trainers = null;

        if ($type === '' || $type === self::TYPE_TRAINEE) {
            $query = Trainee::query()
                ->when($q !== '', function ($qq) use ($q) {
                    $qq->where('email',           'like', "%{$q}%")
                       ->orWhere('first_name',     'like', "%{$q}%")
                       ->orWhere('last_name',      'like', "%{$q}%")
                       ->orWhere('training_no',    'like', "%{$q}%")
                       ->orWhere('department_name','like', "%{$q}%")
                       ->orWhere('specialty_name', 'like', "%{$q}%");
                });

            // فلترة بالشعبة
            if ($gidFilter > 0) {
                $query->where(function ($qq) use ($gidFilter) {
                    $qq->where('gid', (string) $gidFilter)
                       ->orWhere('gid', 'like', "{$gidFilter},%")
                       ->orWhere('gid', 'like', "%,{$gidFilter},%")
                       ->orWhere('gid', 'like', "%,{$gidFilter}");
                });
            }

            $trainees = $query->orderByDesc('id')
                ->paginate(20, ['*'], 'trainees_page')
                ->withQueryString();
        }

        if ($type === '' || $type === self::TYPE_TRAINER) {
            $trainers = Trainer::query()
                ->when($q !== '', function ($query) use ($q) {
                    $query->where('email',           'like', "%{$q}%")
                          ->orWhere('first_name',    'like', "%{$q}%")
                          ->orWhere('last_name',     'like', "%{$q}%")
                          ->orWhere('academic_no',   'like', "%{$q}%")
                          ->orWhere('department_name','like', "%{$q}%");
                })
                ->orderByDesc('id')
                ->paginate(20, ['*'], 'trainers_page')
                ->withQueryString();
        }

        $groups = SavsoftGroup::orderBy('gid')->get();

        return view('users.index', compact('q', 'type', 'trainees', 'trainers', 'groups', 'gidFilter'));
    }

    // -------------------------------------------------------
    // Create
    // -------------------------------------------------------
    public function create(Request $request)
    {
        $type   = $this->normalizeType($request->query('type', self::TYPE_TRAINEE));
        $groups = SavsoftGroup::orderBy('gid')->get();
        return view('users.create', compact('type', 'groups'));
    }

    // -------------------------------------------------------
    // Store
    // -------------------------------------------------------
    public function store(Request $request)
    {
        $type = $this->normalizeType($request->input('type', self::TYPE_TRAINEE));
        if ($type === '') {
            throw ValidationException::withMessages(['type' => 'نوع الحساب غير صحيح']);
        }

        $data = $this->validateCreate($request, $type);

        $this->ensureEmailUniqueAcrossTables($data['email']);

        $hashed = md5($data['password']);

        DB::transaction(function () use ($type, $data, $hashed) {

            if ($type === self::TYPE_TRAINEE) {
                $this->ensureTrainingNoUnique($data['training_no']);

                // تحويل مصفوفة gids إلى CSV
                $gidsCsv = SavsoftGroup::encodeGids(
                    array_map('intval', (array) ($data['gids'] ?? []))
                );

                Trainee::create([
                    'su'             => 1,
                    'email'          => $data['email'],
                    'password'       => $hashed,
                    'first_name'     => $data['first_name'],
                    'last_name'      => $data['last_name'],
                    'training_no'    => $data['training_no'],
                    'specialty_name' => $data['specialty_name'],
                    'department_name'=> $data['department_name'],
                    'gid'            => $gidsCsv ?: '0',
                    'is_active'      => 1,
                ]);

                return;
            }

            // trainer
            $this->ensureAcademicNoUnique($data['academic_no']);

            Trainer::create([
                'su'             => 2,
                'email'          => $data['email'],
                'password'       => $hashed,
                'first_name'     => $data['first_name'],
                'last_name'      => $data['last_name'],
                'academic_no'    => $data['academic_no'],
                'department_name'=> $data['department_name'],
                'is_active'      => 1,
            ]);
        });

        return redirect()->route('users.index')->with('success', 'تمت إضافة الحساب بنجاح');
    }

    // -------------------------------------------------------
    // Edit
    // -------------------------------------------------------
    public function edit(Request $request, $id)
    {
        $type = $this->normalizeType($request->query('type', ''));
        if ($type === '') {
            throw ValidationException::withMessages(['type' => 'حدد type=trainer أو type=trainee']);
        }

        $record = $this->findRecordOrFail($type, (int) $id);
        $groups = SavsoftGroup::orderBy('gid')->get();

        // مصفوفة gids المحددة مسبقاً للمتدرب
        $selectedGids = $type === self::TYPE_TRAINEE
            ? SavsoftGroup::parseGids($record->gid)
            : [];

        return view('users.edit', compact('type', 'record', 'groups', 'selectedGids'));
    }

    // -------------------------------------------------------
    // Update
    // -------------------------------------------------------
    public function update(Request $request, $id)
    {
        $type = $this->normalizeType($request->input('type', $request->query('type', '')));
        if ($type === '') {
            throw ValidationException::withMessages(['type' => 'نوع الحساب غير صحيح']);
        }

        $record = $this->findRecordOrFail($type, (int) $id);

        $data = $this->validateUpdate($request, $type);

        $this->ensureEmailUniqueAcrossTables($data['email'], $type, (int) $record->id);

        DB::transaction(function () use ($type, $record, $data) {

            if (!empty($data['password'])) {
                $data['password'] = md5($data['password']);
            } else {
                unset($data['password']);
            }

            if ($type === self::TYPE_TRAINEE) {
                if (isset($data['training_no'])) {
                    $this->ensureTrainingNoUnique($data['training_no'], (int) $record->id);
                }

                // تحويل gids إلى CSV
                $data['gid'] = SavsoftGroup::encodeGids(
                    array_map('intval', (array) ($data['gids'] ?? []))
                ) ?: '0';

                unset($data['gids']);
            } else {
                if (isset($data['academic_no'])) {
                    $this->ensureAcademicNoUnique($data['academic_no'], (int) $record->id);
                }
            }

            $record->update($data);
        });

        return redirect()->route('users.index', ['type' => $type])
            ->with('success', 'تم تحديث البيانات بنجاح');
    }

    // -------------------------------------------------------
    // Destroy
    // -------------------------------------------------------
    public function destroy(Request $request, $id)
    {
        $type = $this->normalizeType($request->input('type', $request->query('type', '')));
        if ($type === '') {
            throw ValidationException::withMessages(['type' => 'نوع الحساب غير صحيح']);
        }

        $record = $this->findRecordOrFail($type, (int) $id);
        $record->delete();

        return redirect()->route('users.index', ['type' => $type])
            ->with('success', 'تم حذف الحساب بنجاح');
    }

    // -------------------------------------------------------
    // Private Helpers
    // -------------------------------------------------------

    private function normalizeType($type): string
    {
        $t = strtolower(trim((string) $type));
        return in_array($t, [self::TYPE_TRAINEE, self::TYPE_TRAINER], true) ? $t : '';
    }

    private function findRecordOrFail(string $type, int $id)
    {
        return $type === self::TYPE_TRAINEE
            ? Trainee::findOrFail($id)
            : Trainer::findOrFail($id);
    }

    private function validateCreate(Request $request, string $type): array
    {
        $base = [
            'type'            => 'required|in:trainee,trainer',
            'email'           => 'required|email|max:190',
            'password'        => 'required|string|min:4|max:190',
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'required|string|max:100',
            'department_name' => 'required|string|max:255',
        ];

        if ($type === self::TYPE_TRAINEE) {
            $base['training_no']    = 'required|string|max:50';
            $base['specialty_name'] = 'required|string|max:255';
            $base['gids']           = 'nullable|array';
            $base['gids.*']         = 'integer';
        } else {
            $base['academic_no'] = 'required|string|max:50';
        }

        return $request->validate($base);
    }

    private function validateUpdate(Request $request, string $type): array
    {
        $base = [
            'type'            => 'required|in:trainee,trainer',
            'email'           => 'required|email|max:190',
            'password'        => 'nullable|string|min:4|max:190',
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'required|string|max:100',
            'department_name' => 'required|string|max:255',
            'is_active'       => 'nullable|in:0,1',
        ];

        if ($type === self::TYPE_TRAINEE) {
            $base['training_no']    = 'required|string|max:50';
            $base['specialty_name'] = 'required|string|max:255';
            $base['gids']           = 'nullable|array';
            $base['gids.*']         = 'integer';
        } else {
            $base['academic_no'] = 'required|string|max:50';
        }

        return $request->validate($base);
    }

    private function ensureEmailUniqueAcrossTables(string $email, ?string $selfType = null, ?int $selfId = null): void
    {
        $email = trim($email);

        $inTrainees = Trainee::query()
            ->where('email', $email)
            ->when($selfType === self::TYPE_TRAINEE && $selfId, fn($q) => $q->where('id', '!=', $selfId))
            ->exists();

        $inTrainers = Trainer::query()
            ->where('email', $email)
            ->when($selfType === self::TYPE_TRAINER && $selfId, fn($q) => $q->where('id', '!=', $selfId))
            ->exists();

        if ($inTrainees || $inTrainers) {
            throw ValidationException::withMessages(['email' => 'هذا الإيميل مستخدم مسبقاً']);
        }
    }

    private function ensureTrainingNoUnique(string $trainingNo, ?int $selfId = null): void
    {
        $q = Trainee::query()->where('training_no', trim($trainingNo));
        if ($selfId) $q->where('id', '!=', $selfId);
        if ($q->exists()) {
            throw ValidationException::withMessages(['training_no' => 'الرقم التدريبي مستخدم مسبقاً']);
        }
    }

    private function ensureAcademicNoUnique(string $academicNo, ?int $selfId = null): void
    {
        $q = Trainer::query()->where('academic_no', trim($academicNo));
        if ($selfId) $q->where('id', '!=', $selfId);
        if ($q->exists()) {
            throw ValidationException::withMessages(['academic_no' => 'الرقم الأكاديمي مستخدم مسبقاً']);
        }
    }
}
