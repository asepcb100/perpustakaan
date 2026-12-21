@if ($errors->any())
    @php
        $swalTitle = 'Ada '.$errors->count().' kesalahan pada form.';
        $swalMessages = $errors->all();
    @endphp

    <div x-data
         x-init="window.Swal && Swal.fire({
             icon: 'error',
             title: @js($swalTitle),
             html: `<ul class='mt-2 list-disc pl-5 text-left text-[13px] text-[#606060]'>` + @js($swalMessages).map((message) => `<li>${message}</li>`).join('') + `</ul>`,
             confirmButtonText: 'Mengerti',
             confirmButtonColor: '#C9402F',
             customClass: { popup: 'rounded-2xl' }
         })"></div>
@endif
