<section id="hero" class="hero section">

  <img src="{{ isset($hero) && $hero->image ? asset('storage/' . $hero->image) : asset('front-template/assets/img/hero-bg.jpg') }}"
       alt="" data-aos="fade-in">

  <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h2>{{ $hero->title ?? 'Default Title' }}</h2>
        <p>{{ $hero->slogan ?? 'Default slogan' }}</p>
        <a href="{{ $hero->btn_link ?? route('front.about') }}" class="btn-get-started">
          {{ $hero->btn_content ?? 'About Me' }}
        </a>
      </div>
    </div>
  </div>

</section>