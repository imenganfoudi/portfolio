<section id="portfolio" class="portfolio section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Portfolio</h2>
    <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
  </div>

  <div class="container">
    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

      <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
        <li data-filter="*" class="filter-active">All</li>
        @foreach($products->groupBy('category.name') as $categoryName => $items)
          <li data-filter=".filter-{{ Str::slug($categoryName ?? 'other') }}">
            {{ $categoryName ?? 'Other' }}
          </li>
        @endforeach
      </ul>

      <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

        @forelse($products as $product)
        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-{{ Str::slug($product->category->name ?? 'other') }}">
          
          <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('front-template/assets/img/masonry-portfolio/masonry-portfolio-1.jpg') }}"
               class="img-fluid" alt="{{ $product->name }}">
          
          <div class="portfolio-info">
            <h4>{{ $product->name }}</h4>
            <p>{{ number_format($product->price, 2) }} TND</p>
            <a href="{{ $product->image ? asset('storage/' . $product->image) : asset('front-template/assets/img/masonry-portfolio/masonry-portfolio-1.jpg') }}"
               title="{{ $product->name }}"
               data-gallery="portfolio-gallery"
               class="glightbox preview-link">
              <i class="bi bi-zoom-in"></i>
            </a>
          </div>
        </div>
        @empty
        <div class="col-12 text-center">
          <p>No products yet.</p>
        </div>
        @endforelse

      </div>
    </div>
  </div>

</section>