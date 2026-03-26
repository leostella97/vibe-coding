<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Pro - Leonardo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .calc-card {
            width: 400px;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .btn-calc {
            height: 50px;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="calc-card">
        <h3 class="text-center mb-4">Calculadora Pro</h3>
        <form method="POST">
            <div class="mb-3">
                <input type="number" step="any" id="n1" name="n1" class="form-control" placeholder="Número 1" required
                    value="<?= $_POST['n1'] ?? '' ?>">
            </div>

            <!-- Escondendo o menu suspenso -->
            <input type="hidden" name="operacao" id="selectedOperation" value="soma">

            <div class="mb-3">
                <input type="number" step="any" id="n2" name="n2" class="form-control"
                    placeholder="Número 2 (opcional p/ Raiz)" value="<?= $_POST['n2'] ?? '' ?>">
            </div>

            <!-- Botões adicionados -->
            <div class="mb-3 text-center">
                <button onclick="selectOperation('soma')" class="btn btn-secondary btn-calc">+</button>
                <button onclick="selectOperation('sub')" class="btn btn-secondary btn-calc">-</button>
                <button onclick="selectOperation('mult')" class="btn btn-secondary btn-calc">*</button>
                <button onclick="selectOperation('div')" class="btn btn-secondary btn-calc">/</button>
                <button onclick="selectOperation('resto')" class="btn btn-secondary btn-calc">%</button>
                <button onclick="selectOperation('potencia')" class="btn btn-secondary btn-calc">^</button>
                <button onclick="selectOperation('raiz')" class="btn btn-secondary btn-calc">√</button>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-calc">Calcular</button>

        </form>

        <?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$n1 = $_POST['n1'];
$n2 = $_POST['n2'];
$op = $_POST['operacao'];
$res = "";
switch ($op) {
case 'soma': $res = $n1 + $n2; break;
case 'sub': $res = $n1 - $n2; break;
case 'mult': $res = $n1 * $n2; break;
case 'div': $res = ($n2 != 0) ? $n1 / $n2 : "Erro (Div/0)"; break;
case 'resto': $res = $n1 % $n2; break;
case 'potencia': $res = pow($n1, $n2); break;
case 'raiz': $res = sqrt($n1); break;
}
echo "<div class='alert alert-success mt-4 text-center'><strong>Resultado:</strong> $res</div>";
}
?>
    </div>

    <script>
        function selectOperation(operation) {
            document.getElementById('selectedOperation').value = operation;
        }

        function performOperation(operation) {
            const num1 = parseFloat(document.getElementById('n1').value);
            let result;

            switch (operation) {
                case 'soma':
                    result = num1 + parseFloat(document.getElementById('n2').value);
                    break;
                case 'sub':
                    result = num1 - parseFloat(document.getElementById('n2').value);
                    break;
                case 'mult':
                    result = num1 * parseFloat(document.getElementById('n2').value);
                    break;
                case 'div':
                    const num2 = parseFloat(document.getElementById('n2').value);
                    if (num2 !== 0) {
                        result = num1 / num2;
                    } else {
                        alert('Divisão por zero não é permitida.');
                        return;
                    }
                    break;
                case 'resto':
                    result = num1 % parseFloat(document.getElementById('n2').value);
                    break;
                case 'potencia':
                    result = Math.pow(num1, parseFloat(document.getElementById('n2').value));
                    break;
                case 'raiz':
                    result = Math.sqrt(num1);
                    break;
            }

            document.getElementById('result').value = result;
        }
    </script>
</body>

</html>