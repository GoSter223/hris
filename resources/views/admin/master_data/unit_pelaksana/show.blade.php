@extends('layout.master')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Detail Unit Pelaksana</h1>
    <div class="bg-white shadow-lg rounded-lg p-6">
        <div class="mb-4">
            <p class="text-sm font-bold text-gray-600">Nama Unit Pelaksana:</p>
            <p class="text-xl font-semibold text-gray-800">{{ $unitPelaksana->nama_unit_pelaksana }}</p>
        </div>
        <div class="mb-4">
            <p class="text-sm font-bold text-gray-600">Alamat:</p>
            <p class="text-gray-800">{{ $unitPelaksana->alamat }}</p>
        </div>
        <div class="mb-4">
            <p class="text-sm font-bold text-gray-600">Nomor Telepon:</p>
            <p class="text-gray-800">{{ $unitPelaksana->nomor_telepon }}</p>
        </div>
        <div class="flex justify-between mt-6">
            <a href="{{ route('admin.master_data.unit_pelaksana.edit', $unitPelaksana->id_unit_pelaksana) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out">
                Edit
            </a>
            <a href="{{ route('admin.master_data.unit_pelaksana.index') }}" class="inline-block align-baseline font-bold text-sm text-gray-600 hover:text-gray-800">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
