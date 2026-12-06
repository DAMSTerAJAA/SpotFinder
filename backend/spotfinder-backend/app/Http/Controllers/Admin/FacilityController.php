<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::withCount('placeFacilities')->orderBy('name')->get(),
            'editing' => null,
        ]);
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::withCount('placeFacilities')->orderBy('name')->get(),
            'editing' => $facility,
        ]);
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Facility::create($data + ['slug' => Str::slug($data['name'])]);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas ditambahkan.');
    }

    public function update(StoreFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $facility->update($data + ['slug' => Str::slug($data['name'])]);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas dihapus.');
    }
}
