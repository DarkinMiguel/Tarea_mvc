<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CRUD Productos MVC</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    a { text-decoration: none; }
    table { border-collapse: collapse; width: 100%; margin-top: 12px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background: #f3f3f3; }
    .btn { display: inline-block; padding: 8px 12px; border: 1px solid #222; border-radius: 6px; }
    .btn-danger { border-color: #b00020; color: #b00020; }
    .btn-primary { border-color: #0b5ed7; color: #0b5ed7; }
    .error { color: #b00020; font-size: 0.95em; margin-top: 4px; }
    .field { margin-bottom: 10px; }
    input, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
    .row { display: flex; gap: 10px; }
    .col { flex: 1; }
  </style>
</head>
<body>
