<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Package;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackageController extends Controller
{
    private function nameColumn(): string
    {
        return Schema::hasColumn('packages', 'name') ? 'name' : 'title';
    }

    public function index(): View
    {
        $packages = Package::with('category')
            ->when(request('q'), function ($query, $q) {
                $nameColumn = $this->nameColumn();
                $query->where(function ($query) use ($q, $nameColumn) {
                    $query->where($nameColumn, 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
                if (Schema::hasColumn('packages', 'destination')) {
                    $query->orWhere('destination', 'like', "%{$q}%");
                }
            })
            ->latest('id')->paginate(10);
        return view('packages.index', compact('packages'));
    }

    public function exportPdf()
    {
        $packages = Package::with('category')->latest('id')->get();
        $pdf = Pdf::loadView('packages.pdf', compact('packages'))->setPaper('a4', 'portrait');
        return $pdf->stream('laporan-paket-wisata.pdf');
    }

    public function create(): View
    {
        $package = new Package();
        return view('packages.form', ['package' => $package, 'categories' => $this->categories()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $package = new Package();
        $this->savePackage($package, $data, $request);
        return redirect()->route('packages.index')->with('success', 'Paket wisata berhasil ditambahkan.');
    }

    public function edit(Package $package): View
    {
        return view('packages.form', ['package' => $package, 'categories' => $this->categories()]);
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $data = $this->validated($request);
        $this->savePackage($package, $data, $request);
        return redirect()->route('packages.index')->with('success', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        try {
            $package->delete();
        } catch (QueryException $exception) {
            return back()->with('error', 'Paket tidak dapat dihapus karena sudah digunakan dalam pemesanan.');
        }

        return redirect()->route('packages.index')->with('success', 'Paket wisata berhasil dihapus.');
    }

    private function categories()
    {
        $query = Category::query();
        if (Schema::hasColumn('categories', 'is_active')) {
            $query->where('is_active', 1);
        }
        return $query->orderBy('name')->get();
    }

    private function validated(Request $request): array
    {
        $rules = [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:150'],
            'price' => ['required', 'numeric', 'gt:0'],
            'description' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
        if (Schema::hasColumn('packages', 'destination')) {
            $rules['destination'] = ['required', 'string', 'max:150'];
        }
        return $request->validate($rules);
    }

    private function savePackage(Package $package, array $data, Request $request): void
    {
        $nameColumn = $this->nameColumn();
        $package->category_id = $data['category_id'];
        $package->{$nameColumn} = $data['name'];
        if ($nameColumn === 'name' && Schema::hasColumn('packages', 'title')) {
            $package->title = $data['name'];
        }
        if (Schema::hasColumn('packages', 'destination')) {
            $package->destination = $data['destination'];
        }
        $package->price = $data['price'];
        $package->description = $data['description'];
        if (Schema::hasColumn('packages', 'status')) {
            $package->status = 'active';
        }
        if (Schema::hasColumn('packages', 'is_active')) {
            $package->is_active = 1;
        }
        if (!$package->exists) {
            if (Schema::hasColumn('packages', 'duration_days')) $package->duration_days = 1;
            if (Schema::hasColumn('packages', 'quota')) $package->quota = 10;
        }
        if ($request->hasFile('photo')) {
            $package->image_path = $request->file('photo')->store('packages', 'public');
        }
        $package->save();
    }
}
