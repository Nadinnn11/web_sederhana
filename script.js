document.addEventListener('DOMContentLoaded', () => {
  // kategori produk
  const btnCatAll = document.querySelectorAll('.btn-cat');
  const produkCards = document.querySelectorAll('.produk-card');


  btnCatAll.forEach(btn => {
    btn.addEventListener('click', () => {
      const cat = btn.getAttribute('data-cat');
      btnCatAll.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      produkCards.forEach(card =>{
       if (cat === 'semua' || card.getAttribute('data-cat') === cat) {
          card.style.display = '';
         } else {
          card.style.display = 'none';
         }
       });
      });
    });
  });



// data produk dalam keranjang
let keranjang = [];
const listKeranjang = document.getElementById('keranjang-list');
const totalHarga = document.getElementById('total-harga');



// update keranjang
function updateKeranjang(){
  listKeranjang.innerHTML = '';
  let total = 0;


// menjumlahkan total harga
keranjang.forEach((item, index) => {
  const li = document.createElement('li');
  li.className = 'list-group-item d-flex justify-content-between align-items-center';
  li.textContent = item.nama + ' - Rp ' + item.harga.toLocaleString('id-ID');

  const btnCancel = document.createElement('button');
  btnCancel.textContent = 'Batalkan';
  btnCancel.className = 'btn btn-sm btn-danger';
  btnCancel.onclick = () => {
      Swal.fire({
      title: 'Apakah kamu yakin akan menghapus produk ini?',
      showDenyButton: true,
      confirmButtonText: 'Hapus',
      denyButtonText: `tidak`
    }).then((result) => {
    
        if (result.isConfirmed) {
          keranjang.splice(index, 1)
          updateKeranjang();
          Swal.fire("Dibatalkan!", "Paket dihapus dari keranjang", "success");
        } else if (result.isDenied) {
          Swal.fire("Tidak jadi dibatalkan", "", "info");
        }
      });
    };
    li.appendChild(btnCancel);
    listKeranjang.appendChild(li);
    total += item.harga;
  });
  totalHarga.textContent = 'total : Rp ' + total.toLocaleString('id-ID');
  }

// menambah produk ke keranjang ketika di klik
document.querySelectorAll('.btn-add').forEach(btn => {
  btn.addEventListener('click', () => {
    const nama = btn.getAttribute('data-nama');
    const harga = parseInt(btn.getAttribute('data-harga'));
    if (keranjang.find (item => item.nama === nama )) {
      Swal.fire ({
        icon: 'error',
        title: 'Oops...',
        text: 'Produk yang kamu pilih sudah ada dalam keranjang!',
        footer: ''
      });
      return;
    }

    keranjang.push({ nama, harga });
    updateKeranjang();
    Swal.fire({
      icon: 'success',
      title: 'YEEE!',
      text: 'Paket ditambahkan ke keranjang'
      });
    });
  });

