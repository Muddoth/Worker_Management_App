<x-layout>
    <x-slot:heading>Create Member</x-slot:heading>
    <div class="vw-80%">
        <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data" class="mx-auto space-y-4">
            @csrf

            <!-- Team Information -->
            <div class="border-b border-white/10 pb-12">
                <h2 class="text-base/7 font-semibold text-white">Team Member Information</h2>


                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    <!-- Name -->
                    <div class="sm:col-span-3">
                        <label for="name" class="block text-sm/6 font-medium text-white">Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white placeholder:text-gray-500 focus:outline-2 focus:outline-indigo-500 sm:text-sm/6" />
                        </div>
                        @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Superpower -->
                    <div class="sm:col-span-3">
                        <label for="superpower" class="block text-sm/6 font-medium text-white">Superpower</label>
                        <div class="mt-2">
                            <input type="text" name="superpower" id="superpower" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white placeholder:text-gray-500 focus:outline-2 focus:outline-indigo-500 sm:text-sm/6" />
                        </div>
                        @error('superpower')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Salary -->
                    <div class="sm:col-span-3">
                        <label for="salary" class="block text-sm/6 font-medium text-white">Salary</label>
                        <div class="mt-2">
                            <input type="number" name="salary" id="salary" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white placeholder:text-gray-500 focus:outline-2 focus:outline-indigo-500 sm:text-sm/6" />
                        </div>
                        @error('salary')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Department -->
                    <div class="sm:col-span-3">
                        <label for="department_id" class="block text-sm/6 font-medium text-white">Department</label>
                        <div class="mt-2">
                            <select required name="department_id" id="department_id" class="block w-full rounded-md bg-gray-800 px-3 py-1.5 text-base text-white focus:outline-2 focus:outline-indigo-500 sm:text-sm/6">
                                @foreach ($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('department_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-10">
                    <label for="bio" class="block text-sm/6 font-medium text-white">Bio</label>
                    <p class="mt-3 text-sm/6 text-gray-400">Write a few sentences about this team member.</p>
                    <div class="mt-2">
                        <textarea name="bio" id="bio" rows="3" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white placeholder:text-gray-500 focus:outline-2 focus:outline-indigo-500 sm:text-sm/6"></textarea>
                    </div>
                    @error('bio')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <!--Profile Photo-->
            <div class="border-b border-white/10 pb-12">
                <h2 class="text-base/7 font-semibold text-white">Team Photo</h2>
                <p class="mt-1 text-sm/6 text-gray-400">Upload a profile picture for this team.</p>

                <div class="mt-4">
                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        accept="image/*"
                        class="block w-full text-sm text-gray-300 border border-gray-600 rounded-lg cursor-pointer bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                    <p class="mt-2 text-sm text-gray-400">Accepted formats: JPG, PNG. Max size: 5MB.</p>
                </div>
            </div>

            <div class="border-b border-white/10 pb-12">
                <h2 class="text-base/7 font-semibold text-white mb-3">Projects Involved</h2>
                <p class="text-gray-400 text-sm mb-2">Assign some projects to the worker.</p>

                <div class="flex flex-wrap gap-2">
                    @foreach ($projects as $project)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="project_ids[]" value="{{ $project->id }}" class="hidden">
                        <span class="px-3 py-1 rounded-full bg-gray-700 text-gray-200 hover:bg-indigo-600 hover:text-white transition-colors duration-200">
                            {{ $project->name }}
                        </span>
                    </label>
                    @endforeach
                </div>

                @error('project_ids')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="mt-6 flex items-center justify-end gap-x-6">
                <button type="button" class="text-sm/6 font-semibold text-white">Cancel</button>
                <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-indigo-500">Save</button>
            </div>
        </form>


    </div>
</x-layout>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const labels = document.querySelectorAll('label.cursor-pointer');

        labels.forEach(label => {
            const checkbox = label.querySelector('input[type="checkbox"]');
            const span = label.querySelector('span');

            label.addEventListener('click', (e) => {
                e.preventDefault(); // prevent label default toggle conflict

                // Toggle checkbox manually
                checkbox.checked = !checkbox.checked;

                // Update visual style
                if (checkbox.checked) {
                    span.classList.remove('bg-gray-700', 'text-gray-200');
                    span.classList.add('bg-indigo-700', 'text-white');
                } else {
                    span.classList.remove('bg-indigo-700', 'text-white');
                    span.classList.add('bg-gray-700', 'text-gray-200');
                }
            });
        });
    });
</script>