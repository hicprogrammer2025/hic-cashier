<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Student Information
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="ml-14 h-[100px] w-fit bg-slate-200 uppercase flex space-x-4 mb-4">
                        <div class="flex flex-col items-end  justify-center max-w-[200px] px-4 space-y-1">
                            <p>Student Number:</p>
                            <p>Name: </p>
                        </div>
                        <div class="flex flex-col  justify-center max-w-[500px] px-4 space-y-1">
                            <p><strong>{{ $student->student_number }}</strong></p>
                            <p><strong>{{ $student->last_name }}, {{$student->first_name}}{{ $student->middle_name ? (', ' . $student->middle_name) : ''}}{{ $student->suffix ? (', ' . $student->suffix) : ''}}</strong></p>
                        </div>
                    </div>

                    <table id="tblStudentSchoolYearInfo" class="mt-4">
                        <thead>
                            <tr>
                                <th>Program</th>
                                <th>Year or Grade</th>
                                <th>Semester</th>
                                <th>Total Units</th>
                                <th>School Year or Academic Year</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-modal
        name="school-year-create"
        maxWidth="2xl"
        focusable
        :show="$errors->isNotEmpty()"
    >
        <form
            method="post"
            action="{{ route('student-school-year.create') }}"
            class="p-6"
            x-on:open-create-modal.window="
                show = true;
                student_id = $event.detail.student_id;
            "
            x-data="{
                student_id: ''
            }"
        >
            @csrf
            @method('post')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Create School Year') }}
            </h2>

            <div class="w-full mt-4 grid grid-cols-3 gap-4">

                <input type="hidden"
                    x-model="student_id"
                    value="{{ old('student_id') }}"
                    name="student_id"
                    id="student_id"
                >

                <div>
                    <x-input-label for="program_id" :value="__('Program')" />
                    <select
                        id="program_id"
                        name="program_id"
                        value="{{ old('program_id') }}"
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    >
                        <option value="">--select program--</option>
                        @foreach ($programs as $program)
                            <option
                                value="{{ $program->id }}"
                                @selected(old('program_id') == $program->id)
                            >{{ $program->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('program_id')" />
                </div>
                <div>
                    <x-input-label for="year_level_id" :value="__('Year Level')" />
                    <select
                        id="year_level_id"
                        name="year_level_id"
                        value="{{ old('year_level_id') }}"
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    >
                        <option value="">--select year level--</option>
                        @foreach ($yearLevels as $yearLevel)
                            <option
                                value="{{ $yearLevel->id }}"
                                @selected(old('year_level_id') == $yearLevel->id)
                            >{{ $yearLevel->name }} YEAR</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('year_level_id')" />
                </div>
                <div>
                    <x-input-label for="semester" :value="__('Semester')" />
                    <select
                        id="semester"
                        name="semester"
                        value="{{ old('semester') }}"
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    >
                        <option value="">--select semester--</option>
                        @foreach ([
                            [
                                'value' => 'FIRST',
                                'label' => 'FIRST SEMESTER'
                            ],
                            [
                                'value' => 'SECOND',
                                'label' => 'SECOND SEMESTER'
                            ],
                            [
                                'value' => 'SUMMER',
                                'label' => 'SUMMER'
                            ],
                        ] as $semester)
                            <option
                                value="{{ $semester['value'] }}"
                                @selected(old('semester') == $semester['value'])
                            >
                                {{ $semester['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('semester')" />
                </div>
                <div class="col-span-full grid grid-cols-2 gap-2">
                    <div class="w-full">
                        <x-input-label for="academic_year" :value="__('Academic Year')" />
                        <x-text-input
                            id="academic_year"
                            name="academic_year"
                            class="w-full"
                            type="text"
                            value="{{ old('academic_year') }}"
                        ></x-text-input>
                        <x-input-error class="mt-2" :messages="$errors->get('academic_year')" />
                    </div>
                    <div class="w-full">
                        <x-input-label for="total_units" :value="__('Total Units')" />
                        <x-text-input
                            id="total_units"
                            name="total_units"
                            class="w-full"
                            type="number"
                            value="{{ old('total_units') }}"
                        ></x-text-input>
                        <x-input-error class="mt-2" :messages="$errors->get('total_units')" />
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

    <x-modal
        name="student-school-year-update"
        maxWidth="2xl"
        focusable
    >
        <form
            method="post"
            action="{{ route('student-school-year.update') }}"
            class="p-6"
            x-on:open-edit-modal.window="
                show = true;
                id = $event.detail.id;
                student_id = $event.detail.student_id;
                academic_year = $event.detail.academic_year;
                program_id = $event.detail.program_id;
                semester = $event.detail.semester;
                total_units = $event.detail.total_units;
                year_level_id = $event.detail.year_level_id;
            "
            x-data="{
                id: '',
                academic_year: '',
                student_id: '',
                program_id: '',
                semester: '',
                total_units: '',
                year_level_id: '',
            }"
        >
            @csrf
            @method('put')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Update School Year') }}
            </h2>

            <div class="w-full mt-4 grid grid-cols-3 gap-4">

                <input type="hidden"
                    x-model="id"
                    value="{{ old('id') }}"
                    name="id"
                    id="id"
                >

                <input type="hidden"
                    x-model="student_id"
                    value="{{ old('student_id') }}"
                    name="student_id"
                    id="student_id"
                >

                <div>
                    <x-input-label for="program_id" :value="__('Program')" />
                    <select
                        id="program_id"
                        name="program_id"
                        x-model="program_id"
                        value="{{ old('program_id') }}"
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    >
                        <option value="">--select program--</option>
                        @foreach ($programs as $program)
                            <option
                                value="{{ $program->id }}"
                                @selected(old('program_id') == $program->id)
                            >{{ $program->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('program_id')" />
                </div>

                <div>
                    <x-input-label for="year_level_id" :value="__('Year Level')" />
                    <select
                        id="year_level_id"
                        name="year_level_id"
                        x-model="year_level_id"
                        value="{{ old('year_level_id') }}"
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    >
                        <option value="">--select year level--</option>
                        @foreach ($yearLevels as $yearLevel)
                            <option
                                value="{{ $yearLevel->id }}"
                                @selected(old('year_level_id') == $yearLevel->id)
                            >{{ $yearLevel->name }} YEAR</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('year_level_id')" />
                </div>
                <div>
                    <x-input-label for="semester" :value="__('Semester')" />
                    <select
                        id="semester"
                        name="semester"
                        x-model="semester"
                        value="{{ old('semester') }}"
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    >
                        <option value="">--select semester--</option>
                        @foreach ([
                            [
                                'value' => 'FIRST',
                                'label' => 'FIRST SEMESTER'
                            ],
                            [
                                'value' => 'SECOND',
                                'label' => 'SECOND SEMESTER'
                            ],
                            [
                                'value' => 'SUMMER',
                                'label' => 'SUMMER'
                            ],
                        ] as $semester)
                            <option
                                value="{{ $semester['value'] }}"
                                @selected(old('semester') == $semester['value'])
                            >
                                {{ $semester['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('semester')" />
                </div>
                <div class="col-span-full grid grid-cols-2 gap-2">
                    <div class="w-full">
                        <x-input-label for="academic_year" :value="__('Academic Year')" />
                        <x-text-input
                            id="academic_year"
                            name="academic_year"
                            x-model="academic_year"
                            class="w-full"
                            type="text"
                            value="{{ old('academic_year') }}"
                        ></x-text-input>
                        <x-input-error class="mt-2" :messages="$errors->get('academic_year')" />
                    </div>
                    <div class="w-full">
                        <x-input-label for="total_units" :value="__('Total Units')" />
                        <x-text-input
                            id="total_units"
                            name="total_units"
                            x-model="total_units"
                            class="w-full"
                            type="number"
                            value="{{ old('total_units') }}"
                        ></x-text-input>
                        <x-input-error class="mt-2" :messages="$errors->get('total_units')" />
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

    <x-modal
        name="student-school-year-delete"
        maxWidth="lg"
        focusable
    >
        <form
            method="post"
            action="{{ route('student-school-year.delete') }}"
            class="p-6"
            x-data="{ id: '', student_id: '' }"
            x-on:open-delete-modal.window="
                show = true;
                id = $event.detail.id;
                student_id = $event.detail.student_id;
            "
        >
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Delete Student School Year') }}
            </h2>

            <div class="w-full mt-4 flex flex-col gap-4">
                <input
                    type="hidden"
                    x-model="id"
                    name="id"
                    id="id"
                    value="{{ old('id') }}"
                >
                <input
                    type="hidden"
                    x-model="student_id"
                    name="student_id"
                    id="student_id"
                    value="{{ old('student_id') }}"
                >
                <p>Are you sure you want to delete this school year?</p>
            </div>

            <div class="mt-6 flex justify-end">
                <x-danger-button >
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
                    let table = $('#tblStudentSchoolYearInfo').DataTable({
                        layout: {
                            topEnd: {
                                buttons: [
                                    {
                                        attr: {
                                            id: 'create-school-year-btn',
                                            'data-student_id': '{{ $student->id }}'
                                        },
                                        text: 'Add School Year',
                                        className: 'inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150',
                                    }
                                ],
                            }
                        },
                        initComplete: function () {
                            $('.dt-button').removeClass('dt-button');
                        },
                        processing: true,
                        serverSide: true,
                        ajax: '/students/school-years?student_id={{ $student->id }}',
                        columnDefs: [
                            { className: "text-center", targets: [0, 1, 2, 3, 4] }
                        ],
                        columns: [
                            {
                                name: 'program_id',
                                render(data, _, row) {
                                    return `<p> ${row.program ? row.program.name : 'N/A'}</p>`
                                }
                            },
                            {
                                name: 'year_level_id',
                                render(data, _, row) {
                                    let yearLevelOrGrade = '';
                                    if(row.grade) {
                                        yearLevelOrGrade = row.grade.name
                                    }else if(row.year_level) {
                                        yearLevelOrGrade = `${row.year_level.name} YEAR`
                                    }

                                    return `<p> ${yearLevelOrGrade}</p>`
                                }
                            },
                            {
                                data: 'semester',
                                name: 'semester'
                            },
                            {
                                data: 'total_units',
                                name: 'total_units'
                            },
                            {
                                name: 'academic_year',
                                render(data, _, row) {
                                    return `<p> ${row.school_year ?? (row.academic_year ?? '')}</p>`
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
                                            <a
                                                class="flex text-center justify-center items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                                                href="/students-balance?id=${row.id}"
                                            >
                                                View Balance
                                            </a>
                                            <x-primary-button
                                                title="Edit School Year"
                                                class="edit-btn"
                                                data-id="${row.id}"
                                                data-student_id="${row.student_id}"
                                                data-academic_year="${row.academic_year}"
                                                data-program_id="${row.program_id}"
                                                data-semester="${row.semester}"
                                                data-total_units="${row.total_units}"
                                                data-year_level_id="${row.year_level_id}"
                                            >
                                                Edit
                                            </x-primary-button>
                                            <x-danger-button
                                                class="delete-btn disabled:bg-slate-400"
                                                disabled
                                                data-id="${row.id}"
                                                data-student_id="${row.student_id}"
                                                data-allow_to_delete="${row.student_fees && row.student_fees.length === 0}"
                                            >
                                                Delete
                                            </x-danger-button>
                                        </div>
                                    `
                                }
                            }
                        ]
                    });

                    $('#tblStudentSchoolYearInfo').on('draw.dt', function () {
                        $('.delete-btn').each(function () {
                            if($(this).data('allow_to_delete')) {
                                $(this).prop('disabled', false);
                            }
                        });
                    });

                    $(document).on('click', '.edit-btn', function() {
                        let studentSchoolYearData = {
                            id: $(this).data('id'),
                            student_id: $(this).data('student_id'),
                            academic_year: $(this).data('academic_year'),
                            program_id: $(this).data('program_id'),
                            semester: $(this).data('semester'),
                            total_units: $(this).data('total_units'),
                            year_level_id: $(this).data('year_level_id'),
                        };

                        window.dispatchEvent(new CustomEvent('open-edit-modal', { detail: studentSchoolYearData }));
                    });

                    $(document).on('click', '.delete-btn', function() {
                        let id = $(this).data('id');
                        let student_id = $(this).data('student_id');
                        window.dispatchEvent(new CustomEvent('open-delete-modal', {
                            detail: {
                                id,
                                student_id
                            }
                        }));
                    });

                    $(document).on('click', '#create-school-year-btn', function() {
                        let studentId = $(this).data('student_id');
                        window.dispatchEvent(new CustomEvent('open-create-modal', { detail: { student_id: studentId } }));
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
