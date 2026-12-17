<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="font-head fs-3 text-white mb-2">E-Shopper</div>
                <p class="small">{{ __('Carefully picked fashion for the whole family, delivered to your door.') }}</p>
                <div class="social mt-3">
                    <a href="#" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>{{ __('Shop') }}</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    @foreach ($menuCategories->take(5) as $cat)
                        <li><a href="{{ route('showProducts', $cat->id) }}">{{ $cat->display_name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>{{ __('Help') }}</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="{{ route('contact_us') }}">{{ __('Contact us') }}</a></li>
                    <li><a href="{{ route('profile.orders') }}">{{ __('My orders') }}</a></li>
                    <li><a href="{{ route('wishlist') }}">{{ __('Wishlist') }}</a></li>
                    <li><a href="{{ route('chat.index') }}">{{ __('Ask a question') }}</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>{{ __('Newsletter') }}</h6>
                <p class="small">{{ __('Get new arrivals and offers first.') }}</p>
                {{-- <form class="newsletter d-flex gap-2" onsubmit="event.preventDefault(); window.toast(@js(__('Thanks for subscribing!'))); this.reset();" data-no-loading>
                    <input type="email" class="form-control" placeholder="{{ __('Your email') }}" required>
                    <button class="btn btn-brand">{{ __('Join') }}</button>
                </form> --}}
                <form class="newsletter d-flex gap-2"
      action="{{ route('newsletter.store') }}"
      method="POST"
      data-no-loading>
    @csrf
    <input type="email"
           name="email"
           class="form-control"
           placeholder="{{ __('Your email') }}"
           value="{{ old('email') }}"
           required>
    <button class="btn btn-brand">{{ __('Join') }}</button>
</form>

{{-- @if (session('success'))
    <div class="small text-success mt-2">{{ session('success') }}</div>
@endif

@if ($errors->has('email'))
    <div class="small text-danger mt-2">{{ $errors->first('email') }}</div>
@endif --}}
            </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between gap-2 border-top border-secondary-subtle border-opacity-25 mt-5 pt-3 small">
            <span>&copy; {{ date('Y') }} {{ __('E-Shopper. Built by Eman Esmail.') }}</span>
            <span><i class="fa fa-cc-visa fa-lg me-2"></i><i class="fa fa-cc-mastercard fa-lg me-2"></i><i class="fa fa-cc-paypal fa-lg"></i></span>
        </div>
    </div>
</footer>
