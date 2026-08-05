<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Client;
use Modules\Client\Entities\ClientIdentification;
use Modules\Client\Entities\ClientNextOfKin;
use Modules\Client\Entities\ClientsAssets;
use Modules\Client\Entities\ClientsCashFlow;
use Modules\Client\Entities\ClientsDebt;
use Modules\Client\Entities\ClientsExpenses;
use Modules\Core\Entities\Currency;
use Modules\User\Entities\User;

class Loan extends Model
{
    protected $fillable = [
        'id',
        'created_by_id',
        'client_type',
        'client_id',
        'group_id',
        'branch_id',
        'currency_id',
        'loan_product_id',
        'loan_transaction_processing_strategy_id',
        'fund_id',
        'loan_purpose_id',
        'loan_officer_id',
        'linked_savings_id',
        'loan_disbursement_channel_id',
        'submitted_on_date',
        'submitted_by_user_id',
        'approved_on_date',
        'approved_by_user_id',
        'approved_notes',
        'expected_disbursement_date',
        'expected_first_payment_date',
        'first_payment_date',
        'expected_maturity_date',
        'disbursed_on_date',
        'disbursed_by_user_id',
        'disbursed_notes',
        'rejected_on_date',
        'rejected_by_user_id',
        'rejected_notes',
        'written_off_on_date',
        'written_off_by_user_id',
        'written_off_notes',
        'closed_on_date',
        'closed_by_user_id',
        'closed_notes',
        'rescheduled_on_date',
        'rescheduled_by_user_id',
        'rescheduled_notes',
        'restructure_on_date',
        'restructure_amount',
        'restructure_by_user_id',
        'restructure_status',
        'withdrawn_on_date',
        'withdrawn_by_user_id',
        'withdrawn_notes',
        'external_id',
        'account_number',
        'principal_orig',
        'principal',
        'applied_amount',
        'approved_amount',
        'interest_rate',
        'decimals',
        'instalment_multiple_of',
        'loan_term',
        'repayment_frequency',
        'repayment_frequency_type',
        'interest_rate_type',
        'enable_balloon_payments',
        'allow_schedule_adjustments',
        'grace_on_principal_paid',
        'grace_on_interest_paid',
        'grace_on_interest_charged',
        'allow_custom_grace_period',
        'allow_topup',
        'interest_methodology',
        'interest_recalculation',
        'amortization_method',
        'interest_calculation_period_type',
        'days_in_year',
        'days_in_month',
        'include_in_loan_cycle',
        'lock_guarantee_funds',
        'auto_allocate_overpayments',
        'allow_additional_charges',
        'auto_disburse',
        'status',
        'disbursement_charges',
        'principal_disbursed_derived',
        'principal_repaid_derived',
        'principal_written_off_derived',
        'principal_outstanding_derived',
        'interest_disbursed_derived',
        'interest_repaid_derived',
        'interest_written_off_derived',
        'interest_waived_derived',
        'interest_outstanding_derived',
        'fees_disbursed_derived',
        'fees_repaid_derived',
        'fees_written_off_derived',
        'fees_waived_derived',
        'fees_outstanding_derived',
        'penalties_disbursed_derived',
        'penalties_repaid_derived',
        'penalties_written_off_derived',
        'penalties_waived_derived',
        'penalties_outstanding_derived',
        'total_disbursed_derived',
        'total_repaid_derived',
        'total_written_off_derived',
        'total_waived_derived',
        'total_outstanding_derived',
        'created_at',
        'updated_at',
        'cycle',
        'principal_frequency',
        'product_cycle',
        'principal_redue',
        'paidoff_date',
        'paidoff_amount',
        'change_loan_officer_old',
        'change_loan_officer_at',
        'second_payment_date',
        'auto_num',
    ];

    public $table = 'loans';

    public function charges()
    {
        return $this->hasMany(LoanLinkedCharge::class, 'loan_id', 'id');
    }

    public function charges_penalty()
    {
        return $this->hasMany(LoanLinkedCharge::class, 'loan_id', 'id')->where('is_penalty', 1);
    }

    public function charges_debur()
    {
        return $this->hasMany(LoanLinkedCharge::class, 'loan_id', 'id')->where('loan_charge_type_id', 1)->where('loan_charge_option_id', 7);
    }

    public function charges_conllect()
    {
        return $this->hasMany(LoanLinkedCharge::class, 'loan_id', 'id')->where('loan_charge_type_id', 3)->where('loan_charge_option_id', 5);
    }

    public function charges_conllect_po()
    {
        return $this->hasMany(LoanLinkedCharge::class, 'loan_id', 'id')->where('loan_charge_type_id', 3)->where('loan_charge_option_id', 7);
    }

    public function clients_assets()
    {
        return $this->hasMany(ClientsAssets::class, 'loan_id', 'id');
    }

    public function clients_expenses()
    {
        return $this->hasMany(ClientsExpenses::class, 'loan_id', 'id');
    }

    public function clients_cash_flow()
    {
        return $this->hasMany(ClientsCashFlow::class, 'loan_id', 'id');
    }

    public function clients_debt()
    {
        return $this->hasMany(ClientsDebt::class, 'loan_id', 'id');
    }

    public function client()
    {
        return $this->hasOne(Client::class, 'id', 'client_id');
    }

    public function identifications()
    {
        return $this->hasMany(ClientIdentification::class, 'client_id', 'client_id')->where('client_identification_type_id', 1);
    }

    public function loan_contract()
    {
        return $this->hasOne(LoanContract::class, 'loan_id', 'id')->where('contract_type_id', 1);
    }

    public function next_of_kins()
    {
        return $this->hasMany(ClientNextOfKin::class, 'client_id', 'client_id');
    }

    public function branch()
    {
        return $this->hasOne(Branch::class, 'id', 'branch_id');
    }

    public function loan_product()
    {
        return $this->hasOne(LoanProduct::class, 'id', 'loan_product_id');
    }

    public function currency()
    {
        return $this->hasOne(Currency::class, 'id', 'currency_id');
    }

    public function loan_officer()
    {
        return $this->hasOne(User::class, 'id', 'loan_officer_id');
    }

    public function loan_purpose()
    {
        return $this->hasOne(LoanPurpose::class, 'id', 'loan_purpose_id');
    }

    public function fund()
    {
        return $this->hasOne(Fund::class, 'id', 'fund_id');
    }

    public function loan_transaction_processing_strategy()
    {
        return $this->hasOne(LoanTransactionProcessingStrategy::class, 'id', 'loan_transaction_processing_strategy_id');
    }

    public function submitted_by()
    {
        return $this->hasOne(User::class, 'id', 'submitted_by_user_id');
    }

    public function approved_by()
    {
        return $this->hasOne(User::class, 'id', 'approved_by_user_id');
    }

    public function loanTransactions()
    {
        return $this->hasMany(LoanTransaction::class, 'loan_id');
    }

    public static function showNumber(string $inputNumber, string $format = 'NUMBER')
    {

        $inputNumber = trim(str_replace(',', '', $inputNumber));
        if ($inputNumber == 0) {
            if ($format == 'WORD') {
                return 'សូន្យ';
            }
            if ($format == 'NUMBER') {
                return 0;
            }
        }
        if (strlen($inputNumber) > 39) {
            return 'លេខក្រៅជួរដែលបានកំណត់ទុក (ទទួលបានតែ ៣៩ ខ្ទង់ប៉ុណ្ណោះ)';
        }

        $digit = [0 => '', 1 => 'ដប់', 2 => 'រយ', 3 => 'ពាន់', 4 => 'ម៉ឺន', 5 => 'សែន',
            6 => 'លាន', 7 => 'លាន', 8 => 'លាន',
            9 => 'ប៊ីលាន', 10 => 'ប៊ីលាន', 11 => 'ប៊ីលាន',
            12 => 'ទ្រីលាន', 13 => 'ទ្រីលាន', 14 => 'ទ្រីលាន',
            15 => 'ក្វាទ្រីលាន', 16 => 'ក្វាទ្រីលាន', 17 => 'ក្វាទ្រីលាន',
            18 => 'គ្វីនទីលាន', 19 => 'គ្វីនទីលាន', 20 => 'គ្វីនទីលាន',
            21 => 'សិចទីលាន', 22 => 'សិចទីលាន', 23 => 'សិចទីលាន',
            24 => 'សិបទីលាន', 25 => 'សិបទីលាន', 26 => 'សិបទីលាន',
            27 => 'អុកទីលាន', 28 => 'អុកទីលាន', 29 => 'អុកទីលាន',
            30 => 'ណូនីលាន', 31 => 'ណូនីលាន', 32 => 'ណូនីលាន',
            33 => 'ដេស៊ីលាន', 34 => 'ដេស៊ីលាន', 35 => 'ដេស៊ីលាន',
            36 => 'អាន់ដេស៊ីលាន', 37 => 'អាន់ដេស៊ីលាន', 38 => 'អាន់ដេស៊ីលាន'];

        $number = [1 => 'មួយ', 2 => 'ពីរ', 3 => 'បី', 4 => 'បួន', 5 => 'ប្រាំ', 6 => 'ប្រាំមួយ', 7 => 'ប្រាំពីរ', 8 => 'ប្រាំបី', 9 => 'ប្រាំបួន'];
        $numberKH = [0 => '០', 1 => '១', 2 => '២', 3 => '៣', 4 => '៤', 5 => '៥', 6 => '៦', 7 => '៧', 8 => '៨', 9 => '៩'];
        $numberTEN = [1 => 'ដប់', 2 => 'ម្ភៃ', 3 => 'សាបសិប', 4 => 'សែសិប', 5 => 'ហាសិប', 6 => 'ហុកសិប', 7 => 'ចិតសិប', 8 => 'ប៉ែតសិប', 9 => 'កៅសិប'];

        $strKH = '';
        $numKH = '';
        for ($i = 0; $i < strlen($inputNumber); $i++) {
            $numKH .= $numberKH[$inputNumber[$i]];
        }
        if (strlen($inputNumber) <= 39) {
            $countDigit = strlen($inputNumber);
            do {
                $superScript = $countDigit - 1;

                $divider = pow(10, (int) ($superScript / 3) * 3);

                $MOD = $superScript % 3;

                if ($MOD == 0) {
                    $RES = (int) ($inputNumber / $divider);
                    if (floor($RES) > 0) {
                        $strKH .= $number[$RES];
                        $strKH .= $digit[$superScript - $MOD];
                    }
                    $countDigit = $countDigit - 1;
                    $startPos = 1;
                } elseif ($MOD == 1) {
                    $RES = (int) ($inputNumber / $divider);
                    $RES1 = (int) $RES / 10;
                    if (floor($RES1) > 0) {
                        $strKH .= $numberTEN[$RES1];
                    }
                    $RES2 = $RES % 10;
                    if (floor($RES2) > 0) {
                        $strKH .= $number[$RES2];
                    }
                    if (floor($RES1) > 0 || floor($RES2) > 0) {
                        $strKH .= $digit[$superScript - $MOD];
                    }
                    $countDigit = $countDigit - 2;
                    $startPos = 2;
                } elseif ($MOD == 2) {
                    $RES = (int) ($inputNumber / $divider);
                    $RES1 = (int) $RES / 100;
                    if (floor($RES1) > 0) {
                        $strKH .= $number[$RES1].$digit[$MOD];
                    }
                    $RES2 = (int) (($RES % 100) / 10);
                    if (floor($RES2) > 0) {
                        $strKH .= $numberTEN[$RES2];
                    }
                    $RES3 = (($RES % 100) % 10);
                    if (floor($RES3) > 0) {
                        $strKH .= $number[$RES3];
                    }
                    if (floor($RES1) > 0 || floor($RES2) > 0 || floor($RES3) > 0) {
                        $strKH .= $digit[$superScript - $MOD];
                    }
                    $countDigit = $countDigit - 3;
                    $startPos = 3;
                }
                $inputNumber = substr($inputNumber, $startPos, $countDigit);
                if ($countDigit == 1) {
                    $strKH .= $number[$inputNumber];
                }
            } while ($countDigit >= 2);

            if ($format == 'WORD') {
                return $strKH;
            }
            if ($format == 'NUMBER') {
                return $numKH;
            }
        } else {
            return 'លេខក្រៅជួរដែលបានកំណត់ទុក (ទទួលបានតែ ៣៩ ខ្ទង់ប៉ុណ្ណោះ)';
        }
    }

    public function disbursed_by()
    {
        return $this->hasOne(User::class, 'id', 'disbursed_by_user_id');
    }

    public function rejected_by()
    {
        return $this->hasOne(User::class, 'id', 'rejected_by_user_id');
    }

    public function written_off_by()
    {
        return $this->hasOne(User::class, 'id', 'written_off_by_user_id');
    }

    public function closed_by()
    {
        return $this->hasOne(User::class, 'id', 'closed_by_user_id');
    }

    public function withdrawn_by()
    {
        return $this->hasOne(User::class, 'id', 'withdrawn_by_user_id');
    }

    public function rescheduled_by()
    {
        return $this->hasOne(User::class, 'id', 'rescheduled_by_user_id');
    }

    public function files()
    {
        return $this->hasMany(LoanFile::class, 'loan_id', 'id');
    }

    public function group()
    {
        return $this->hasOne(LoanGroup::class, 'id', 'group_id');
    }

    public function collateral()
    {
        return $this->hasMany(LoanCollateral::class, 'client_id', 'client_id');
    }

    public function notes()
    {
        return $this->hasMany(LoanNote::class, 'loan_id', 'id')->orderBy('created_at', 'desc');
    }

    public function guarantors()
    {
        return $this->hasMany(LoanGuarantor::class, 'loan_id', 'id')->where('status', 'active')->orderBy('id', 'desc');
    }

    public function repayment_schedules()
    {
        return $this->hasMany(LoanRepaymentSchedule::class, 'loan_id', 'id')->orderBy('due_date', 'asc');
    }

    public function transactions()
    {
        return $this->hasMany(LoanTransaction::class, 'loan_id', 'id')->whereIn('reversed', [0, 1, 2])->orderBy('submitted_on', 'asc')->orderBy('id', 'asc');
    }

    // Format (WORD / NUMBER)
    // Number will be in khmer number
    public static function show(string $inputNumber, string $format = 'WORD')
    {

        $inputNumber = trim(str_replace(',', '', $inputNumber));
        if ($inputNumber == 0) {
            if ($format == 'WORD') {
                return 'សូន្យ';
            }
            if ($format == 'NUMBER') {
                return 0;
            }
        }
        if (strlen($inputNumber) > 39) {
            return 'លេខក្រៅជួរដែលបានកំណត់ទុក (ទទួលបានតែ ៣៩ ខ្ទង់ប៉ុណ្ណោះ)';
        }

        $digit = [0 => '', 1 => 'ដប់', 2 => 'រយ', 3 => 'ពាន់', 4 => 'ម៉ឺន', 5 => 'សែន',
            6 => 'លាន', 7 => 'លាន', 8 => 'លាន',
            9 => 'ប៊ីលាន', 10 => 'ប៊ីលាន', 11 => 'ប៊ីលាន',
            12 => 'ទ្រីលាន', 13 => 'ទ្រីលាន', 14 => 'ទ្រីលាន',
            15 => 'ក្វាទ្រីលាន', 16 => 'ក្វាទ្រីលាន', 17 => 'ក្វាទ្រីលាន',
            18 => 'គ្វីនទីលាន', 19 => 'គ្វីនទីលាន', 20 => 'គ្វីនទីលាន',
            21 => 'សិចទីលាន', 22 => 'សិចទីលាន', 23 => 'សិចទីលាន',
            24 => 'សិបទីលាន', 25 => 'សិបទីលាន', 26 => 'សិបទីលាន',
            27 => 'អុកទីលាន', 28 => 'អុកទីលាន', 29 => 'អុកទីលាន',
            30 => 'ណូនីលាន', 31 => 'ណូនីលាន', 32 => 'ណូនីលាន',
            33 => 'ដេស៊ីលាន', 34 => 'ដេស៊ីលាន', 35 => 'ដេស៊ីលាន',
            36 => 'អាន់ដេស៊ីលាន', 37 => 'អាន់ដេស៊ីលាន', 38 => 'អាន់ដេស៊ីលាន'];

        $number = [1 => 'មួយ', 2 => 'ពីរ', 3 => 'បី', 4 => 'បួន', 5 => 'ប្រាំ', 6 => 'ប្រាំមួយ', 7 => 'ប្រាំពីរ', 8 => 'ប្រាំបី', 9 => 'ប្រាំបួន'];
        $numberKH = [0 => '០', 1 => '១', 2 => '២', 3 => '៣', 4 => '៤', 5 => '៥', 6 => '៦', 7 => '៧', 8 => '៨', 9 => '៩'];
        $numberTEN = [1 => 'ដប់', 2 => 'ម្ភៃ', 3 => 'សាបសិប', 4 => 'សែសិប', 5 => 'ហាសិប', 6 => 'ហុកសិប', 7 => 'ចិតសិប', 8 => 'ប៉ែតសិប', 9 => 'កៅសិប'];

        $strKH = '';
        $numKH = '';
        for ($i = 0; $i < strlen($inputNumber); $i++) {
            $numKH .= $numberKH[$inputNumber[$i]];
        }
        if (strlen($inputNumber) <= 39) {
            $countDigit = strlen($inputNumber);
            do {
                $superScript = $countDigit - 1;

                $divider = pow(10, (int) ($superScript / 3) * 3);

                $MOD = $superScript % 3;

                if ($MOD == 0) {
                    $RES = (int) ($inputNumber / $divider);
                    if (floor($RES) > 0) {
                        $strKH .= $number[$RES];
                        $strKH .= $digit[$superScript - $MOD];
                    }
                    $countDigit = $countDigit - 1;
                    $startPos = 1;
                } elseif ($MOD == 1) {
                    $RES = (int) ($inputNumber / $divider);
                    $RES1 = (int) $RES / 10;
                    if (floor($RES1) > 0) {
                        $strKH .= $numberTEN[$RES1];
                    }
                    $RES2 = $RES % 10;
                    if (floor($RES2) > 0) {
                        $strKH .= $number[$RES2];
                    }
                    if (floor($RES1) > 0 || floor($RES2) > 0) {
                        $strKH .= $digit[$superScript - $MOD];
                    }
                    $countDigit = $countDigit - 2;
                    $startPos = 2;
                } elseif ($MOD == 2) {
                    $RES = (int) ($inputNumber / $divider);
                    $RES1 = (int) $RES / 100;
                    if (floor($RES1) > 0) {
                        $strKH .= $number[$RES1].$digit[$MOD];
                    }
                    $RES2 = (int) (($RES % 100) / 10);
                    if (floor($RES2) > 0) {
                        $strKH .= $numberTEN[$RES2];
                    }
                    $RES3 = (($RES % 100) % 10);
                    if (floor($RES3) > 0) {
                        $strKH .= $number[$RES3];
                    }
                    if (floor($RES1) > 0 || floor($RES2) > 0 || floor($RES3) > 0) {
                        $strKH .= $digit[$superScript - $MOD];
                    }
                    $countDigit = $countDigit - 3;
                    $startPos = 3;
                }
                $inputNumber = substr($inputNumber, $startPos, $countDigit);
                if ($countDigit == 1) {
                    $strKH .= $number[$inputNumber];
                }
            } while ($countDigit >= 2);

            if ($format == 'WORD') {
                return $strKH;
            }
            if ($format == 'NUMBER') {
                return $numKH;
            }
        } else {
            return 'លេខក្រៅជួរដែលបានកំណត់ទុក (ទទួលបានតែ ៣៩ ខ្ទង់ប៉ុណ្ណោះ)';
        }
    }
}
