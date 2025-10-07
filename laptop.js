let allLaptops = [];
fetch('laptop.json')
  .then(res => res.json())
  .then(products => {
    allLaptops = products.filter(p => p.category === 'laptop');
    renderLaptops(allLaptops);
  });

function applyFilters() {
  let filtered = allLaptops;

  const procVal = document.getElementById('processor-filter').value;
  if (procVal) {
    filtered = filtered.filter(l => l.specs.processor === procVal);
  }

  const ramVal = document.getElementById('ram-filter').value;
  if (ramVal) {
    filtered = filtered.filter(l => l.specs.ram === ramVal);
  }

  const storageVal = document.getElementById('storage-filter').value;
  if (storageVal) {
    filtered = filtered.filter(l => l.specs.storage === storageVal);
  }

  renderLaptops(filtered);
}


function renderLaptops(laptops) {
  const grid = document.getElementById("laptop-grid");
  grid.innerHTML = "";

  if (laptops.length === 0) {
    renderLaptops(allLaptops); 
    alert("❌ No laptops found matching your filters.");
    return;
  }
  laptops.forEach(laptop => {
    grid.innerHTML += `
      <div class="product-item">
        <a href="${laptop.link}"><img src="${laptop.image}" alt="${laptop.name}"></a>
        <div>
          <h2>${laptop.name}</h2>
          <p>${laptop.info}</p>
          <p>• Processor: ${laptop.specs.processor}
          • RAM: ${laptop.specs.ram}
          • Storage: ${laptop.specs.storage}</p>
          <h3>Price: ₹${laptop.price}</h3>
        </div>
        <a href="${laptop.link}" class="view-product-btn">View Product</a>
      </div>
    `;
  });
}
