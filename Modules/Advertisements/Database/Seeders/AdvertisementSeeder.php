<?php

namespace Modules\Advertisements\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Advertisements\Models\Advertisement;
use Modules\Advertisements\Models\LoanOffer;
use Modules\Banks\Models\Bank;
use Modules\Banks\Models\BankLoanProduct;
use Modules\Banks\Models\LoanProduct;
use App\Models\Province;
use App\Models\City;

class AdvertisementSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('advertisements') || ! Schema::hasTable('loan_offers') || ! Schema::hasTable('banks')) {
            $this->command?->info('Required advertisement, loan_offers or banks tables are missing. Run migrations first.');
            return;
        }

        $userNames = [
            'علی رضایی',
            'فاطمه موسوی',
            'محمد نجفی',
            'سارا کمالی',
            'مهدی امیری',
        ];

        $users = collect($userNames)->map(function (string $name, int $index) {
            return User::firstOrCreate(
                ['email' => sprintf('ads_test_user_%d@example.com', $index + 1)],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        });

        $banks = Bank::query()
            ->whereIn('code', ['melli', 'mellat', 'saderat', 'parsian', 'pasargad'])
            ->orderBy('code')
            ->get();

        if ($banks->isEmpty()) {
            $banks = Bank::query()->orderBy('code')->get();
        }

        if ($banks->isEmpty()) {
            $this->command?->info('No banks found for advertisement seeding.');
            return;
        }

        if (Schema::hasTable('bank_loan_products')) {
            $planGroups = BankLoanProduct::query()
                ->whereIn('bank_id', $banks->pluck('id')->all())
                ->orderBy('bank_id')
                ->orderBy('name')
                ->get()
                ->groupBy('bank_id');
        } elseif (Schema::hasTable('loan_products')) {
            $planGroups = LoanProduct::query()
                ->whereIn('bank_id', $banks->pluck('id')->all())
                ->orderBy('bank_id')
                ->orderBy('name')
                ->get()
                ->groupBy('bank_id');
        } else {
            $planGroups = collect();
        }

        $provinceIds = Province::query()->pluck('id')->all();
        $cityIds = City::query()->pluck('id')->all();
        $interestRates = [10.0, 12.0, 14.0, 16.0, 18.0];
        $installments = [12, 24, 36, 48, 60];

        foreach (range(1, 50) as $index) {
            $bank = $banks[(($index - 1) % $banks->count())];
            $planList = $planGroups[$bank->id] ?? collect();
            $plan = $planList->isNotEmpty() ? $planList[(($index - 1) % $planList->count())] : null;
            $user = $users[(($index - 1) % $users->count())];
            $createdAt = now()->subDays(50 - $index);

            $loanProductId = null;
            if ($plan instanceof BankLoanProduct) {
                $loanProductId = $plan->loan_product_id;
            } elseif ($plan instanceof LoanProduct) {
                $loanProductId = $plan->id;
            }

            if (! $loanProductId) {
                $loanProductId = LoanProduct::query()
                    ->where('bank_id', $bank->id)
                    ->value('id');
            }

            if (! $loanProductId) {
                $this->command?->info(sprintf('Skipping advertisement %d: no loan product found for bank %s', $index, $bank->name));
                continue;
            }

            $isVipAndUrgent = $index <= 10;
            $priority = $isVipAndUrgent ? 3 : 0;

            $advertisement = Advertisement::query()->updateOrCreate(
                ['title' => sprintf('آگهی وام تستی %d - %s', $index, $bank->name)],
                [
                    'uuid' => Str::uuid()->toString(),
                    'loan_product_id' => $loanProductId,
                    'seller_user_id' => $user->id,
                    'title' => sprintf('آگهی وام تستی %d - %s', $index, $bank->name),
                    'description' => sprintf('جزئیات آگهی وام تستی شماره %d با بانک %s، شرایط نمایشگاهی.', $index, $bank->name),
                    'price' => 50_000_000 + ((($index - 1) % 10) * 10_000_000),
                    'currency' => 'IRR',
                    'status' => 'Published',
                    'visibility' => 'Public',
                    'priority' => $priority,
                    'published_at' => $createdAt,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]
            );

            // assign a province and city id (cycled from arrays)
            $provinceId = $provinceIds[(($index - 1) % count($provinceIds))];
            $cityId = $cityIds[(($index - 1) % count($cityIds))];

            // persist location ids on the advertisement record
            $advertisement->province_id = $provinceId;
            $advertisement->city_id = $cityId;
            $advertisement->save();

            LoanOffer::query()->updateOrCreate(
                ['advertisement_id' => $advertisement->id],
                [
                    'bank_id' => $bank->id,
                    'loan_plan_id' => $plan?->id,
                    'loan_amount' => 50_000_000 + ((($index - 1) % 10) * 10_000_000),
                    'sale_price' => 52_000_000 + ((($index - 1) % 10) * 11_000_000),
                    'interest_rate' => $interestRates[(($index - 1) % count($interestRates))],
                    'installment_count' => $installments[(($index - 1) % count($installments))],
                    'monthly_installment' => round((52_000_000 + ((($index - 1) % 10) * 11_000_000)) / $installments[(($index - 1) % count($installments))]),
                    'escrow_enabled' => $index % 3 === 0,
                    'is_online' => $index % 2 === 0,
                    'is_in_person' => $index % 2 !== 0,
                    'is_negotiable' => $index % 4 === 0,
                    'vip_guarantee' => $isVipAndUrgent,
                    'contract_ready' => $index % 3 === 0,
                    'transfer_fee' => 0,
                    'additional_cost' => 0,
                ]
            );
        }

        $this->command?->info('Seeded 50 advertisement listings for 5 test users.');
    }
}
