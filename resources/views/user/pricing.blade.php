<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pricing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .login-box { background: #ececec; border: 2px solid #222; }
    .img-box {
      height: 110px;
      border: 2px solid #222;
      background:
        linear-gradient(to top right, transparent calc(50% - 1px), #777, transparent calc(50% + 1px)),
        linear-gradient(to bottom right, transparent calc(50% - 1px), #777, transparent calc(50% + 1px));
    }
    .page-footer { background: #ececec; height: 50px; }
  </style>
</head>
<body>

  <div class="container-fluid p-3">
    <div class="row g-4">

      <div class="col-12 col-md-4 col-lg-3">
        <div class="login-box p-4">
          <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" id="email" class="form-control border-dark">
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password:</label>
            <input type="password" id="password" class="form-control border-dark">
          </div>
          <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-light border-dark">Login</button>
            <a href="#">Forgot password?</a>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-8 col-lg-9">
        <h1 class="text-center mb-3">Pricing</h1>
        <p class="text-center mx-auto mb-4" style="max-width: 600px;">
          Lorem Ipsum is simply dummy text of the printing and typesetting industry.
          Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,
          when an unknown printer took a galley of type and scrambled it to make a type specimen book.
        </p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 mb-5">
          <div class="col"><div class="img-box"></div></div>
          <div class="col"><div class="img-box"></div></div>
          <div class="col"><div class="img-box"></div></div>
          <div class="col"><div class="img-box"></div></div>
          <div class="col"><div class="img-box"></div></div>
          <div class="col"><div class="img-box"></div></div>
        </div>

        <h6 class="text-center fw-bold mb-3">Compare Plans</h6>
        <div class="table-responsive">
          <table class="table text-center align-middle">
            <thead>
              <tr>
                <th class="text-start"></th>
                <th>Free</th>
                <th>Pro</th>
                <th>Enterprise</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-start">Public</td>
                <td>&#10003;</td><td>&#10003;</td><td>&#10003;</td>
              </tr>
              <tr>
                <td class="text-start">Private</td>
                <td>&#10003;</td><td>&#10003;</td><td></td>
              </tr>
              <tr>
                <td class="text-start">Permissions</td>
                <td></td><td>&#10003;</td><td>&#10003;</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>

  <footer class="page-footer mt-4"></footer>

</body>
</html>