<?php

namespace App\Http\Controllers\V1\AdminBranch;

use App\Exports\WellTestsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\WellTestRequest;
use App\Models\Project;
use App\Models\WellTest;
use App\Models\WellTestType;
use App\Services\WellTestSchemaService;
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
        'method',
        'avg_qpet_bbpd',
        'avg_qpet_bnpd',
        'avg_h2o_bsw',
        'avg_qgas_form',
        'avg_rgp',
    ];

    public function __construct(private WellTestSchemaService $schemaService)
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
        $wellTestTypeId = $request->query('well_test_type_id');

        $wellTestsQuery = $this->getFilteredQuery($request);
        [$sortBy, $sortDir] = $this->applySort($wellTestsQuery, $request, self::SORTABLE_COLUMNS, 'test_date', 'desc');

        $wellTests = $wellTestsQuery->paginate(15)->appends($request->query());
        $wellTestTypes = WellTestType::where('is_active', true)->orderBy('id')->get();

        return view('V1.AdminBranch.WellTests.index', compact(
            'wellTests',
            'wellTestTypes',
            'wellTestTypeId',
            'query',
            'from',
            'to',
            'sortBy',
            'sortDir'
        ));
    }

    public function create()
    {
        $wellTestTypes = WellTestType::where('is_active', true)->orderBy('id')->get();
        $projectsWithContract = $this->projectsWithContract();

        return view('V1.AdminBranch.WellTests.create', compact(
            'wellTestTypes',
            'projectsWithContract'
        ));
    }

    public function store(WellTestRequest $request)
    {
        try {
            $payload = $this->buildPayload($request);
            $payload['branch_id'] = $this->currentBranchId();

            WellTest::create($payload);

            return $this->alertSuccess(self::INDEX, 'Prueba a pozo registrada.');
        } catch (\Throwable $th) {
            info($th->getMessage());
            return $this->alertError(self::INDEX, 'Error al registrar la prueba a pozo: ' . $th->getMessage());
        }
    }

    public function show(WellTest $prueba_pozo)
    {
        abort_if($prueba_pozo->branch_id !== $this->currentBranchId(), 403);

        $prueba_pozo->load(['type', 'project.customer']);

        return view('V1.AdminBranch.WellTests.show', ['wellTest' => $prueba_pozo]);
    }

    public function edit(WellTest $prueba_pozo)
    {
        abort_if($prueba_pozo->branch_id !== $this->currentBranchId(), 403);

        $prueba_pozo->load(['type', 'project.customer']);
        $wellTestTypes = WellTestType::where('is_active', true)->orderBy('id')->get();
        $projectsWithContract = $this->projectsWithContract();

        return view('V1.AdminBranch.WellTests.edit', [
            'wellTest' => $prueba_pozo,
            'wellTestTypes' => $wellTestTypes,
            'projectsWithContract' => $projectsWithContract,
        ]);
    }

    public function update(WellTestRequest $request, WellTest $prueba_pozo)
    {
        abort_if($prueba_pozo->branch_id !== $this->currentBranchId(), 403);

        try {
            $payload = $this->buildPayload($request);
            $prueba_pozo->update($payload);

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

    /**
     * Construye y normaliza el payload a persistir en well_tests.
     *
     * @return array<string, mixed>
     */
    private function buildPayload(WellTestRequest $request): array
    {
        $data = $request->validated();
        unset($data['values']);

        $branchId = $this->currentBranchId();

        if (!empty($data['project_id'])) {
            $project = Project::with('customer')
                ->where('branch_id', $branchId)
                ->find($data['project_id']);

            if ($project) {
                $data['contract_number'] = $project->contract_number;
                $data['contract_name'] = $project->name;
                $data['client_name'] = $project->customer->name ?? ($data['client_name'] ?? '');
            } else {
                $data['project_id'] = null;
            }
        }

        $type = WellTestType::findOrFail($data['well_test_type_id']);

        if ($type->code !== 'gas_lift') {
            $data['gas_lift_orifice'] = null;
        }

        if ($type->code !== 'flujo_natural') {
            $data['choke_diameter'] = null;
        }

        $dynamicValues = $this->schemaService->evaluateAndNormalize($type, $request->input('values', []));
        $summaryColumns = $this->schemaService->extractSummaryColumns($dynamicValues);

        return array_merge($data, $summaryColumns, [
            'method' => $type->name,
            'dynamic_values' => $dynamicValues,
        ]);
    }

    private function getFilteredQuery(Request $request)
    {
        $branchId = $this->currentBranchId();
        $from = $request->query('from');
        $to = $request->query('to');
        $search = $request->query('query');
        $wellTestTypeId = $request->query('well_test_type_id');

        return WellTest::query()
            ->with('type')
            ->where('branch_id', $branchId)
            ->when($wellTestTypeId, fn ($q) => $q->where('well_test_type_id', $wellTestTypeId))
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

    private function projectsWithContract()
    {
        return Project::with('customer')
            ->where('branch_id', $this->currentBranchId())
            ->whereNotNull('contract_number')
            ->where('contract_number', '!=', '')
            ->orderBy('name')
            ->get();
    }

    private function currentBranchId(): int
    {
        return (int) (session('branch')->id ?? 1);
    }
}
