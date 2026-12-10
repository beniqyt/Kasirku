
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Supplier
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto px-6">

            <div class="bg-white p-6 rounded-lg shadow">

                <h1 class="text-2xl font-bold mb-6">
                    Form Edit Supplier
                </h1>

                <form action="{{ route('admin.suppliers.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Nama Supplier
                        </label>
                        <input type="text" name="name"
                            value="{{ old('name', $supplier->name) }}"
                            class="w-full border-gray-300 rounded-lg"
                            required>
                        @error('name')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Nama Kontak Person
                        </label>
                        <input type="text" name="contact_person"
                            value="{{ old('contact_person', $supplier->contact_person) }}"
                            class="w-full border-gray-300 rounded-lg">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Nomor Telepon
                        </label>
                        <input type="text" name="phone"
                            value="{{ old('phone', $supplier->phone) }}"
                            class="w-full border-gray-300 rounded-lg">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Email
                        </label>
                        <input type="email" name="email"
                            value="{{ old('email', $supplier->email) }}"
                            class="w-full border-gray-300 rounded-lg">
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">
                            Alamat
                        </label>
                        <textarea name="address" rows="3"
                            class="w-full border-gray-300 rounded-lg">{{ old('address', $supplier->address) }}</textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                            Update Supplier
                        </button>

                        <a href="{{ route('admin.suppliers.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
