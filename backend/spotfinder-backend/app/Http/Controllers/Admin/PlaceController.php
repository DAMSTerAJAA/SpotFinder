<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePlaceRequest;
use App\Http\Requests\Admin\UpdatePlaceRequest;
use App\Models\Category;
use App\Models\Facility;
use App\Models\Place;
use App\Models\PlaceFacility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Place::query()->with('category');

        if ($search = $request->query('q')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('address', 'like', "%{$search}%"));
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return view('admin.places.index', [
            'places' => $query->orderBy('name')->paginate(10)->withQueryString(),
            'q' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.places.form', $this->formData(new Place([
            'status' => Place::STATUS_ACTIVE,
            'area' => 'President University',
        ])));
    }

    public function store(StorePlaceRequest $request): RedirectResponse
    {
        $place = DB::transaction(function () use ($request) {
            $data = $request->validated();
            $place = Place::create($this->prepare($data));
            $this->syncFacilities($place, $data['facilities'] ?? []);

            return $place;
        });

        return redirect()->route('admin.places.index')->with('status', "Tempat \"{$place->name}\" berhasil ditambahkan.");
    }

    public function edit(Place $place): View
    {
        $place->load('facilities');

        return view('admin.places.form', $this->formData($place));
    }

    public function update(UpdatePlaceRequest $request, Place $place): RedirectResponse
    {
        DB::transaction(function () use ($request, $place) {
            $data = $request->validated();
            $place->update($this->prepare($data));
            $this->syncFacilities($place, $data['facilities'] ?? []);
        });

        return redirect()->route('admin.places.index')->with('status', "Tempat \"{$place->name}\" berhasil diperbarui.");
    }

    /**
     * Nonaktifkan tempat (bukan hard delete) agar data historis tetap utuh.
     */
    public function deactivate(Place $place): RedirectResponse
    {
        $place->update(['status' => Place::STATUS_INACTIVE]);

        return redirect()->route('admin.places.index')->with('status', "Tempat \"{$place->name}\" dinonaktifkan.");
    }

    public function activate(Place $place): RedirectResponse
    {
        $place->update(['status' => Place::STATUS_ACTIVE]);

        return redirect()->route('admin.places.index')->with('status', "Tempat \"{$place->name}\" diaktifkan kembali.");
    }

    private function formData(Place $place): array
    {
        return [
            'place' => $place,
            'categories' => Category::orderBy('name')->get(),
            'facilities' => Facility::orderBy('name')->get(),
            'statuses' => [
                PlaceFacility::STATUS_AVAILABLE => 'Tersedia',
                PlaceFacility::STATUS_UNAVAILABLE => 'Tidak tersedia',
                PlaceFacility::STATUS_UNKNOWN => 'Belum diketahui',
            ],
        ];
    }

    private function prepare(array $data): array
    {
        unset($data['facilities']);

        $data['slug'] = $this->uniqueSlug($data['name'], $data['slug'] ?? null);

        return $data;
    }

    private function uniqueSlug(string $name, ?string $current): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (Place::where('slug', $slug)->when($current, fn ($q) => $q->where('slug', '!=', $current))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    /**
     * @param  array<int|string, string>  $statuses  facility_id => status
     */
    private function syncFacilities(Place $place, array $statuses): void
    {
        $pivot = [];
        foreach ($statuses as $facilityId => $status) {
            $pivot[(int) $facilityId] = ['status' => $status];
        }

        $place->facilities()->sync($pivot);
    }
}
