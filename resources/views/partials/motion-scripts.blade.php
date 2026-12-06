@if (empty($dashboard))
    {{-- Halaman utama: GSAP + ScrollTrigger + Lenis --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
@endif
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
<script src="{{ asset('js/shared/smooth.js') }}"></script>
@if (!empty($dashboard))
    {{-- Dashboard: tanpa GSAP --}}
    <script src="{{ asset('js/shared/motion.js') }}"></script>
@endif