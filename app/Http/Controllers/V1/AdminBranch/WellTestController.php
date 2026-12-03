<?php

namespace App\Http\Controllers\V1\AdminBranch;

use App\Exports\WellTestsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\WellTestRequest;
use App\Models\WellTest;
use App\Traits\AlertResponser;
use App\Traits\Sortable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class WellTestController extends Controller
{
    use AlertResponser;
    use Sortable;

    const INDEX = 'admin.sucursal.well-tests.index';

    const SORTABLE_COLUMNS = [
        'test_date',
        'report_number',
        'well_name',
        'field_name',
        'client_name',
        'avg_qpet_btpd',
        'avg_qpet_bnpd',
        'avg_h2o_bsw',
    ];

    public function __construct()
    {
        $basePermission = 'Prueba Pozos';
        $this->middleware('permission:' . $basePermission . ' Crear')->only(['create', 'store']);
        $this->middleware('permission:' . $basePermission . ' Editar')->only(['edit', 'update']);
        $this->middleware('permission:' . $basePermission . ' Eliminar')->only('destroy');
        $this->middleware('permission:' . $basePermission . ' Ver')->except(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $query = $request->query('query');
        $from = $request->query('from');
        $to = $request->query('to');

        $wellTestsQuery = $this->getFilteredQuery($request);
        [$sortBy, $sortDir] = $this->applySort($wellTestsQuery, $request, self::SORTABLE_COLUMNS, 'test_date', 'desc');

        $wellTests = $wellTestsQuery->paginate(15)->appends($request->query());

        return view('V1.AdminBranch.WellTests.index', compact(
            'wellTests',
            'query',
            'from',
            'to',
            'sortBy',
            'sortDir'
        ));
    }

    public function create()
    {
        return view('V1.AdminBranch.WellTests.create');
    }

    public function store(WellTestRequest $request)
    {
        try {
            $data = $request->validated();
            $data['branch_id'] = $this->currentBranchId();

            WellTest::create($data);

            return $this->alertSuccess(self::INDEX, 'Prueba a pozo registrada.');
        } catch (\Throwable $th) {
            info($th->getMessage());
            return $this->alertError(self::INDEX, 'Error al registrar la prueba a pozo: ' . $th->getMessage());
        }
    }

    public function show(WellTest $prueba_pozo)
    {
        abort_if($prueba_pozo->branch_id !== $this->currentBranchId(), 403);

        return view('V1.AdminBranch.WellTests.show', ['wellTest' => $prueba_pozo]);
    }

    public function edit(WellTest $prueba_pozo)
    {
        abort_if($prueba_pozo->branch_id !== $this->currentBranchId(), 403);

        return view('V1.AdminBranch.WellTests.edit', ['wellTest' => $prueba_pozo]);
    }

    public function update(WellTestRequest $request, WellTest $prueba_pozo)
    {
        abort_if($prueba_pozo->branch_id !== $this->currentBranchId(), 403);

        try {
            $prueba_pozo->update($request->validated());

            return $this->alertSuccess(self::INDEX, 'Prueba a pozo actualizada.');
        } catch (\Throwable $th) {
            info($th->getMessage());
            return $this->alertError(self::INDEX, 'Error al actualizar la prueba a pozo: ' . $th->getMessage());
        }
    }

    public function destroy(WellTest $prueba_pozo)
    {
        abort_if($prueba_pozo->branch_id !== $this->currentBranchId(), 403);

        try {
            $prueba_pozo->delete();

            return $this->alertSuccess(self::INDEX, 'Prueba a pozo eliminada.');
        } catch (\Throwable $th) {
            info($th->getMessage());
            return $this->alertError(self::INDEX, 'Error al eliminar la prueba a pozo.');
        }
    }

    public function export(Request $request)
    {
        $wellTestsQuery = $this->getFilteredQuery($request);
        $this->applySort($wellTestsQuery, $request, self::SORTABLE_COLUMNS, 'test_date', 'desc');
        $records = $wellTestsQuery->get();

        return Excel::download(
            new WellTestsExport($records),
            'prueba-a-pozos-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function getFilteredQuery(Request $request)
    {
        $branchId = $this->currentBranchId();
        $from = $request->query('from');
        $to = $request->query('to');
        $search = $request->query('query');

        return WellTest::query()
            ->where('branch_id', $branchId)
            ->when($from, fn ($q) => $q->whereDate('test_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('test_date', '<=', $to))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('well_name', 'like', "%{$search}%")
                        ->orWhere('field_name', 'like', "%{$search}%")
                        ->orWhere('client_name', 'like', "%{$search}%")
                        ->orWhere('contract_name', 'like', "%{$search}%")
                        ->orWhere('contract_number', 'like', "%{$search}%")
                        ->orWhere('report_number', 'like', "%{$search}%");
                });
            });
    }

    private function currentBranchId(): int
    {
        return (int) (session('branch')->id ?? 1);
    }
}
