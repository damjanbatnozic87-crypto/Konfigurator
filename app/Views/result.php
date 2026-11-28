<!DOCTYPE html>
<html lang="sr">

<head>

<meta charset="UTF-8">

<title>Rezultat analize</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="assets/css/style.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    color:white;
}

h1,h2,h3,h4,h5,h6,p,li,label{
    color:white;
}

.card{
    background:#1e293b;
    border:none;
    color:white;
}

.alert{
    color:white;
}

.placeholder-box{
    background:#1e293b;
    color:white;
    padding:20px;
    border-radius:12px;
    border:1px solid #334155;
    margin-top:20px;
}

</style>

</head>

<body>

<div class="container py-5">

<h1>
Rezultat analize
</h1>

<hr>

<h3>
Namena:
</h3>

<p>

<?= htmlspecialchars($purpose) ?>

</p>

<h3>
Budžet:
</h3>

<p>

<?= htmlspecialchars($budget) ?> RSD

</p>

<?php foreach($result as $component => $data): ?>

<div class="card p-4 mt-4">

<h3>

<?= $component ?>

</h3>

<p>

Tip komponente:

<strong>

<?= $data['type'] ?>

</strong>

</p>

<p>

<?= $data['status'] ?>

</p>

<?php if($data['upgrade']): ?>

<p>

    <strong>
        Preporučena nadogradnja:
    </strong>

    <?= $data['upgrade'] ?>

</p>

<?php endif; ?>

<h5>
Kompatibilne komponente:
</h5>

<ul>

<?php foreach($data['compatible'] as $compatible): ?>

<li>

<?= $compatible ?>

</li>

<?php endforeach; ?>

</ul>

</div>

<?php endforeach; ?>

<div class="card p-4 mt-4">

    <h3>
        Prioritet ulaganja
    </h3>

    <ol>

        <?php foreach($advice as $item): ?>

            <li>

                <?= $item ?>

            </li>

        <?php endforeach; ?>

    </ol>

</div>

<div class="placeholder-asistent">

<h4>🤖 AI Asistent (Placeholder)</h4>

<p>
Ovde će AI predlagati nadogradnje i bolji odnos cene i performansi.
</p>

</div>

<div class="placeholder-pretraga">

<h4>🏪 Ponude prodavnica (Placeholder)</h4>

<ul>
<li>Gigatron - TEST</li>
<li>BC Group - TEST</li>
<li>KupujemProdajem - TEST</li>
</ul>

</div>

<div class="placeholder-recenzije">

    <h4>⭐ Recenzije (Placeholder)</h4>

    <p>
        U budućnosti ovde će biti prikazane recenzije i ocene komponenti.
    </p>

    <ul>
        <li>Gamers Nexus</li>
        <li>Hardware Unboxed</li>
        <li>Tom's Hardware</li>
        <li>YouTube video recenzije</li>
    </ul>

</div>

</div>

</body>

</html>

// Test Git