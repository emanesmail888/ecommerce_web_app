{{-- Chat composer: text + optional image (pick, drag & drop or paste). --}}
<form class="chat-form" data-no-loading enctype="multipart/form-data">
    <div class="chat-preview" hidden>
        <img alt="">
        <button type="button" class="btn-close btn-close-white" data-remove-image aria-label="{{ __('Remove') }}"></button>
    </div>
    <div class="d-flex gap-2 align-items-end w-100">
        <label class="btn btn-light btn-icon flex-shrink-0 mb-0" title="{{ __('Attach a photo') }}">
            <i class="fa fa-image"></i>
            <input type="file" name="image" accept="image/*" hidden>
        </label>
        <textarea name="body" rows="1" class="form-control" placeholder="{{ $placeholder }}" maxlength="2000"></textarea>
        <button type="submit" class="btn btn-brand btn-icon flex-shrink-0" aria-label="{{ __('Send') }}"><i class="fa fa-paper-plane"></i></button>
    </div>
</form>
