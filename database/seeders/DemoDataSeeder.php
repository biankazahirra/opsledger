<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Lhstp;
use App\Models\PurchaseRequest;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vendor;
use App\Services\BudgetService;
use App\Services\ContractService;
use App\Services\LhstpService;
use App\Services\PurchaseRequestService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Demo data can only be seeded in a local or testing environment.');
        }

        $actor = User::where('username', 'admin')->firstOrFail();

        DB::transaction(function () use ($actor): void {
            if (Contract::withTrashed()->exists() || PurchaseRequest::withTrashed()->exists()) {
                throw new RuntimeException('Use a fresh demo database to avoid mixing example records with existing records.');
            }

            $department = Department::firstOrCreate(['name' => 'Accounting Department'], ['is_active' => true]);
            $unit = Unit::firstOrCreate(['unit_name' => 'Unit'], ['is_active' => true]);
            $vendor = Vendor::create([
                'company_name' => 'Vendor Contoh A (Fiktif)',
                'company_address' => 'Alamat Fiktif 001, Kota Contoh',
                'is_active' => true,
            ]);

            $month = today()->startOfMonth();
            $date = $month->toDateString();

            $prService = app(PurchaseRequestService::class);
            $pr = $prService->create([
                'recipient_department_id' => $department->id,
                'subject' => 'Pengadaan perangkat kerja (Contoh)',
                'pr_date' => $date,
                'category' => 'Fixed Asset',
                'items' => [
                    ['budget_name' => 'Monitor', 'quantity' => '3', 'unit_price' => '1500000'],
                    ['budget_name' => 'Keyboard', 'quantity' => '3', 'unit_price' => '250000'],
                ],
            ], $actor);
            $prService->finalize($pr, $actor);
            $prService->create([
                'recipient_department_id' => $department->id,
                'subject' => 'Kebutuhan alat tulis (Contoh)',
                'pr_date' => $date,
                'category' => 'Office Supplies',
                'items' => [['budget_name' => 'Kertas A4', 'quantity' => '10', 'unit_price' => '60000']],
            ], $actor);

            app(BudgetService::class)->create([
                'work_name' => 'Perangkat kerja (Contoh)',
                'rab_date' => $date,
                'items' => [
                    ['budget_name' => 'Monitor', 'description' => 'Contoh spesifikasi', 'quantity' => '3', 'unit_id' => $unit->id, 'unit_price' => '1500000'],
                    ['budget_name' => 'Keyboard', 'description' => '', 'quantity' => '3', 'unit_id' => $unit->id, 'unit_price' => '250000'],
                ],
            ], $actor);

            $contract = app(ContractService::class)->create([
                'po_number' => 'PO/DEMO/001',
                'contract_date' => $date,
                'vendor_id' => $vendor->id,
                'work_name' => 'Layanan pemeliharaan perangkat (Contoh)',
                'representative_name' => 'Perwakilan Fiktif A',
                'representative_position' => 'Perwakilan Vendor',
                'start_date' => $date,
                'end_date' => $month->copy()->addMonths(12)->subDay()->toDateString(),
                'contract_value' => '12000000',
                'ppn_status' => Contract::PPN_EXCLUDED,
                'payment_method' => Contract::PAYMENT_MONTHLY,
                'monthly_payment_amount' => '1000000',
            ], $actor);

            $lhstp = app(LhstpService::class)->create([
                'contract_id' => $contract->id,
                'lhstp_number' => 'LHSTP/DEMO/001',
                'lhstp_date' => $date,
                'work_period' => $month->locale('id')->translatedFormat('F Y'),
                'realization_start' => $date,
                'realization_end' => $date,
                'reference_document_type' => Lhstp::REFERENCE_BERITA_ACARA,
                'reference_document_number' => 'BA/DEMO/001',
                'reference_document_date' => $date,
                'payment_amount' => '1000000',
                'ppn_rate' => '12',
                'work_conclusion' => 'Contoh pekerjaan diterima.',
                'payment_terms' => 'Contoh pembayaran bulanan.',
                'cost_center' => Lhstp::DEFAULT_COST_CENTER,
                'confirm_exceed' => '1',
            ], $actor);
            app(LhstpService::class)->finalize($lhstp, $actor);
        });
    }
}
