let cart = [];

function addToCart(namaProduk) {
  // cek produk sudah ada
  if (cart.includes(namaProduk)) {
    Swal.fire({
      icon: "warning",
      title: "Ups...",
      text: "Produk ini sudah ada di keranjang! 🎀",
    });
    return;
  }

  cart.push(namaProduk);
  renderCart();

  Swal.fire({
    icon: "success",
    title: "Yay! 🍓",
    text: namaProduk + " berhasil ditambahkan ke keranjang!",
    showConfirmButton: false,
    timer: 1500,
  });
}

function renderCart() {
  let cartList = document.getElementById("cart");
  cartList.innerHTML = "";

  cart.forEach((item, index) => {
    let li = document.createElement("li");
    li.innerHTML = `${item} <button onclick="removeItem(${index})">Hapus</button>`;
    cartList.appendChild(li);
  });
}

function removeItem(index) {
  Swal.fire({
    title: "Apakah kamu yakin?",
    text: "Produk akan dihapus dari keranjang 💔",
    icon: "question",
    showCancelButton: true,
    confirmButtonColor: "#ff3f95",
    cancelButtonColor: "#777",
    confirmButtonText: "Hapus",
  }).then((result) => {
    if (result.isConfirmed) {
      cart.splice(index, 1);
      renderCart();

      Swal.fire({
        icon: "success",
        title: "Dihapus!",
        text: "Produk berhasil dihapus 🎀",
        timer: 1300,
      });
    }
  });
}
