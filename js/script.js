/*------------------- Toggler Menu -------------------- */
function toggleMenu(el) {
  el.classList.toggle("open");
  document.getElementById("menu").classList.toggle("show");
}
/*----------------------- Reservasi -------------------------- */
document.addEventListener('DOMContentLoaded', function () {
  const selectTipe = document.getElementById('tipe_room');
  const formTipe = document.getElementById('form-tipe');
  const tabelKamarDiv = document.getElementById('tabel-kamar');
  const formBooking = document.getElementById('form-booking');

  selectTipe.addEventListener('change', function () {
    const tipe = this.value;
    if (tipe !== '') {
      const xhr = new XMLHttpRequest();
      xhr.open('POST', 'reservasi.php', true);
      xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
      xhr.onload = function () {
        if (xhr.status === 200) {
          tabelKamarDiv.innerHTML = xhr.responseText;
          attachButtonHandlers();
        }
      };
      xhr.send('tipe_room_ajax=' + encodeURIComponent(tipe));
    } else {
      tabelKamarDiv.innerHTML = '';
      formBooking.style.display = 'none';
    }
  });

  function attachButtonHandlers() {
    const buttons = document.querySelectorAll('.pilih-kamar');
    buttons.forEach(btn => {
      btn.addEventListener('click', function () {
        const noRoom = this.dataset.no;
        const tipeRoom = this.dataset.tipe;

        document.getElementById('no_room').value = noRoom;
        document.getElementById('tipe_room_selected').value = tipeRoom;

        // Sembunyikan tabel kamar dan form-tipe
        tabelKamarDiv.style.display = 'none';
        formTipe.style.display = 'none';

        // Tampilkan form booking
        formBooking.style.display = 'block';
        formBooking.scrollIntoView({ behavior: 'smooth' });
      });
    });
  }
});

/*=============== halaman about ======================*/
var swiper = new Swiper(".about-swiper", {
  loop: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

AOS.init({
  duration: 1000,
  once: true
});

/*=============== halaman activities ======================*/
var swiper = new Swiper(".activities-slider", {
    loop: true,
    grabCursor: true,
    spaceBetween: 20,
    autoplay: {
    delay: 2500,
    disableOnInteraction: false,
    },
    pagination: {
    el: ".swiper-pagination",
    clickable: true,
    },
    breakpoints: {
    0: {
    slidesPerView: 1,
    },
    576: {
    slidesPerView: 2,
    },
    768: {
    slidesPerView: 3,
    },
    1024: {
        slidesPerView: 4,
    },
    },
});