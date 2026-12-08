<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($category->id) ? 'Edit' : 'Tambah' }} Kategori - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f8fafc; color: #0f172a; padding: 28px; }
        .container { max-width: 560px; margin: 0 auto; }
        h1 { font-size: 24px; font-weight: 800; margin-bottom: 20px; }
        .btn-back { display: inline-block; margin-bottom: 16px; font-size: 13px; color: #0ea5e9; font-weight: 600; text-decoration: none; }
        .panel { background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 24px; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 14px 0 6px; }
        input[type=text], select { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 14px; background: #f8fafc; }
        .checkbox { display: flex; align-items: center; gap: 8px; margin-top: 14px; font-size: 14px; }
        .btn-primary { display: inline-block; margin-top: 20px; padding: 10px 20px; border-radius: 10px; background: #0ea5e9; color: #fff; font-size: 14px; font-weight: 600; border: 0; cursor: pointer; }
        .error { color: #dc2626; font-size: 12px; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('categories.index') }}" class="btn-back">&larr; Kembali</a>
        <h1>{{ isset($category->id) ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>

        <div class="panel">
            <form method="POST" action="{{ isset($category->id) ? route('categories.update', $category) : route('categories.store') }}">
                @csrf
                @if(isset($category->id)) @method('PUT') @endif

                <label for="name">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required maxlength="100">
                @error('name')<div class="error">{{ $message }}</div>@enderror

                <div class="checkbox">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active" style="margin:0;">Aktif</label>
                </div>

                <button type="submit" class="btn-primary">{{ isset($category->id) ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
            </form>
        </div>
    </div>
</body>
</html>
