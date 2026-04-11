<div class="mb-3">
    <label>Title</label>
    <input type="text" name="title" class="form-control" 
           value="{{ old('title', $hero->title ?? '') }}">
</div>

<div class="mb-3">
    <label>Slogan</label>
    <input type="text" name="slogan" class="form-control" 
           value="{{ old('slogan', $hero->slogan ?? '') }}">
</div>

<div class="mb-3">
    <label>Button Link</label>
    <input type="text" name="btn_link" class="form-control" 
           value="{{ old('btn_link', $hero->btn_link ?? '') }}">
</div>

<div class="mb-3">
    <label>Button Content</label>
    <input type="text" name="btn_content" class="form-control" 
           value="{{ old('btn_content', $hero->btn_content ?? '') }}">
</div>

<div class="mb-3">
    <label>Image</label>
    @if(!empty($hero->image))
        <div class="mb-2">
            <img src="{{ asset('storage/' . $hero->image) }}" width="150">
        </div>
    @endif
    <input type="file" name="image" class="form-control" accept="image/*">
    <small class="text-muted">Laisser vide pour garder l'image actuelle</small>
</div>