<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Students') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <x-primary-button
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'student-create')"
                    class="mt-4 ml-4 self-end"
                >
                    {{ __('Add Student') }}
                </x-primary-button>

                <div class="text-gray-900">
                    <table id="myTable">
                        <thead>
                            <tr>
                                <th>STUDENT NUMBER</th>
                                <th>NAME</th>
                                <th>GENDER</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Create Student --}}
    <x-modal
        name="student-create"
        maxWidth="2xl"
        focusable
        :show="$errors->isNotEmpty()"
    >
        <form
            method="post"
            action="{{ route('students.create') }}"
            class="p-6"
        >
            @csrf
            @method('post')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Create Student') }}
            </h2>

            <div class="w-full mt-4 flex flex-col gap-4">

                <div class="flex gap-4">
                    <div class="w-full">
                        <x-input-label for="student_number" :value="__('Student Number')" />
                        <x-text-input
                            id="student_number"
                            name="student_number"
                            type="text"
                            class="w-full"
                            value="{{ old('student_number') }}"
                            placeholder="{{ __('Student Number') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('student_number')" />
                    </div>

                    <div class="w-full">
                        <x-input-label for="first_name" :value="__('First Name')" />
                        <x-text-input
                            id="first_name"
                            name="first_name"
                            type="text"
                            class="w-full"
                            value="{{ old('first_name') }}"
                            placeholder="{{ __('First name') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
                    </div>

                    <div class="w-full">
                        <x-input-label for="last_name" :value="__('Last Name')" />
                        <x-text-input
                            id="last_name"
                            name="last_name"
                            type="text"
                            class="w-full"
                            value="{{ old('last_name') }}"
                            placeholder="{{ __('Last name') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="w-full">
                        <x-input-label for="middle_name" :value="__('Middle Name')" />
                        <x-text-input
                            id="middle_name"
                            name="middle_name"
                            type="text"
                            class="w-full"
                            value="{{ old('middle_name') }}"
                            placeholder="{{ __('Middle name(optional)') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('middle_name')" />
                    </div>

                    <div class="w-full">
                        <x-input-label for="suffix" :value="__('Suffix')" />
                        <x-text-input
                            id="suffix"
                            name="suffix"
                            type="text"
                            class="w-full"
                            value="{{ old('suffix') }}"
                            placeholder="{{ __('Suffix(optional)') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('suffix')" />
                    </div>

                    <div class="w-full">
                        <x-input-label for="sex" :value="__('Gender')" />
                        <select
                            id="sex"
                            name="sex"
                            value="{{ old('gender') }}"
                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        >
                            <option value="">--select gender--</option>
                            <option value="MALE">Male</option>
                            <option value="FEMALE">Female</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('sex')" />
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-primary-button>
                    {{ __('Add Student') }}
                </x-primary-button>

                <x-secondary-button x-on:click="$dispatch('close')" class="ml-3">
                    {{ __('Cancel') }}
                </x-secondary-button>
            </div>
        </form>
    </x-modal>

    <x-modal
        name="student-update"
        maxWidth="2xl"
        focusable
    >
        <form
            method="post"
            action="{{ route('students.update') }}"
            class="p-6"
            x-on:open-edit-modal.window="
                show = true;
                id = $event.detail.id;
                student_number = $event.detail.student_number;
                first_name = $event.detail.first_name;
                last_name = $event.detail.last_name;
                middle_name = $event.detail.middle_name;
                suffix = $event.detail.suffix;
                sex = $event.detail.sex;
            "
            x-data="{
                id: '',
                student_number: '',
                first_name: '',
                last_name: '',
                middle_name: '',
                suffix: '',
                sex: '',
            }"
        >
            @csrf
            @method('put')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Update Student') }}
            </h2>

            <div class="w-full mt-4 flex flex-col gap-4">

                <input type="hidden" x-model="id" name="id" id="id">
                <div class="flex gap-4">
                    <div class="w-full">
                        <x-input-label for="student_number" :value="__('Student Number')" />
                        <x-text-input
                            id="student_number"
                            name="student_number"
                            type="text"
                            class="w-full"
                            x-model="student_number"
                            value="{{ old('student_number') }}"
                            placeholder="{{ __('Student Number') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('student_number')" />
                    </div>

                    <div class="w-full">
                        <x-input-label for="first_name" :value="__('First Name')" />
                        <x-text-input
                            id="first_name"
                            name="first_name"
                            type="text"
                            class="w-full"
                            x-model="first_name"
                            value="{{ old('first_name') }}"
                            placeholder="{{ __('First name') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
                    </div>

                    <div class="w-full">
                        <x-input-label for="last_name" :value="__('Last Name')" />
                        <x-text-input
                            id="last_name"
                            name="last_name"
                            type="text"
                            class="w-full"
                            x-model="last_name"
                            value="{{ old('last_name') }}"
                            placeholder="{{ __('Last name') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="w-full">
                        <x-input-label for="middle_name" :value="__('Middle Name')" />
                        <x-text-input
                            id="middle_name"
                            name="middle_name"
                            type="text"
                            class="w-full"
                            x-model="middle_name"
                            value="{{ old('middle_name') }}"
                            placeholder="{{ __('Middle name(optional)') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('middle_name')" />
                    </div>

                    <div class="w-full">
                        <x-input-label for="suffix" :value="__('Suffix')" />
                        <x-text-input
                            id="suffix"
                            name="suffix"
                            type="text"
                            class="w-full"
                            x-model="suffix"
                            value="{{ old('suffix') }}"
                            placeholder="{{ __('Suffix(optional)') }}"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('suffix')" />
                    </div>

                    <div class="w-full">
                        <x-input-label for="sex" :value="__('Gender')" />
                        <select
                            id="sex"
                            name="sex"
                            value="{{ old('sex') }}"
                            x-model="sex"
                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        >
                            <option value="">--select gender--</option>
                            <option value="MALE">Male</option>
                            <option value="FEMALE">Female</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('sex')" />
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

    {{-- Delete Student --}}
    <x-modal
        name="student-delete"
        maxWidth="lg"
        focusable
    >
        <form
            method="post"
            action="{{ route('students.delete') }}"
            class="p-6"
            x-data="{ id: '' }"
            x-on:open-delete-modal.window="show = true; id = $event.detail.id"
        >
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Delete Student') }}
            </h2>

            <div class="w-full mt-4 flex flex-col gap-4">
                <input type="hidden" x-model="id" name="id" id="id">
                <p>Are you sure you want to delete this student?</p>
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
                    let table = $('#myTable').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: '{{ route("students.data") }}',
                        columns: [
                            { data: 'student_number', name: 'id' },
                            {
                                data: 'full_name',
                                name: 'last_name',
                                render(data, _, row) {
                                    let middleName = row.middle_name ? `, ${row.middle_name} ` : '';
                                    let suffix = row.suffix ? `, ${row.suffix} ` : '';
                                    return `<strong>${row.last_name.toUpperCase()}</strong>, ${row.first_name.toUpperCase()}${middleName}${suffix}`; // Makes text bold
                                }
                            },
                            { data: 'sex', name: 'sex' },
                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false,
                                render: function(data, _, row) {
                                    return `
                                        <div class="flex gap-2">
                                            <a class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150" href="/students-info?id=${row.id}">View</a>
                                            <x-primary-button
                                                title="Edit Student"
                                                class="edit-btn"
                                                data-id="${row.id}"
                                                data-student_number="${row.student_number}"
                                                data-first_name="${row.first_name}"
                                                data-last_name="${row.last_name}"
                                                data-middle_name="${row.middle_name}"
                                                data-suffix="${row.suffix}"
                                                data-sex="${row.sex}"
                                            >
                                                Edit
                                            </x-primary-button>
                                            <x-danger-button
                                                class="delete-btn disabled:bg-slate-400"
                                                disabled
                                                data-id="${row.id}"
                                                data-allow_to_delete="${row.student_school_years && row.student_school_years.length === 0}"
                                            >
                                                Delete
                                            </x-danger-button>
                                        </div>
                                    `
                                }
                            }
                        ]
                    });

                    $('#myTable').on('draw.dt', function () {
                        $('.delete-btn').each(function () {
                            if($(this).data('allow_to_delete')) {
                                $(this).prop('disabled', false);
                            }
                        });
                    });

                    $(document).on('click', '.edit-btn', function() {
                        let studentData = {
                            id: $(this).data('id'),
                            student_number: $(this).data('student_number'),
                            first_name: $(this).data('first_name'),
                            last_name: $(this).data('last_name'),
                            middle_name: $(this).data('middle_name'),
                            suffix: $(this).data('suffix'),
                            sex: $(this).data('sex'),
                        };
                        window.dispatchEvent(new CustomEvent('open-edit-modal', { detail: studentData }));
                    });

                    $(document).on('click', '.delete-btn', function() {
                        let studentId = $(this).data('id');
                        window.dispatchEvent(new CustomEvent('open-delete-modal', { detail: { id: studentId } }));
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
