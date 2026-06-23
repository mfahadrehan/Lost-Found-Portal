const items = [
  {
    title: "Black Wallet",
    date: "May 11",
    location: "Library",
    image: "../Lost Found Portal/Assets/Images/black wallet.jpeg"  // ✅ Local path
  },
  {
    title: "Laptop Bag",
    date: "May 10",
    location: "Cafeteria",
    image: "../Lost Found Portal/Assets/Images/Laptop bag.jpeg"
  },
  {
    title: "iPhone 13",
    date: "May 9",
    location: "Auditorium",
    image: "../Lost Found Portal/Assets/Images/ip 13.jpeg"
  }
];

window.addEventListener("DOMContentLoaded", () => {
  const container = document.getElementById("itemsContainer");

  items.forEach((item, index) => {
    const card = document.createElement("div");
    card.className = "item-card";
    card.innerHTML = `
      <img src="${item.image}" alt="${item.title}">
      <h3>${item.title}</h3>
      <p>Date: ${item.date}</p>
      <p>Location: ${item.location}</p>
    `;
    container.appendChild(card);

    setTimeout(() => {
      card.classList.add("show");
    }, 200 * index);
  });
});
