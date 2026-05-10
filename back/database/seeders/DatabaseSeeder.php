<?php

namespace Database\Seeders;

use App\Enums\BudgetStatus;
use App\Enums\ContactField;
use App\Enums\TaxRegime;
use App\Enums\UserRole;
use App\Models\Budget;
use App\Models\BudgetItem;
use App\Models\BudgetType;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Project;
use App\Models\ProjectProposal;
use App\Models\ProjectProposalItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Criando dados ficticios para o ambiente publico...');

        $company = $this->createCompany();
        $admin = $this->createDemoAdmin($company);
        $customers = $this->createCustomers($company);
        $projects = $this->createProjects($company, $customers);
        $budgetTypes = $this->createBudgetTypes();

        $atlasBudget = $this->createEstimate(
            company: $company,
            project: $projects['atlas'],
            budgetType: $budgetTypes['general'],
            status: BudgetStatus::FINALIZED,
            items: [
                ['description' => 'Facade panel supply', 'unit' => 'm2', 'quantity' => 120, 'unit_price' => 145.50],
                ['description' => 'Installation labor', 'unit' => 'day', 'quantity' => 12, 'unit_price' => 680.00],
                ['description' => 'Site logistics', 'unit' => 'service', 'quantity' => 1, 'unit_price' => 1850.00],
            ],
            simpleAdjustment: 950.00
        );

        $this->createEstimate(
            company: $company,
            project: $projects['northwind'],
            budgetType: $budgetTypes['renovation'],
            status: BudgetStatus::DRAFT,
            items: [
                ['description' => 'Interior cladding panels', 'unit' => 'm2', 'quantity' => 84, 'unit_price' => 132.00],
                ['description' => 'Finishing accessories', 'unit' => 'set', 'quantity' => 6, 'unit_price' => 220.00],
                ['description' => 'Crew mobilization', 'unit' => 'service', 'quantity' => 1, 'unit_price' => 980.00],
            ],
            simpleAdjustment: 320.00
        );

        $this->createQuote(
            project: $projects['atlas'],
            title: 'Project Atlas Quote',
            clientName: $projects['atlas']->customer?->name ?? 'Acme Construction',
            issueDate: '2026-01-15',
            validityDays: 15,
            items: [
                ['description' => 'Facade panel supply', 'unit' => 'm2', 'quantity' => 120, 'unit_price' => 145.50],
                ['description' => 'Installation labor', 'unit' => 'day', 'quantity' => 12, 'unit_price' => 680.00],
            ],
            simpleAdjustment: 750.00
        );

        $this->command->info(sprintf(
            'Seed publico criado com sucesso. Usuario demo: %s / password',
            $admin->email
        ));
    }

    private function createCompany(): Company
    {
        $company = Company::create([
            'name' => 'Demo Company LLC',
            'fantasy_name' => 'Smart Budget Platform',
            'email' => 'demo@example.com',
            'phone' => '0000-0000',
            'cnpj' => null,
            'cpf' => null,
            'tax_regime' => TaxRegime::PRESUMED_PROFIT,
            'description' => 'Fictional company used in the public portfolio demo.',
            'opening_date' => '2024-01-01',
            'is_active' => true,
        ]);

        $company->addresses()->create([
            'street' => 'Example Avenue',
            'number' => '100',
            'complement' => 'Suite Demo',
            'district' => 'Central District',
            'city' => 'Demo City',
            'state' => 'SP',
            'zip_code' => '00000-000',
            'country' => 'BR',
            'is_primary' => true,
        ]);

        $company->contacts()->createMany([
            [
                'field' => ContactField::EMAIL,
                'value' => 'demo@example.com',
            ],
            [
                'field' => ContactField::WEBSITE,
                'value' => 'https://example.com',
            ],
            [
                'field' => ContactField::LINKEDIN,
                'value' => 'https://example.com/company/smart-budget-platform',
            ],
        ]);

        return $company;
    }

    private function createDemoAdmin(Company $company): User
    {
        $admin = User::create([
            'name' => 'Demo Admin',
            'email' => 'demo@example.com',
            'role' => UserRole::ADMIN,
            'password' => Hash::make('password'),
            'cpf' => null,
            'phone' => null,
            'is_active' => true,
            'is_admin' => true,
            'company_id' => $company->id,
        ]);

        $admin->contacts()->create([
            'field' => ContactField::EMAIL,
            'value' => 'demo@example.com',
        ]);

        return $admin;
    }

    private function createCustomers(Company $company): array
    {
        $acme = Customer::create([
            'name' => 'Acme Construction',
            'email' => 'acme@example.com',
            'phone' => '0000-0001',
            'cnpj' => null,
            'cpf' => null,
            'company_id' => $company->id,
        ]);

        $northwind = Customer::create([
            'name' => 'Northwind Supplies',
            'email' => 'northwind@example.com',
            'phone' => '0000-0002',
            'cnpj' => null,
            'cpf' => null,
            'company_id' => $company->id,
        ]);

        return [
            'acme' => $acme,
            'northwind' => $northwind,
        ];
    }

    private function createProjects(Company $company, array $customers): array
    {
        $atlas = Project::create([
            'name' => 'Project Atlas',
            'description' => 'Exterior renovation demo project for the public portfolio.',
            'customer_id' => $customers['acme']->id,
            'company_id' => $company->id,
        ]);

        $aurora = Project::create([
            'name' => 'Project Aurora',
            'description' => 'Interior upgrade demo project for estimate and quote workflows.',
            'customer_id' => $customers['northwind']->id,
            'company_id' => $company->id,
        ]);

        return [
            'atlas' => $atlas,
            'northwind' => $aurora,
        ];
    }

    private function createBudgetTypes(): array
    {
        $general = BudgetType::firstOrCreate(
            ['name' => 'General Estimate'],
            ['description' => 'Simple estimate type for the public demo.']
        );

        $renovation = BudgetType::firstOrCreate(
            ['name' => 'Renovation Quote'],
            ['description' => 'Simple quote category for the public demo.']
        );

        return [
            'general' => $general,
            'renovation' => $renovation,
        ];
    }

    private function createEstimate(
        Company $company,
        Project $project,
        BudgetType $budgetType,
        BudgetStatus $status,
        array $items,
        float $simpleAdjustment
    ): Budget {
        $subtotal = round(collect($items)->sum(fn (array $item) => $item['quantity'] * $item['unit_price']), 2);
        $totalQuantity = round(collect($items)->sum('quantity'), 2);
        $total = round($subtotal + $simpleAdjustment, 2);
        $unitPrice = $totalQuantity > 0 ? round($total / $totalQuantity, 2) : 0;

        $budget = Budget::create([
            'project_id' => $project->id,
            'budget_type_id' => $budgetType->id,
            'area' => $totalQuantity,
            'area_to_buy' => $totalQuantity,
            'losses' => 0,
            'optimization' => 0,
            'direct_cost' => $subtotal,
            'indirect_cost' => $simpleAdjustment,
            'unit_price' => $unitPrice,
            'final_price' => $total,
            'status' => $status,
            'company_id' => $company->id,
        ]);

        foreach (array_values($items) as $index => $item) {
            BudgetItem::create([
                'uuid' => (string) Str::uuid(),
                'budget_id' => $budget->id,
                'group_key' => 'estimate',
                'code' => (string) ($index + 1),
                'description' => $item['description'],
                'unit' => $item['unit'],
                'unit_cost' => $item['unit_price'],
                'rate' => 1,
                'quantity' => $item['quantity'],
                'total' => round($item['quantity'] * $item['unit_price'], 2),
                'is_manual' => true,
                'sort_order' => $index + 1,
            ]);
        }

        return $budget;
    }

    private function createQuote(
        Project $project,
        string $title,
        string $clientName,
        string $issueDate,
        int $validityDays,
        array $items,
        float $simpleAdjustment
    ): ProjectProposal {
        $subtotal = round(collect($items)->sum(fn (array $item) => $item['quantity'] * $item['unit_price']), 2);
        $total = round($subtotal + $simpleAdjustment, 2);

        $proposal = ProjectProposal::create([
            'project_id' => $project->id,
            'proposal_number' => '1001',
            'title' => $title,
            'client_name' => $clientName,
            'issue_date' => $issueDate,
            'validity_days' => $validityDays,
            'total_value' => $total,
            'simple_adjustment' => $simpleAdjustment,
            'additional_information' => 'Demo quote generated from fictional public seed data.',
            'version' => 1,
        ]);

        foreach (array_values($items) as $index => $item) {
            ProjectProposalItem::create([
                'uuid' => (string) Str::uuid(),
                'project_proposal_id' => $proposal->id,
                'group_key' => 'quote',
                'code' => (string) ($index + 1),
                'description' => $item['description'],
                'unit' => $item['unit'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => round($item['quantity'] * $item['unit_price'], 2),
                'sort_order' => $index + 1,
            ]);
        }

        return $proposal;
    }
}
