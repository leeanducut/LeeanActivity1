<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Girlies Things System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: #f7f9fc;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      max-width: 480px;
      margin: 50px auto;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .card-header {
      background: linear-gradient(90deg, #4CAF50, #2E7D32);
      color: white;
      font-weight: 600;
      font-size: 1.5rem;
      text-align: center;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }
    label {
      font-weight: 600;
      color: #2E7D32;
    }
    .form-select, .form-control {
      border-radius: 8px;
      padding: 0.5rem 0.75rem;
      font-size: 1rem;
    }
    .btn-submit {
      background: #2E7D32;
      border: none;
      padding: 0.6rem 1.6rem;
      font-size: 1.1rem;
      border-radius: 8px;
      transition: background 0.3s ease;
      width: 100%;
    }
    .btn-submit:hover {
      background: #27632a;
    }
  </style>
</head>
<body>

<div class="card shadow-sm">
  <div class="card-header">
    Girlies Things System
  </div>
  <div class="card-body">
    <form action="backendd.php" method="POST" id="backend-form" novalidate>
      <!-- Product -->
      <div class="mb-4">
        <label for="productname" class="form-label">Product</label>
        <select name="product_name" id="productname" class="form-select" required>
          <option value="" disabled selected>Select a product</option>
          <option value="Makeup">Makeup</option>
          <option value="Bags">Bags</option>
          <option value="Acccessories">Acccessories</option>
        </select>
      </div>

      <!-- Type -->
      <div class="mb-4">
        <label for="brand" class="form-label">Type</label>
        <select name="brand" id="brand" class="form-select" required>
          <option value="" disabled selected>Select Type</option>
          <optgroup label="Makeup">
            <option value="Foundation">Foundation ($550)</option>
            <option value="Blush">Blush ($345)</option>
            <option value="Powder">Powder ($220)</option>
          </optgroup>
          <optgroup label="Bags">
            <option value="Chanel">Chanel Bag ($14599)</option>
            <option value="Dior">Dior Bag ($12899)</option>
            <option value="Celine">Celine Bag ($10999)</option>
          </optgroup>
          <optgroup label="Acccessories">
            <option value="Necklace">Necklace($14599)</option>
            <option value="Bracelet">Bracelet($12899)</option>
            <option value="Ring">Ring ($10999)</option>
          </optgroup>
        </select>
      </div>

      <!-- Quantity -->
      <div class="mb-4">
        <label for="quantity" class="form-label">Quantity</label>
        <input type="number" name="quantity"id="quantity"class="form-control"min="1"value="1"required />
      </div>

      <!-- Total Amount -->
      <!-- Payment -->
      <div class="mb-4">
         <label for="payment" class="form-label">Payment Amount</label>
        <input type="number"name="payment" id="payment"class="form-control"min="0"step="0.01"placeholder="Enter payment amount"required/>
      </div>
      <button type="submit" class="btn-submit">Calculate Total</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const productSelect = document.getElementById('productname');
  const brandSelect = document.getElementById('brand');

  // Store all options grouped by product category
  const optionsByProduct = {
    Makeup: [
      { value: 'Foundation', text: 'Foundation ($550)' },
      { value: 'Blush', text: 'Blush ($345)' },
      { value: 'Powder', text: 'Powder ($220)' },
    ],
    Bags: [
      { value: 'Chanel', text: 'Chanel ($14,599)' },
      { value: 'Dior', text: 'Dior ($12,899)' },
      { value: 'Celine', text: 'Celine($10,999)' },
    ],
    Acccessories: [
      { value: 'Necklace', text: 'Necklace ($350)' },
      { value: 'Bracelet', text: 'Bracelet ($299)' },
      { value: 'Ring', text: 'Ring ($550)' },
    ],
  };

  productSelect.addEventListener('change', () => {
    const selectedProduct = productSelect.value;
    
    // Clear the brandSelect options
    brandSelect.innerHTML = '';

    // Add a default disabled option
    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.text = 'Select type';
    defaultOption.disabled = true;
    defaultOption.selected = true;
    brandSelect.appendChild(defaultOption);

    // Add relevant options for the selected product
    if (optionsByProduct[selectedProduct]) {
      optionsByProduct[selectedProduct].forEach(opt => {
        const optionElement = document.createElement('option');
        optionElement.value = opt.value;
        optionElement.text = opt.text;
        brandSelect.appendChild(optionElement);
      });
    }
  });
</script>

</body>
</html>
