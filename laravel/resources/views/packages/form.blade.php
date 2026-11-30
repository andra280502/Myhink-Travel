<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $package->exists ? 'Edit' : 'Tambah' }} Paket</title><style>body{font-family:Arial,sans-serif;background:#f8fafc;color:#0f172a}.card{max-width:680px;margin:40px auto;padding:28px;background:white;border-radius:16px;box-shadow:0 4px 20px #0f172a10}label{display:block;font-weight:600;margin:16px 0 6px}input,select,textarea{width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:8px}textarea{min-height:110px}.btn{margin-top:18px;padding:10px 16px;border:0;border-radius:8px;background:#0284c7;color:white;text-decoration:none;cursor:pointer}.error{color:#b91c1c;margin:4px 0}</style></head><body><main class="card">
<h1>{{ $package->exists ? 'Edit' : 'Tambah' }} Paket Wisata</h1>
@if($errors->any())<div class="error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="post" enctype="multipart/form-data" action="{{ $package->exists ? route('packages.update', $package) : route('packages.store') }}">@csrf @if($package->exists)@method('PUT')@endif
<label for="name">Nama paket</label><input id="name" name="name" maxlength="150" required value="{{ old('name', $package->name ?? $package->title) }}">
@if(\Illuminate\Support\Facades\Schema::hasColumn('packages','destination'))<label for="destination">Destinasi</label><input id="destination" name="destination" maxlength="150" required value="{{ old('destination', $package->destination) }}">@endif
<label for="category_id">Kategori</label><select id="category_id" name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $package->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select>
<label for="price">Harga (Rp)</label><input id="price" type="number" name="price" min="1" step="0.01" required value="{{ old('price', $package->price) }}">
<label for="description">Deskripsi</label><textarea id="description" name="description" required>{{ old('description', $package->description) }}</textarea>
<label for="photo">Foto (JPG, PNG, WEBP; maksimal 5 MB)</label><input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">@if($package->image_path)<p>Foto saat ini: {{ $package->image_path }}</p>@endif
<button class="btn">Simpan</button> <a class="btn" style="background:#64748b" href="{{ route('packages.index') }}">Batal</a>
</form></main></body></html>
