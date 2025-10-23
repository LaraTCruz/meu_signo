<?php include('layouts/header.php'); ?>

<body>
  <div class="container-fluid main-container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card shadow p-4 text-center" style="max-width: 400px; width: 100%;">
      <h2 class="mb-4">Descubra seu Signo</h2>
      <form action="show_zodiac_sign.php" method="GET">
        <div class="mb-3">
          <label for="birthdate" class="form-label">Data de nascimento:</label>
          <input type="date" class="form-control" name="birthdate" id="birthdate" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Ver meu signo</button>
      </form>
      <p class="mb-2">Desenvolvido por: Lara Cruz</p>
    </div>
  </div>
</body>
</html>
