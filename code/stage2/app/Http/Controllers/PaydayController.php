<?php
namespace App\Http\Controllers;

use App\Models\{AllocationRule, Income, TransferBatch};
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\{JsonResponse, Request};
use Illuminate\Support\Facades\DB;
use JsonException;
use PDOException;

class PaydayController extends Controller
{
    private function error(string $name, int $status): JsonResponse
    {
        return response()->json(['error' => $name], $status);
    }

    private function data(Request $request): array|JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return $this->error('invalid_json', 400);
        }

        return is_array($data) ? $data : $this->error('invalid_input', 422);
    }

    public function health(): JsonResponse
    {
        try {
            DB::connection()->getPdo();
        } catch (PDOException) {
            return $this->error('database_unavailable', 503);
        }

        return response()->json([
            'project' => 'Payday Preferred',
            'php' => PHP_VERSION,
            'database_connected' => true,
        ]);
    }

    public function income(Request $request): JsonResponse
    {
        $data = $this->data($request);
        if ($data instanceof JsonResponse) {
            return $data;
        }

        $amount = $data['amount_cents'] ?? null;
        $description = $data['description'] ?? '';
        // I use whole cents so calculations do not depend on decimal rounding.
        if (!is_int($amount) || $amount < 1 || $amount > 100000000) {
            return $this->error('invalid_amount', 422);
        }
        if (!is_string($description) || strlen($description) > 255) {
            return $this->error('invalid_description', 422);
        }

        try {
            $income = Income::create(['amount_cents' => $amount, 'description' => $description]);
        } catch (PDOException) {
            return $this->error('income_save_failed', 500);
        }

        return response()->json([
            'id' => (int) $income->id, 'amount_cents' => $income->amount_cents,
            'description' => $income->description,
        ], 201);
    }

    public function saveRules(Request $request): JsonResponse
    {
        $data = $this->data($request);
        if ($data instanceof JsonResponse) {
            return $data;
        }

        $destinations = $data['destinations'] ?? null;
        if (!is_array($destinations) || !array_is_list($destinations) || $destinations === []) {
            return $this->error('invalid_destinations', 422);
        }

        $labels = [];
        $rules = [];
        $total = 0;
        foreach ($destinations as $destination) {
            $label = $destination['label'] ?? null;
            $percentage = $destination['percentage'] ?? null;
            if (!is_string($label) || trim($label) === '' || isset($labels[$label])
                || !is_int($percentage) || $percentage < 0 || $percentage > 100) {
                return $this->error('invalid_destination', 422);
            }
            $labels[$label] = true;
            $rules[] = ['label' => $label, 'percentage' => $percentage];
            $total += $percentage;
        }
        if ($total !== 100) {
            return $this->error('invalid_percentage_total', 422);
        }

        // I only replace the saved rules after the new set passes every check.
        AllocationRule::updateOrCreate(['id' => 1], ['destinations' => $rules]);
        return response()->json(['destinations' => $rules]);
    }

    public function preview(Request $request): JsonResponse
    {
        return $this->distribute($request, false);
    }

    public function simulate(Request $request): JsonResponse
    {
        return $this->distribute($request, true);
    }

    private function distribute(Request $request, bool $simulate): JsonResponse
    {
        $data = $this->data($request);
        if ($data instanceof JsonResponse) {
            return $data;
        }

        $incomeId = $data['income_id'] ?? null;
        if (!is_int($incomeId) || $incomeId < 1) {
            return $this->error('invalid_income_id', 422);
        }
        $income = Income::find($incomeId);
        if ($income === null) {
            return $this->error('income_not_found', 404);
        }
        $rules = AllocationRule::find(1);
        if ($rules === null) {
            return $this->error('allocation_rules_required', 422);
        }

        $total = $income->amount_cents;
        $entries = $this->calculateEntries($total, $rules->destinations);
        if (!$simulate) {
            return response()->json(['entries' => $entries, 'total_cents' => $total]);
        }

        // One database row saves the whole batch. The unique income ID blocks duplicates.
        try {
            $batch = $income->transferBatch()->create(['total_cents' => $total, 'entries' => $entries]);
        } catch (UniqueConstraintViolationException) {
            return $this->error('transfer_already_simulated', 409);
        }

        return response()->json($this->batch($batch), 201);
    }

    private function calculateEntries(int $total, array $rules): array
    {
        $entries = $remainders = [];
        $remaining = $total;
        foreach ($rules as $index => $rule) {
            $product = $total * $rule['percentage'];
            $amount = intdiv($product, 100);
            $entries[] = ['label' => $rule['label'], 'amount_cents' => $amount];
            $remainders[$index] = $product % 100;
            $remaining -= $amount;
        }

        // Leftover cents go to the largest remainders. Ties keep the saved order.
        arsort($remainders);
        foreach (array_slice(array_keys($remainders), 0, $remaining) as $index) {
            $entries[$index]['amount_cents']++;
        }
        return $entries;
    }

    public function history(Request $request): JsonResponse
    {
        $limit = filter_var($request->query('limit', '100'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 100],
        ]);
        if ($limit === false) {
            return $this->error('invalid_limit', 422);
        }

        $batches = TransferBatch::query()->latest('id')->limit($limit)->get();
        return response()->json(['batches' => $batches->map(fn ($batch) => $this->batch($batch))->all()]);
    }

    public function detail(string $id): JsonResponse
    {
        $batch = TransferBatch::find($id);
        return $batch ? response()->json($this->batch($batch)) : $this->error('batch_not_found', 404);
    }

    private function batch(TransferBatch $batch): array
    {
        return [
            'batch_id' => (int) $batch->id,
            'income_id' => $batch->income_id,
            'total_cents' => $batch->total_cents,
            'entries' => $batch->entries,
            'simulated' => true,
        ];
    }
}
