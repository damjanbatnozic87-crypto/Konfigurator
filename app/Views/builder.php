<!DOCTYPE html>
<html lang="sr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Builder</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="assets/css/style.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    color:white;
}

.card{
    background:#1e293b;
    border:none;
}

</style>

</head>

<body>

<div class="container py-5">

<h1 class="mb-4">
Kreiraj konfiguraciju
</h1>

<div class="card p-4">

<form method="POST" action="?page=result">

    <div class="mb-3">

        <label>
            Namena računara
        </label>

        <select class="form-select" name="purpose" required>

    <option value="" selected disabled>
        Izaberite namenu računara
    </option>

    <option value="Gaming">Gaming</option>

    <option value="Programiranje">
        Programiranje
    </option>

    <option value="Kancelarijski rad">
        Kancelarijski rad
    </option>

    <option value="Video montaža">
        Video montaža
    </option>

    <option value="AI / Machine Learning">
        AI / Machine Learning
    </option>

</select>


    </div>

    <div class="mb-3">

        <label>
            Budžet
        </label>

        <input
            type="number"
            class="form-control"
            name="budget"
            placeholder="Budžet">

    </div>

    <div class="mb-3">

    <label>
        Da li već posedujete neke komponente?
    </label>

    <select
        class="form-select"
        id="hasComponents"
        onchange="toggleComponents()">

        <option value="ne">
            Ne
        </option>

        <option value="da">
            Da
        </option>

    </select>

</div>

<div id="componentsSection" style="display:none;">

    <div id="componentContainer">

        <div class="component-row border rounded p-3 mb-3">

            <div class="mb-3">

                <label>Tip komponente</label>

                <select class="form-select" name="componentType[]">

                    <option value="">Izaberite tip komponente</option>

                    <option>CPU</option>
                    <option>GPU</option>
                    <option>RAM</option>
                    <option>Matična ploča</option>
                    <option>SSD</option>
                    <option>HDD</option>
                    <option>Napajanje</option>
                    <option>Kućište</option>

                </select>

            </div>

            <div class="mb-3">

                <label>Naziv komponente</label>

                <input
                    type="text"
                    class="form-control"
                    name="components[]"
                    placeholder="Naziv">

            </div>

        </div>

    </div>

    <button
        type="button"
        class="btn btn-success mb-4"
        onclick="addComponent()">

        + Dodaj komponentu

    </button>

</div>


    <button
        type="submit"
        class="btn btn-primary">

        Analiziraj

    </button>

</form>

</div>

<div class="placeholder-asistent">

<h4>🤖 AI Asistent (Placeholder)</h4>

<p>
Ovde će kasnije biti povezan OpenAI API.
</p>

</div>

</div>

<script>

function toggleComponents()
{
    let value =
        document.getElementById('hasComponents').value;

    let section =
        document.getElementById('componentsSection');

    if(value === 'da')
    {
        section.style.display = 'block';
    }
    else
    {
        section.style.display = 'none';
    }
}

function addComponent()
{
    let container =
        document.getElementById('componentContainer');

    let html = `
    
    <div class="component-row border rounded p-3 mb-3">

        <div class="mb-3">

            <label>Tip komponente</label>

            <select class="form-select" name="componentType[]">

                <option value="">Izaberite tip komponente</option>

                <option>CPU</option>
                <option>GPU</option>
                <option>RAM</option>
                <option>Matična ploča</option>
                <option>SSD</option>
                <option>HDD</option>
                <option>Napajanje</option>
                <option>Kućište</option>

            </select>

        </div>

        <div class="mb-3">

            <label>Naziv komponente</label>

            <input
                type="text"
                class="form-control"
                name="components[]"
                placeholder="Naziv">

        </div>

    </div>
    
    `;

    container.insertAdjacentHTML('beforeend', html);
}

</script>

</body>
</html>