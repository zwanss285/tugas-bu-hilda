<?php
// app/Http/Controllers/Admin/ServiceController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::orderBy('created_at', 'desc')->get();
        return view('admin.service.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.service.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_service' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'estimasi_jam' => 'required|numeric|min:0.5',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        // Upload foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '_' . Str::slug($request->nama_service) . '.' . $foto->getClientOriginalExtension();
            $path = $foto->storeAs('services', $filename, 'public');
            $data['foto'] = '/storage/' . $path;
        }

        Service::create($data);

        return redirect()->route('admin.service.index')
            ->with('success', 'Service berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return view('admin.service.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('admin.service.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nama_service' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'estimasi_jam' => 'required|numeric|min:0.5',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'hapus_foto' => 'nullable|in:1'
        ]);

        $data = $request->all();
        
        // Handle hapus foto
        if ($request->has('hapus_foto') && $request->hapus_foto == 1) {
            if ($service->foto && file_exists(public_path($service->foto))) {
                unlink(public_path($service->foto));
            }
            $data['foto'] = null;
        }
        
        // Upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($service->foto && file_exists(public_path($service->foto))) {
                unlink(public_path($service->foto));
            }
            
            $foto = $request->file('foto');
            $filename = time() . '_' . Str::slug($request->nama_service) . '.' . $foto->getClientOriginalExtension();
            $path = $foto->storeAs('services', $filename, 'public');
            $data['foto'] = '/storage/' . $path;
        }

        $service->update($data);

        return redirect()->route('admin.service.index')
            ->with('success', 'Service berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        // Hapus file foto
        if ($service->foto && file_exists(public_path($service->foto))) {
            unlink(public_path($service->foto));
        }
        
        $service->delete();
        
        return redirect()->route('admin.service.index')
            ->with('success', 'Service berhasil dihapus');
    }
}