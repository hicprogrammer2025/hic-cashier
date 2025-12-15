<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Student Balance
        </h2>
    </x-slot>
    <div class="py-12">
        <input type="hidden" name="feeIndex" id="feeIndex" value="8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 grid grid-cols-12 gap-2">
                    <div class="col-span-full flex flex-col space-y-4">
                        <div class="flex items-center justify-end col-span-full">
                            <x-primary-button id="print-assessment-slip-btn">Print Assestment Slip</x-primary-button>
                        </div>
                        <div class="bg-slate-100 col-span-full p-6 rounded space-y-2">
                            <div class="flex justify-between">
                                <p class="text-xl tracking-tight uppercase">Student Number: <span
                                        class="font-bold">{{ $studentSchoolYear->student->student_number }}</span></p>
                            </div>
                            <div class="flex justify-between">
                                <p class="text-xl tracking-tight uppercase">
                                    Name of Student:
                                    <span class="font-bold">{{ $studentSchoolYear->student->last_name }},
                                        {{ $studentSchoolYear->student->first_name }}</span>
                                </p>
                                <p class="text-xl uppercase">
                                    Program:
                                    <span
                                        class="font-bold">{{ $studentSchoolYear->program->name . ' - ' . $studentSchoolYear->yearLevel->id }}</span>
                                </p>
                            </div>
                            <p class="text-xl">
                                Semester / Academic Year:
                                <span class="font-bold">
                                    {{ $studentSchoolYear->semester === 'SUMMER' ? $studentSchoolYear->semester : $studentSchoolYear->semester . ' SEMESTER' }},
                                    {{ $studentSchoolYear->academic_year }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="col-span-full grid grid-cols-6 mb-8 rounded">
                        @if ($backAccount)
                            <div class="relative col-span-3 bg-yellow-200 p-8 rounded" x-data="{ amount: {{ $backAccount->amount }} }">
                                <p class=" text-yellow-900 font-bold uppercase text-base">Back Accounts(from Previous Semester):</p>
                                <p class="text-2xl text-yellow-900 font-bold" x-text="Intl.NumberFormat('en-US', { style: 'currency', currency: 'PHP' }).format(amount)"></p>
                                <div class="absolute bg-yellow-300 flex flex-col gap-4 top-2 p-2 right-2 rounded-md">
                                    <button
                                        class="text-yellow-900 hover:text-yellow-700 transition-all"
                                        id="back-account-update-btn"
                                        title="Update"
                                    >
                                        <i class="fas fa-pen-to-square"></i>
                                    </button>
                                    <button
                                        class="text-yellow-900 hover:text-yellow-700 transition-all"
                                        id="back-account-delete-btn"
                                        title="Delete"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @else
                            <div>
                                <x-primary-button id="back-account-create-btn">Add Back Account</x-primary-button>
                            </div>
                        @endif
                    </div>
                    <form method="post" class="col-span-5 space-y-4 p-4" action="{{ route('student-fee.store') }}">
                        @csrf
                        @method('post')
                        <input type="hidden" name="school_year_id" value="{{ $schoolYearId }}">
                        <div class="flex justify-between items-center">
                            <p class="text-lg">Tuition Per Unit</p>
                            <div class="text-lg">
                                &#8369;
                                <input type="hidden" id="fee_id" name="fees[0][fee_id]" value="1">
                                <x-text-input type="text" id="tuition-per-unit" name="fees[0][amount]"
                                    x-data="" x-mask:dynamic="$money($input, '.', ',')">
                                </x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-lg">Number of Units</p>
                            <div class="text-lg">
                                <x-text-input disabled value="{{ $studentSchoolYear->total_units }}" id="total-units"
                                    type="text"></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-lg">Total Tuition Fees</p>
                            <div class="text-lg">
                                &#8369;
                                <x-text-input id="total-tuition-fees" type="text" disabled></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-lg">Entrance Fees</p>
                            <div class="text-lg">
                                &#8369;
                                <input type="hidden" id="fee_id" name="fees[1][fee_id]" value="2">
                                <x-text-input type="text" id="entrance-fees" name="fees[1][amount]"
                                    x-data="" x-mask:dynamic="$money($input, '.', ',')"></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-lg">Miscellaneous Fees</p>
                            <div class="text-lg">
                                &#8369;
                                <input type="hidden" id="fee_id" name="fees[2][fee_id]" value="3">
                                <x-text-input type="text" id="miscellaneous-fees" name="fees[2][amount]"
                                    x-data="" x-mask:dynamic="$money($input, '.', ',')"></x-text-input>
                            </div>
                        </div>
                        <p class="uppercase font-bold">Other Fees</p>
                        <div class="flex justify-between items-center">
                            <p class="text-lg">Affiliation Fee</p>
                            <div class="text-lg">
                                &#8369;
                                <input type="hidden" id="fee_id" name="fees[3][fee_id]" value="4">
                                <x-text-input type="text" id="affiliation-fee" name="fees[3][amount]"
                                    x-data="" x-mask:dynamic="$money($input, '.', ',')"></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-lg">Computer Lab Fee</p>
                            <div class="text-lg">
                                &#8369;
                                <input type="hidden" id="fee_id" name="fees[4][fee_id]" value="5">
                                <x-text-input type="text" id="computer-lab-fee" name="fees[4][amount]"
                                    x-data="" x-mask:dynamic="$money($input, '.', ',')"></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-lg">LMS</p>
                            <div class="text-lg">
                                &#8369;
                                <input type="hidden" id="fee_id" name="fees[5][fee_id]" value="6">
                                <x-text-input type="text" id="lms" name="fees[5][amount]"
                                    x-data="" x-mask:dynamic="$money($input, '.', ',')"></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-lg">Energy Fee</p>
                            <div class="text-lg">
                                &#8369;
                                <input type="hidden" id="fee_id" name="fees[6][fee_id]" value="7">
                                <x-text-input
                                    type="text"
                                    id="energy-fee"
                                    name="fees[6][amount]"
                                    x-data=""
                                    x-mask:dynamic="$money($input, '.', ',')"
                                ></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center" id="con-petition-subjects">
                            <p class="text-lg">Petition Subjects</p>
                            <input type="hidden" id="fee_id" name="fees[7][fee_id]" value="8">
                            <div class="text-lg">
                                &#8369;
                                <x-text-input
                                    type="text"
                                    id="petition-subjects"
                                    name="fees[7][amount]"
                                    x-data=""
                                    x-mask:dynamic="$money($input, '.', ',')"
                                ></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center" id="con-petition-subjects">
                            <span class="text-lg flex items-center justify-center gap-2">
                                <x-text-input
                                    type="text"
                                    class="w-[180px]"
                                    id="others-fee-description"
                                    name="fees[8][description]"
                                ></x-text-input>
                            </span>
                            <input type="hidden" id="fee_id" name="fees[8][fee_id]" value="9">
                            <div class="text-lg">
                                &#8369;
                                <x-text-input
                                    type="text"
                                    id="others-fee"
                                    name="fees[8][amount]"
                                    x-data=""
                                    x-mask:dynamic="$money($input, '.', ',')"
                                ></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center !mt-12">
                            <p class="text-lg font-bold uppercase">Total School Fees</p>
                            <div class="text-lg">
                                &#8369;
                                <x-text-input
                                    class="numeric-only"
                                    type="text"
                                    id="total-school-fees"
                                    disabled
                                ></x-text-input>
                            </div>
                        </div>
                        <p class="uppercase font-bold">DISCOUNTS</p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg flex items-center justify-center gap-2">
                                <x-input-label for="discount-1" value="Full Payment(6%)" />
                                <x-text-input
                                    data-discount_type="PERCENTAGE"
                                    data-amount="6"
                                    type="checkbox"
                                    name="discounts[0][discount_id]"
                                    id="discount-1"
                                    value="1"
                                ></x-text-input>
                            </span>
                            <div class="text-lg">
                                &#8369;
                                <x-text-input
                                    type="text"
                                    id="calculated-discount-1"
                                    name="discounts[0][amount]"
                                    value="0"
                                    readonly
                                ></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-lg flex items-center justify-center gap-2">
                                <x-input-label for="discount-2" value="Academic Scholar(100%)" />
                                <x-text-input
                                    data-discount_type="PERCENTAGE"
                                    data-amount="100"
                                    type="checkbox"
                                    name="discounts[1][discount_id]"
                                    id="discount-2"
                                    value="2"
                                ></x-text-input>
                            </span>
                            <div class="text-lg">
                                &#8369;
                                <x-text-input
                                    type="text"
                                    id="calculated-discount-2"
                                    name="discounts[1][amount]"
                                    value="0"
                                    readonly
                                ></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-lg flex items-center justify-center gap-2">
                                <x-input-label for="discount-3" value="Academic Scholar(50%)" />
                                <x-text-input
                                    data-discount_type="PERCENTAGE"
                                    data-amount="50"
                                    type="checkbox"
                                    name="discounts[2][discount_id]"
                                    id="discount-3"
                                    value="3"
                                ></x-text-input>
                            </span>
                            <div class="text-lg">
                                &#8369;
                                <x-text-input
                                    type="text"
                                    id="calculated-discount-3"
                                    name="discounts[2][amount]"
                                    value="0"
                                    readonly
                                ></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-lg flex items-center justify-center gap-2">
                                <input
                                    type="hidden"
                                    id="discount-4"
                                    name="discounts[3][discount_id]"
                                    value="4"
                                >
                                <x-text-input
                                    type="text"
                                    class="w-[180px]"
                                    name="discounts[3][description]"
                                    value="OTHERS"
                                ></x-text-input>
                            </span>
                            <div class="text-lg">
                                &#8369;
                                <x-text-input
                                    type="text"
                                    id="calculated-discount-4"
                                    name="discounts[3][amount]"
                                    x-data=""
                                    x-mask:dynamic="$money($input, '.', ',')"
                                    value="0"
                                ></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center !mt-12">
                            <p class="text-lg font-bold uppercase">Total Fees Payable</p>
                            <div class="text-lg">
                                &#8369;
                                <x-text-input class="numeric-only" type="text" id="total-fees-payable"
                                    disabled></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-lg font-bold uppercase">Monthly Fees</p>
                            <div class="text-lg">
                                &#8369;
                                <x-text-input class="numeric-only" type="text" id="monthly-fees"
                                    disabled></x-text-input>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-lg font-bold uppercase">Balance</p>
                            <div class="text-lg">
                                &#8369;
                                <x-text-input class="numeric-only font-bold text-xl" type="text" id="balance"
                                    disabled></x-text-input>
                            </div>
                        </div>
                        <x-primary-button type="submit">Save</x-primary-button>
                    </form>
                    <div class="col-span-7 flex flex-col bg-slate-100 p-6 rounded h-fit">
                        <p class="text-center text-xl font-medium uppercase mb-4">Particulars</p>
                        <table id="tblStudentBalance" class="bg-white">
                            <thead>
                                <tr>
                                    <th>Particular</th>
                                    <th>Date</th>
                                    <th>OR Number</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="particular-create" maxWidth="sm" focusable :show="$errors->isNotEmpty()">
        <form method="post" action="{{ route('particular.create') }}" class="p-6"
            x-on:open-create-modal.window="show = true;" x-data="">
            @csrf
            @method('post')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Create Particular') }}
            </h2>
            <div class="w-full mt-4 grid grid-cols-3 gap-4">
                <input
                    type="hidden"
                    value="{{ $studentSchoolYear->id }}"
                    name="student_school_year_id"
                    id="student_school_year_id"
                >
                <div class="col-span-full flex flex-col gap-4">
                    <div class="w-full">
                        <x-input-label for="particular_name" :value="__('Name')" />
                        <x-text-input id="particular_name" name="particular_name" class="w-full" type="text"
                            value="{{ old('particular_name') }}" autofocus></x-text-input>
                        <x-input-error class="mt-2" :messages="$errors->get('particular_name')" />
                    </div>
                    <div class="w-full">
                        <x-input-label for="date" :value="__('Date')" />
                        <x-text-input id="date" name="payment_completed_at" class="w-full" type="date"
                            value="{{ old('payment_completed_at') }}"></x-text-input>
                        <x-input-error class="mt-2" :messages="$errors->get('payment_completed_at')" />
                    </div>
                    <div class="w-full">
                        <x-input-label for="or_number" :value="__('OR Number')" />
                        <x-text-input id="or_number" name="or_number" class="w-full" type="text"
                            value="{{ old('or_number') }}" autofocus></x-text-input>
                        <x-input-error class="mt-2" :messages="$errors->get('or_number')" />
                    </div>
                    <div class="w-full">
                        <x-input-label for="amount" :value="__('Amount')" />
                        <x-text-input id="amount" name="amount" class="w-full" type="number"
                            value="{{ old('amount') }}"></x-text-input>
                        <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <x-primary-button>
                    {{ __('Save Changes') }}
                </x-primary-button>

                <x-secondary-button x-on:click="$dispatch('close')" class="ml-3">
                    {{ __('Cancel') }}
                </x-secondary-button>
            </div>

        </form>
    </x-modal>

    <x-modal name="particular-delete" maxWidth="sm" focusable>
        <form method="post" action="{{ route('particular.delete') }}" class="p-6"
            x-on:open-delete-modal.window="show = true;" x-data="">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Delete Particular') }}
            </h2>
            <input
                type="hidden"
                value="{{ $studentSchoolYear->id }}"
                name="student_school_year_id"
                id="student_school_year_id"
            >
            <input
                type="hidden"
                value="0"
                name="particular_id"
                id="particular_id"
            >
            <div class="w-full mt-4 text-center">
                Are you sure you want to delete this particular?
            </div>
            <div class="mt-6 flex justify-center">
                <x-danger-button>
                    {{ __('Confirm') }}
                </x-danger-button>

                <x-secondary-button x-on:click="$dispatch('close')" class="ml-3">
                    {{ __('Cancel') }}
                </x-secondary-button>
            </div>

        </form>
    </x-modal>

    <x-modal name="print-assessment-slip" maxWidth="sm" focusable>
        <form
            method="get"
            action="{{ route('download.assessment-slip') }}"
            class="p-6"
            x-on:open-print-modal.window="show = true;"
            x-data=""
        >
            @csrf
            @method('get')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Print Assessment Slip') }}
            </h2>
            <input
                type="hidden"
                value="{{ $studentSchoolYear->student->first_name }}"
                name="first_name"
                id="first_name"
            >
            <input
                type="hidden"
                value="{{ $studentSchoolYear->student->last_name }}"
                name="last_name"
                id="last_name"
            >
            <input
                type="hidden"
                value="{{ $studentSchoolYear->program->name }}"
                name="program"
                id="program"
            >
            <input
                type="hidden"
                value="{{ $studentSchoolYear->yearLevel->id }}"
                name="yearLevel"
                id="yearLevel"
            >
            <input
                type="hidden"
                value="{{ $studentSchoolYear->semester }}"
                name="semester"
                id="semester"
            >

            <input
                type="hidden"
                value="{{ $studentSchoolYear->academic_year }}"
                name="academic_year"
                id="academic_year"
            >

            <div class="w-full mt-4">
                <x-input-label for="accounts_for" :value="__('Accounts For')" />
                <x-text-input id="accounts_for" name="accounts_for" class="w-full" type="text"
                    value="{{ old('accounts_for') }}"></x-text-input>
                <x-input-error class="mt-2" :messages="$errors->get('accounts_for')" />
            </div>

            <div class="w-full">
                <x-input-label for="amount" :value="__('Amount')" />
                <x-text-input id="amount" name="amount" class="w-full" type="number"
                    value="{{ old('amount') }}"></x-text-input>
                <x-input-error class="mt-2" :messages="$errors->get('amount')" />
            </div>
            <div class="mt-6 flex justify-end">
                <x-primary-button>
                    {{ __('Generate PDF') }}
                </x-primary-button>

                <x-secondary-button x-on:click="$dispatch('close')" class="ml-3">
                    {{ __('Cancel') }}
                </x-secondary-button>
            </div>

        </form>
    </x-modal>

    <x-modal name="back-account-create" maxWidth="sm" focusable>
        <form
            method="post"
            action="{{ route('back-account.create') }}"
            class="p-6"
            x-on:open-back-accounts-modal.window="show = true;"
            x-data=""
        >
            @csrf
            @method('post')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Back Account Create') }}
            </h2>
            <input
                type="hidden"
                value="{{ $studentSchoolYear->id }}"
                name="student_school_year_id"
                id="student_school_year_id"
            >
            <div class="w-full mt-4">
                <x-input-label for="amount" :value="__('Amount')" />
                <x-text-input
                    id="amount"
                    name="amount"
                    class="w-full"
                    type="text"
                    x-data=""
                    x-mask:dynamic="$money($input, '.', ',')"
                    value="{{ old('amount') }}"
                ></x-text-input>
                <x-input-error class="mt-2" :messages="$errors->get('amount')" />
            </div>
            <div class="mt-6 flex justify-end">
                <x-primary-button>
                    {{ __('Save Changes') }}
                </x-primary-button>

                <x-secondary-button x-on:click="$dispatch('close')" class="ml-3">
                    {{ __('Cancel') }}
                </x-secondary-button>
            </div>

        </form>
    </x-modal>

    <x-modal name="back-account-update" maxWidth="sm" focusable>
        <form
            method="post"
            action="{{ route('back-account.update') }}"
            class="p-6"
            x-on:open-back-accounts-update-modal.window="show = true;"
            x-data=""
        >
            @csrf
            @method('put')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Back Account Update') }}
            </h2>
            <input
                type="hidden"
                value="{{ $studentSchoolYear->id }}"
                name="student_school_year_id"
                id="student_school_year_id"
            >
            <div class="w-full mt-4">
                <x-input-label for="amount" :value="__('Amount')" />
                <x-text-input
                    id="amount"
                    name="amount"
                    class="w-full"
                    type="text"
                    x-data=""
                    x-mask:dynamic="$money($input, '.', ',')"
                    value="{{ $backAccount ? $backAccount->amount : 0 }}"
                ></x-text-input>
                <x-input-error class="mt-2" :messages="$errors->get('amount')" />
            </div>
            <div class="mt-6 flex justify-end">
                <x-primary-button>
                    {{ __('Save Changes') }}
                </x-primary-button>

                <x-secondary-button x-on:click="$dispatch('close')" class="ml-3">
                    {{ __('Cancel') }}
                </x-secondary-button>
            </div>

        </form>
    </x-modal>

    <x-modal name="back-account-delete" maxWidth="sm" focusable>
        <form
            method="post"
            action="{{ route('back-account.delete') }}"
            class="p-6"
            x-on:open-back-accounts-delete-modal.window="show = true;"
            x-data=""
        >
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Back Account Delete') }}
            </h2>
            <input
                type="hidden"
                value="{{ $studentSchoolYear->id }}"
                name="student_school_year_id"
                id="student_school_year_id"
            >
            <input
                type="hidden"
                value="{{ $backAccount->id ?? null }}"
                name="back_account_id"
                id="back_account_id"
            >
            <div class="w-full mt-4">
                <p>Are you sure you want to delete this back account?</p>
            </div>
            <div class="mt-6 flex justify-end">
                <x-danger-button>
                    {{ __('Confirm') }}
                </x-danger-button>

                <x-secondary-button x-on:click="$dispatch('close')" class="ml-3">
                    {{ __('Cancel') }}
                </x-secondary-button>
            </div>
        </form>
    </x-modal>


    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                $(document).ready(function() {

                let table = $('#tblStudentBalance').DataTable({
                    layout: {
                        topEnd: {
                            buttons: [{
                                attr: {
                                    id: 'create-particular-btn',
                                },
                                text: 'Add Particular',
                                className: 'inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150',
                            }],
                        }
                    },
                    initComplete: function() {
                        $('.dt-button').removeClass('dt-button');
                    },
                    processing: true,
                    serverSide: true,
                    ajax: '/students-particular?student_school_year_id={{ $studentSchoolYear->id }}',
                    columns: [{
                            name: 'name',
                            data: 'name'
                        },
                        {
                            name: 'payment_completed_at',
                            data: 'payment_completed_at',
                            render: function(_, _, row) {

                                const options = {
                                    year: "numeric",
                                    month: "long",
                                    day: "numeric",
                                };
                                return new Date(row.payment_completed_at)
                                    .toLocaleDateString("ph-EN", options);
                            }
                        },
                        {
                            name: 'or_number',
                            data: 'or_number',
                        },
                        {
                            name: 'amount',
                            data: 'amount',
                            render: function(_, _, row) {
                                return formatToMoney(row.amount)
                            }
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            render: function(_, _, row) {
                                return `
                                    <div class="flex gap-2">
                                        <x-danger-button
                                            data-particular_id="${row.id}"
                                            id="delete-particular-btn"
                                        >
                                            Delete
                                        </x-danger-button>
                                    </div>
                                `
                            }
                        }
                    ]
                })

                const EXAMINATION_PER_SEMESTER = 4;

                const SCHOOL_FEE_ELEMENT_IDS = [
                    '#total-tuition-fees',
                    '#entrance-fees',
                    '#miscellaneous-fees',
                    '#affiliation-fee',
                    '#computer-lab-fee',
                    '#lms',
                    '#energy-fee',
                    '#petition-subjects',
                    '#others-fee'
                ];

                const ELEMENT_ASSIGNED_ON_FEE_ID = [{
                        fee_id: 1,
                        id: '#tuition-per-unit'
                    },
                    {
                        fee_id: 2,
                        id: '#entrance-fees'
                    },
                    {
                        fee_id: 3,
                        id: '#miscellaneous-fees'
                    },
                    {
                        fee_id: 4,
                        id: '#affiliation-fee'
                    },
                    {
                        fee_id: 5,
                        id: '#computer-lab-fee'
                    },
                    {
                        fee_id: 6,
                        id: '#lms'
                    },
                    {
                        fee_id: 7,
                        id: '#energy-fee'
                    },
                    {
                        fee_id: 8,
                        id: '#petition-subjects'
                    },
                    {
                        fee_id: 9,
                        id: '#others-fee'
                    },
                ]

                const ASSIGNED_SCHOOL_FEE_TO_ELEMENT = ELEMENT_ASSIGNED_ON_FEE_ID.map(element => {
                    return {
                        fee_id: element.fee_id,
                        id: element.id
                    }
                });

                const formatToMoney = (value) => {
                    return (value).toLocaleString("en-US", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })
                }

                const getSchoolFees = () => {

                    let schoolFeeElementIds = SCHOOL_FEE_ELEMENT_IDS;

                    let schoolFees = [];

                    schoolFeeElementIds.forEach((id) => {

                        let schoolFee = removeCommas($(id).val());
                        schoolFee = parseFloat(schoolFee);
                        if (!Number.isFinite(schoolFee)) {
                            schoolFee = 0;
                            $(id).val(schoolFee);
                        }

                        schoolFees.push(schoolFee)
                    });

                    return schoolFees;
                }

                const getTotalDiscount = () => {
                    return [1, 2, 3].map((id => `#calculated-discount-${id}`))
                        .reduce((curr, elementId) => {
                            let discountAmount = parseFloat((removeCommas($(elementId).val())));
                            return curr + discountAmount
                        }, 0)
                }

                const renderSchoolFees = () => {
                    let studentFees = @json($studentFees);
                    let lengthIndex = ASSIGNED_SCHOOL_FEE_TO_ELEMENT.length;

                    ASSIGNED_SCHOOL_FEE_TO_ELEMENT.forEach(({ fee_id, id }, index) => {

                        let studentFee = studentFees.find((schoolFee) => schoolFee.fee_id === fee_id);
                        let isOthersFee = id === '#others-fee';

                        $(id).val(formatToMoney(studentFee?.amount ?? 0))
                            .trigger('keydown');

                        if(isOthersFee) {
                            $('#others-fee-description').val(studentFee?.payment_description)
                        }

                    });
                }

                const renderDiscounts = () => {
                    let discounts = @json($studentDiscounts);
                    discounts.forEach((discount) => {
                        $(`#discount-${discount.discount_id}`).prop('checked', true);
                        $(`#calculated-discount-${discount.discount_id}`).val(formatToMoney(discount.amount));
                    });
                }

                const renderPayment = (payment) => {
                    let {totalSchoolFees, totalFeesPayable, monthlyFees, balance} = payment;
                    $('#total-school-fees').val(formatToMoney(totalSchoolFees));
                    $('#total-fees-payable').val(formatToMoney(totalFeesPayable));
                    $('#monthly-fees').val(formatToMoney(monthlyFees));
                    $('#balance').val(formatToMoney(balance));
                };

                const calculateTotalTuitionFees = (tuitionPerUnit, totalUnits) => tuitionPerUnit * totalUnits;
                const calculateTotalSchoolFees = (fees) => fees.reduce((acc, curr) => acc + curr, 0);
                const calculateTotalFeesPayable = (totalSchoolFees, discount) => totalSchoolFees - discount;
                const calculateMonthlyFees = (totalFeesPayable) => totalFeesPayable / EXAMINATION_PER_SEMESTER;
                const calculateBalance = (totalFeesPayable, totalParticulars) => totalFeesPayable - totalParticulars;
                const calculateBackAccount = (balance) => {
                    let backAccount = @json($backAccount);
                    let amount = 0;
                    if(backAccount) {
                        amount = parseFloat(backAccount.amount)
                    }

                    return balance + amount
                }
                const calculatePayment = () => {

                    let fees = getSchoolFees();
                    let discount = getTotalDiscount();
                    let totalParticulars = @json($studentSchoolYear->totalParticulars);
                    let totalSchoolFees = calculateTotalSchoolFees(fees);
                    let totalFeesPayable = calculateTotalFeesPayable(totalSchoolFees, discount);
                    let monthlyFees = calculateMonthlyFees(totalFeesPayable);
                    let balance = calculateBalance(totalFeesPayable, parseFloat(totalParticulars));

                    balance = calculateBackAccount(balance);

                    return {
                        totalSchoolFees,
                        totalFeesPayable,
                        monthlyFees,
                        balance
                    }
                }

                const applyDiscount = (totalFee, discount) => {
                    let discountPrice = 0;
                    if(discount) {
                        if(discount.discount_type === 'PERCENTAGE') {
                            discountPrice = totalFee * (discount.amount / 100);
                        }

                        if(discount.discount_type === 'CASH') {
                            discountPrice = totalFee - discount.amount
                        }
                    }
                    return discountPrice;
                }

                $(document).on('keydown', '.numeric-only', function(event) {

                    let key = event.which || event.keyCode;

                    if ([8, 9, 13, 27, 37, 39, 46].includes(key)) {
                        return;
                    }

                    if ((key < 48 || key > 57) && (key < 96 || key > 105)) {
                        event.preventDefault();
                    }
                });

                $(document).on('keydown', '#tuition-per-unit', debounce(function(event) {
                    let totalTuitionFees = 0;
                    let tuitionPerUnit = removeCommas($(this).val());
                    let totalUnits = parseInt($('#total-units').val() || 0);

                    if (Number.isFinite(parseFloat(tuitionPerUnit))) {
                        totalTuitionFees = calculateTotalTuitionFees(tuitionPerUnit, totalUnits);
                    }

                    $('#total-tuition-fees').val(formatToMoney(totalTuitionFees));
                    renderPayment(calculatePayment());
                }, 500));

                $(document).on('keydown', SCHOOL_FEE_ELEMENT_IDS, debounce(function() {
                    renderPayment(calculatePayment());
                }, 500));

                $(document).on('click', '#create-particular-btn', function() {
                    let studentSchoolYearId = $(this).data('student_school_year_id');
                    window.dispatchEvent(new CustomEvent('open-create-modal'));
                });

                $(document).on('change', '#discount-1', function() {
                    let isChecked = $(this).is(':checked');
                    let appliedDiscount = 0;
                    if(isChecked) {
                        let totalTuitionFees = parseFloat(removeCommas($('#total-tuition-fees').val()));
                        appliedDiscount = applyDiscount(totalTuitionFees, $(this).data());
                    }
                    $('#calculated-discount-1').val(formatToMoney(appliedDiscount));
                    renderPayment(calculatePayment());
                });

                $(document).on('change', '#discount-2', function() {
                    let isChecked = $(this).is(':checked');
                    let appliedDiscount = 0;
                    if(isChecked) {
                        let totalTuitionFees = parseFloat(removeCommas($('#total-tuition-fees').val()));
                        appliedDiscount = applyDiscount(totalTuitionFees, $(this).data());
                    }
                    $('#calculated-discount-2').val(formatToMoney(appliedDiscount));
                    renderPayment(calculatePayment());
                });

                $(document).on('change', '#discount-3', function() {
                    let isChecked = $(this).is(':checked');
                    let appliedDiscount = 0;
                    if(isChecked) {
                        let totalTuitionFees = parseFloat(removeCommas($('#total-tuition-fees').val()));
                        appliedDiscount = applyDiscount(totalTuitionFees, $(this).data());
                    }
                    $('#calculated-discount-3').val(formatToMoney(appliedDiscount));
                    renderPayment(calculatePayment());
                });

                $(document).on('click', '#delete-particular-btn', function() {
                    let partcularId = $(this).attr('data-particular_id');
                    document.getElementById("particular_id").value = partcularId;
                    window.dispatchEvent(new CustomEvent('open-delete-modal'));
                });

                $(document).on('click', '#back-account-create-btn', function() {
                    window.dispatchEvent(new CustomEvent('open-back-accounts-modal'));
                });

                $(document).on('click', '#back-account-update-btn', function() {
                    window.dispatchEvent(new CustomEvent('open-back-accounts-update-modal'));
                });

                $(document).on('click', '#back-account-delete-btn', function() {
                    window.dispatchEvent(new CustomEvent('open-back-accounts-delete-modal'));
                });

                $(document).on('click', '#print-assessment-slip-btn', function() {
                    window.dispatchEvent(new CustomEvent('open-print-modal'));
                });

                renderSchoolFees();
                renderDiscounts();
                setTimeout(() => {
                    renderPayment(calculatePayment());
                }, 200);
                });
            });
        </script>
    @endpush
</x-app-layout>
