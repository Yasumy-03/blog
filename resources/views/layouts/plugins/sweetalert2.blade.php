
@if (session('success'))     
  {{-- <script src="{{ asset('adminlte/plugins/sweetalert2/sweetalert2.js') }}"></script> --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 
  <script>
    Swal.fire({
      icon: 'success',
      title: '¡Éxito!',
      text: '{{ session('success') }}',
      showConfirmButton: false,       // Oculta el botón
      timer: 1500,                    // 2 segundos
      timerProgressBar: true          // Opcional: muestra una barra de progreso
    });
  </script>

@endif


@if (session('error'))     
  {{-- <script src="{{ asset('adminlte/plugins/sweetalert2/sweetalert2.js') }}"></script> --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 
  <script>
    Swal.fire({
      icon: 'error',
      title: 'Error!',
      text: '{{ session('error') }}',
      showConfirmButton: false,       // Oculta el botón
      timer: 1500,                    // 2 segundos
      timerProgressBar: true          // Opcional: muestra una barra de progreso
    });
  </script>

@endif