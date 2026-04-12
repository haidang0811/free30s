<div class="top-nav">
  <div>
    <a class="meunu-logo" href="{{ url('/') }}">
        <img src="{{ asset('main-logo.png') }}" alt="FREE30S" style="height:40px;">
    </a>
</div>
  <div>
    @auth
    <div class="dropdown d-flex align-items-center gap-2">
        <a class="btn btn-sm btn-warning" href="{{ url('/orders/vip/create') }}">
            <i class="bi bi-cart-fill me-1"></i>
            <span>MUA VIEW</span>
        </a>
      <button class="btn btn-sm btn-outline-dark text-dark bg-transparent border-0 dropdown-toggle d-flex align-items-center gap-1"
        type="button" id="userMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="d-none d-md-inline">
            Xin chào! {{ Auth::user()->name }},
        </span>

        <!-- Hiện icon user trên mobile -->
        <i class="bi bi-person-circle d-inline d-md-none fs-5"></i>
        <span style="color:#ff9900; font-weight:700; font-size:0.95rem;">
          {{ number_format(Auth::user()->coin, 0, ',', '.') }} xu
        </span>
      </button>

      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuButton">
        <li>
          <a class="dropdown-item" href="{{ route('profile.edit') }}">
            Thông tin cá nhân
          </a>
        </li>
        <li>
          <hr class="dropdown-divider">
        </li>
        <li>
          <a class="dropdown-item" href="{{ url('/upgrade') }}">
            Nạp xu
          </a>
        </li>
        <hr class="dropdown-divider">
        <li>
          <a class="dropdown-item" href="{{ url('/upgrade/history') }}">
            Lịch sử nạp xu
          </a>
        </li>
        
         <li>
          <hr class="dropdown-divider">
        </li>
        <li>
          <a class="dropdown-item" href="{{ url('/orders/vip/create') }}">
            Mua view
          </a>
        </li>
        <hr class="dropdown-divider">
        <li>
          <a class="dropdown-item" href="{{ url('/orders/vip/history') }}">
            Lịch sử mua view
          </a>
        </li>
        <li>
          <hr class="dropdown-divider">
        </li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item">
              Đăng xuất
            </button>
          </form>
        </li>
      </ul>
    </div>
    @else
    <a class="btn btn-sm btn-warning" href="{{ route('register') }}" style="padding: 6px;>
        <span>ĐĂNG KÝ NGAY</span>
    </a>
    <a href="{{ route('login') }}" class="btn btn-sm btn-link text-dark bg-transparent ms-2">Đăng nhập</a>
    @endauth
  </div>
</div>