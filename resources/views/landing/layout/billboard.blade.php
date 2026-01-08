@php use Illuminate\Support\Str; @endphp

<section id="billboard" 
  class="position-relative overflow-hidden bg-light-blue pt-5"
  style="margin-top: 80px;">
  <div class="swiper main-swiper">
    <div class="swiper-wrapper">

      @foreach($billboards as $item)
      <div class="swiper-slide">
        <div class="container">
          <div class="row d-flex align-items-center">
            
            <div class="col-md-6">
              <div class="banner-content">
                <h1 class="display-5 text-uppercase text-dark pb-3">
                  {{ $item->name }}
                </h1>
                <p class="mb-4 text-muted">
                  {{ Str::limit($item->description, 80) }}
                </p>
                <a href="#" class="btn btn-medium btn-dark text-uppercase btn-rounded-none">
                  Shop Product
                </a>
              </div>
            </div>

            <div class="col-md-5">
              <div class="image-holder text-center">
                <img 
                  src="{{ asset('uploads/products/'.$item->image) }}" 
                  class="img-fluid"
                  alt="{{ $item->name }}">
              </div>
            </div>

          </div>
        </div>
      </div>
      @endforeach

    </div>
  </div>

  <div class="swiper-icon swiper-arrow swiper-arrow-prev">
    <svg class="chevron-left">
      <use xlink:href="#chevron-left" />
    </svg>
  </div>
  <div class="swiper-icon swiper-arrow swiper-arrow-next">
    <svg class="chevron-right">
      <use xlink:href="#chevron-right" />
    </svg>
  </div>
</section>
