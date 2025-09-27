<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Facebook • Sign Up</title>
  <style>
    :root{
      --fb-blue:#1877f2;
      --bg:#f0f2f5;
      --card:#fff;
      --text:#1c1e21;
      --muted:#606770;
      --border:#ccd0d5;
      --success:#42b72a;
      --focus:#1a73e8;
      --radius:14px;
      --shadow:0 8px 24px rgba(0,0,0,.08);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font:16px/1.5 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
      color:var(--text);
      background:var(--bg);
    }
    .header{
      background:var(--card);
      border-bottom:1px solid #e5e7eb;
      position:sticky;top:0;z-index:2;
    }
    .header__inner{
      max-width:1100px;
      margin:0 auto;
      padding:20px 16px;
      display:flex;
      align-items:center;
      gap:16px;
    }
    .logo{
      font-weight:800;
      font-size:32px;
      letter-spacing:.2px;
      color:var(--fb-blue);
      text-transform:lowercase;
    }
    .tagline{color:var(--muted);font-size:14px}

    .wrap{
      max-width:1100px;
      margin:32px auto;
      padding:0 16px 48px;
      display:grid;
      grid-template-columns:1.1fr .9fr;
      gap:32px;
      align-items:start;
    }

    .intro{padding:24px 8px}
    .intro h1{font-size:28px;margin:0 0 8px}
    .intro p{color:var(--muted);margin:0}

    .card{
      background:var(--card);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      overflow:hidden;
      border:1px solid #e6e6e6;
    }
    .card header{
      padding:16px 20px;
      border-bottom:1px solid #eee;
    }
    .card header h2{margin:0;font-size:24px}
    .card header p{margin:4px 0 0;color:var(--muted);font-size:14px}

    form{padding:20px}
    .row{display:flex;gap:12px}
    .row > *{flex:1}

    label{display:block;font-size:12px;color:var(--muted);margin:14px 0 6px}

    input,select{
      width:100%;
      padding:12px 12px;
      border:1px solid var(--border);
      border-radius:10px;
      background:#fff;
      font-size:16px;
      transition:border-color .15s, box-shadow .15s;
    }
    input:focus,select:focus{
      outline:none;
      border-color:var(--focus);
      box-shadow:0 0 0 3px rgba(26,115,232,.15);
    }

    .hint{font-size:12px;color:var(--muted);margin-top:4px}

    .radio-group{
      display:flex;gap:10px;flex-wrap:wrap;margin-top:8px
    }
    .radio{
      display:flex;align-items:center;gap:8px;
      border:1px solid var(--border);
      border-radius:10px;padding:10px 12px;flex:1;min-width:140px;
      background:#fff
    }
    .radio input{width:auto;margin:0}

    .submit{
      display:block;width:100%;
      border:none;cursor:pointer;
      padding:14px 18px;margin-top:14px;
      background:var(--success);
      color:#fff;font-weight:700;font-size:18px;
      border-radius:10px;
      transition:filter .2s, transform .02s;
    }
    .submit:hover{filter:brightness(1.02)}
    .submit:active{transform:translateY(1px)}

    .legal{font-size:12px;color:var(--muted);margin-top:8px}

    .login{
      text-align:center;padding:16px 20px;border-top:1px solid #eee;
      background:#fafafa
    }
    .login a{color:var(--fb-blue);text-decoration:none;font-weight:600}
    .login a:hover{text-decoration:underline}

    footer{max-width:1100px;margin:24px auto;padding:0 16px;color:#8a8d91;font-size:12px}

    @media (max-width: 900px){
      .wrap{grid-template-columns:1fr}
      .intro{order:2;text-align:center}
    }
    @media (prefers-color-scheme: dark){
      :root{--bg:#0f1115;--card:#141821;--text:#e6e6e6;--muted:#a0a4ac;--border:#2a2f38;--shadow:0 8px 24px rgba(0,0,0,.35)}
      .login{background:#0f131a;border-top-color:#202330}
    }
  </style>
</head>
<body>
  <div class="header" role="banner">
    <div class="header__inner">
      <div class="logo" aria-label="facebook">facebook</div>
      <div class="tagline" aria-hidden="true">Connect with friends and the world around you.</div>
    </div>
  </div>

  <main class="wrap" role="main">
    <section class="intro" aria-labelledby="welcome-title">
      <h1 id="welcome-title">Create a new account</h1>
      <p>It’s quick and easy. This demo is HTML & CSS only—no JavaScript, no backend.</p>
    </section>

    <section class="card" aria-label="Sign Up Form">
      <header>
        <h2>Sign Up</h2>
        <p>It’s quick and easy.</p>
      </header>

      <form action="#" method="POST">
        <div class="row">
          <div>
            <label for="firstname">First name</label>
            <input id="firstname" name="firstname" type="text" autocomplete="given-name" required />
          </div>
          <div>
            <label for="lastname">Surname</label>
            <input id="lastname" name="lastname" type="text" autocomplete="family-name" required />
          </div>
        </div>

        <label for="email">Mobile number or email</label>
        <input id="email" name="email" type="email" autocomplete="email" placeholder="name@example.com" required />

        <label for="password">New password</label>
        <input id="password" name="password" type="password" minlength="6" autocomplete="new-password" required />
        <div class="hint" id="pw-hint">Use 6 or more characters.</div>

        <label for="birthday">Birthday</label>
        <input id="birthday" name="birthday" type="date" required />
        <div class="hint">Why do I need to provide my birthday? <em>(demo)</em></div>

        <label>Gender</label>
        <div class="radio-group" role="radiogroup" aria-label="Gender">
          <label class="radio" for="female">
            <span>Female</span>
            <input id="female" name="gender" type="radio" value="female" required />
          </label>
          <label class="radio" for="male">
            <span>Male</span>
            <input id="male" name="gender" type="radio" value="male" />
          </label>
          <label class="radio" for="other">
            <span>Other</span>
            <input id="other" name="gender" type="radio" value="other" />
          </label>
        </div>

        <p class="legal">
          By clicking Sign Up, you agree to our <strong>Terms</strong>, <strong>Privacy Policy</strong> and <strong>Cookies Policy</strong>. You may receive SMS notifications from us and can opt out at any time.
        </p>

        <button type="submit" class="submit">Sign Up</button>
      </form>

      <div class="login">
        Already have an account? <a href="#">Log in</a>
      </div>
    </section>
  </main>

  <footer>
    This page is an educational clone, not the official Facebook website.
  </footer>
</body>
</html>
<?php

// Database connection
$db = "facebook";
$db_username = "root";
$db_password = "";
$host = "localhost";

$conn = new mysqli($host, $db_username, $db_password, $db);



// Check if form submitted
if (isset($_POST["firstname"])) {
    $first_name = $_POST["firstname"];
    $last_Name = $_POST["lastname"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $birthday = $_POST["birthday"];
    $gender = $_POST["gender"];

    // Optional: hash the password before storing
    // $password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users_profile(first_name, sur_name, mobile_number, new_password, DOB, gender) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $first_name, $last_Name, $email, $password, $birthday, $gender);

    if ($stmt->execute()) {
        echo "SUCESS";
    } else {
        echo "FAILED";
    }

    $stmt->close();
}
?>


