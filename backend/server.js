const express = require("express");
const cors = require("cors");
const app = express();
const PORT = 5000;

app.use(cors());
app.use(express.json());

app.get("/produk/:value", (req, res) => {
  const { value } = req.params;
  const num = parseInt(value);

  if (isNaN(num)) {
    return res.status(400).json({ message: "Parameter bukan angka" });
  }

  const isGanjil = num % 2 === 1;
  const alertType = isGanjil ? "warning" : "success";
  const message = `Nilai ini adalah ${isGanjil ? "ganjil" : "genap"}`;

  return res.json({ message, alertType });
});

app.listen(PORT, () => {
  console.log(`Server running on http://localhost:${PORT}`);
});
