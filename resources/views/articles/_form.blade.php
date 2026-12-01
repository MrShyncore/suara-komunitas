<div class="mb-3">
    <label for="title" class="form-label">Judul</label>
    <input type="text" name="title" id="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $article->title) }}">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select name="category_id" id="category_id"
            class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $article->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label d-block">Tag</label>
    @php
        $selectedTags = old('tags', $article->tags->pluck('id')->toArray());
    @endphp
    @foreach ($tags as $tag)
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="tags[]"
                   id="tag-{{ $tag->id }}" value="{{ $tag->id }}"
                   @checked(in_array($tag->id, $selectedTags))>
            <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
        </div>
    @endforeach
    @error('tags.*')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="cover_image" class="form-label">Gambar Sampul (opsional)</label>
    @if ($article->cover_image)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $article->cover_image) }}"
                alt="Sampul" class="img-thumbnail" style="max-height: 150px;">
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="remove_cover"
                    id="remove_cover" value="1">
                <label class="form-check-label" for="remove_cover">
                    Hapus gambar sampul
                </label>
            </div>
        </div>
    @endif
    <input type="file" name="cover_image" id="cover_image" accept="image/*"
           class="form-control @error('cover_image') is-invalid @enderror">
    @error('cover_image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="content" class="form-label">Isi Artikel</label>
    <textarea name="content" id="content" rows="10"
              class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>
    @error('content')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" id="status"
            class="form-select @error('status') is-invalid @enderror">
        <option value="draft" @selected(old('status', $article->status ?? 'draft') === 'draft')>Draft</option>
        <option value="published" @selected(old('status', $article->status) === 'published')>Published</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('articles.index') }}" class="btn btn-secondary">Batal</a>