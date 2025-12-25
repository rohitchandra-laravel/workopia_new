<x-layout>
    <x-slot name='title'>Create Job</x-slot>

    <main class="container mx-auto p-4 mt-4">
        <div class="bg-white p-8 border border-gray-200 w-full md:max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">
                Create Job Listing
            </h2>

            <form method="POST" action="{{route('jobs.store')}}" enctype="multipart/form-data">
                @csrf
                <!-- Job Info Section -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">
                        Job Details
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-1" for="title">Job Title</label>
                            <input
                                id="title"
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('title') border-red-500 @else border-gray-300 @enderror"
                                placeholder="e.g. Senior Software Engineer"
                            />
                            @error('title')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-1" for="description">Job Description</label>
                            <textarea
                                cols="30"
                                rows="6"
                                id="description"
                                name="description"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('description') border-red-500 @else border-gray-300 @enderror"
                                placeholder="Describe the role, responsibilities, and team..."
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="salary">Annual Salary</label>
                                <input
                                    id="salary"
                                    type="number"
                                    name="salary"
                                    value="{{ old('salary') }}"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('salary') border-red-500 @else border-gray-300 @enderror"
                                    placeholder="e.g. 90000"
                                />
                                @error('salary')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="job_type">Job Type</label>
                                <select
                                    id="job_type"
                                    name="job_type"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('job_type') border-red-500 @else border-gray-300 @enderror"
                                >
                                    <option value="Full-Time" {{ old('job_type') == 'Full-Time' ? 'selected' : '' }}>Full-Time</option>
                                    <option value="Part-Time" {{ old('job_type') == 'Part-Time' ? 'selected' : '' }}>Part-Time</option>
                                    <option value="Contract" {{ old('job_type') == 'Contract' ? 'selected' : '' }}>Contract</option>
                                    <option value="Temporary" {{ old('job_type') == 'Temporary' ? 'selected' : '' }}>Temporary</option>
                                    <option value="Internship" {{ old('job_type') == 'Internship' ? 'selected' : '' }}>Internship</option>
                                    <option value="Volunteer" {{ old('job_type') == 'Volunteer' ? 'selected' : '' }}>Volunteer</option>
                                    <option value="On-Call" {{ old('job_type') == 'On-Call' ? 'selected' : '' }}>On-Call</option>
                                </select>
                                @error('job_type')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="remote">Remote Work</label>
                                <select
                                    id="remote"
                                    name="remote"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('remote') border-red-500 @else border-gray-300 @enderror"
                                >
                                    <option value="false" {{ old('remote') == 'false' ? 'selected' : '' }}>No</option>
                                    <option value="true" {{ old('remote') == 'true' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('remote')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="tags">Tags (comma-separated)</label>
                                <input
                                    id="tags"
                                    type="text"
                                    name="tags"
                                    value="{{ old('tags') }}"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('tags') border-red-500 @else border-gray-300 @enderror"
                                    placeholder="e.g. development, coding, java, python"
                                />
                                @error('tags')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="requirements">Requirements</label>
                                <textarea
                                    id="requirements"
                                    name="requirements"
                                    rows="4"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('requirements') border-red-500 @else border-gray-300 @enderror"
                                    placeholder="Key requirements and skills..."
                                >{{ old('requirements') }}</textarea>
                                @error('requirements')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="benefits">Benefits</label>
                                <textarea
                                    id="benefits"
                                    name="benefits"
                                    rows="4"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('benefits') border-red-500 @else border-gray-300 @enderror"
                                    placeholder="Health insurance, 401k, paid time off..."
                                >{{ old('benefits') }}</textarea>
                                @error('benefits')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-1" for="address">Address</label>
                            <input
                                id="address"
                                type="text"
                                name="address"
                                value="{{ old('address') }}"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('address') border-red-500 @else border-gray-300 @enderror"
                                placeholder="e.g. 123 Main St"
                            />
                            @error('address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="city">City</label>
                                <input
                                    id="city"
                                    type="text"
                                    name="city"
                                    value="{{ old('city') }}"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('city') border-red-500 @else border-gray-300 @enderror"
                                    placeholder="Albany"
                                />
                                @error('city')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="state">State</label>
                                <input
                                    id="state"
                                    type="text"
                                    name="state"
                                    value="{{ old('state') }}"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('state') border-red-500 @else border-gray-300 @enderror"
                                    placeholder="NY"
                                />
                                @error('state')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="zipcode">ZIP Code</label>
                                <input
                                    id="zipcode"
                                    type="text"
                                    name="zipcode"
                                    value="{{ old('zipcode') }}"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('zipcode') border-red-500 @else border-gray-300 @enderror"
                                    placeholder="12201"
                                />
                                @error('zipcode')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Company Info Section -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">
                        Company Details
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-1" for="company_name">Company Name</label>
                            <input
                                id="company_name"
                                type="text"
                                name="company_name"
                                value="{{ old('company_name') }}"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('company_name') border-red-500 @else border-gray-300 @enderror"
                                placeholder="e.g. TechCorp"
                            />
                            @error('company_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-1" for="company_description">Company Description</label>
                            <textarea
                                id="company_description"
                                name="company_description"
                                rows="4"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('company_description') border-red-500 @else border-gray-300 @enderror"
                                placeholder="Tell us about your company..."
                            >{{ old('company_description') }}</textarea>
                            @error('company_description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-1" for="company_website">Company Website</label>
                            <input
                                id="company_website"
                                type="text"
                                name="company_website"
                                value="{{ old('company_website') }}"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('company_website') border-red-500 @else border-gray-300 @enderror"
                                placeholder="https://example.com"
                            />
                            @error('company_website')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="contact_phone">Contact Phone</label>
                                <input
                                    id="contact_phone"
                                    type="text"
                                    name="contact_phone"
                                    value="{{ old('contact_phone') }}"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('contact_phone') border-red-500 @else border-gray-300 @enderror"
                                    placeholder="e.g. 555-123-4567"
                                />
                                @error('contact_phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-1" for="contact_email">Contact Email</label>
                                <input
                                    id="contact_email"
                                    type="email"
                                    name="contact_email"
                                    value="{{ old('contact_email') }}"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('contact_email') border-red-500 @else border-gray-300 @enderror"
                                    placeholder="jobs@example.com"
                                />
                                @error('contact_email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-1" for="company_logo">Company Logo</label>
                            <input
                                id="company_logo"
                                type="file"
                                name="company_logo"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-gray-50 text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('company_logo') border-red-500 @else border-gray-300 @enderror"
                            />
                            @error('company_logo')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-center">
                    <button
                        type="submit"
                        class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition transform hover:scale-105"
                    >
                        Create Job Listing
                    </button>
                </div>
            </form>
        </div>
    </main>
</x-layout>
