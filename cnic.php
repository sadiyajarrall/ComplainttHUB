<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CNIC Validation Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }
    input {
      padding: 8px;
      font-size: 16px;
      width: 250px;
    }
    .error {
      color: red;
      font-size: 14px;
    }
    .valid {
      color: green;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <h2>CNIC Validation Form</h2>
  <form id="cnicForm">
    <label for="cnic">Enter CNIC (13 digits):</label><br>
    <input type="text" id="cnic" name="cnic" maxlength="13" required><br>
    <span id="cnicError" class="error"></span><br><br>
    <button type="submit">Submit</button>
  </form>

  <script>
    const cnicInput = document.getElementById('cnic');
    const cnicError = document.getElementById('cnicError');
    const cnicPattern = /^\d{13}$/;

    // Prevent non-numeric input
    cnicInput.addEventListener('keypress', function (e) {
      if (!/[0-9]/.test(e.key)) {
        e.preventDefault();
      }
    });

    // Optional: prevent pasting
    cnicInput.addEventListener('paste', function (e) {
      e.preventDefault();
      cnicError.textContent = 'Pasting is not allowed.';
    });

    // Real-time validation
    cnicInput.addEventListener('input', function () {
      const value = cnicInput.value;
      if (!/^\d*$/.test(value)) {
        cnicError.textContent = 'Only numeric digits are allowed.';
      } else if (value.length < 13) {
        cnicError.textContent = `CNIC must be exactly 13 digits. (${value.length}/13)`;
      } else if (!cnicPattern.test(value)) {
        cnicError.textContent = 'Invalid CNIC format.';
      } else {
        cnicError.textContent = '';
      }
    });

    // Form submit validation
    document.getElementById('cnicForm').addEventListener('submit', function (e) {
      const value = cnicInput.value;
      if (!cnicPattern.test(value)) {
        cnicError.textContent = 'Please enter a valid 13-digit CNIC.';
        e.preventDefault();
      }
    });
  </script>

</body>
</html>
